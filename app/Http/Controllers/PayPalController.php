<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    private $provider;

    public function __construct()
    {
        $this->provider = new PayPalClient;
        $this->provider->setApiCredentials(config('paypal'));
        $this->provider->getAccessToken();
    }

    /**
     * Process payment with PayPal
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_period' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Récupérer l'année scolaire active pour cette école
            $activeYear = SchoolYear::where('is_active', true)
                ->where('school_id', $schoolId)
                ->first();

            // Préparer les données pour la session de paiement
            $paymentData = [
                'student_id' => $request->student_id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_period' => $request->payment_period,
                'notes' => $request->notes,
                'school_id' => $schoolId,
                'school_year_id' => $activeYear ? $activeYear->id : null,
            ];

            // Stocker les données de paiement dans la session
            Session::put('payment_data', $paymentData);

            // Récupérer l'étudiant
            $student = Student::findOrFail($request->student_id);

            // Créer une demande de paiement PayPal
            $response = $this->provider->createOrder([
                'intent' => 'CAPTURE',
                'application_context' => [
                    'return_url' => route('paypal.success'),
                    'cancel_url' => route('paypal.cancel'),
                ],
                'purchase_units' => [
                    [
                        'reference_id' => 'payment_' . time(),
                        'description' => 'Frais de scolarité pour ' . $student->first_name . ' ' . $student->last_name,
                        'amount' => [
                            'currency_code' => config('paypal.currency'),
                            'value' => $request->amount,
                        ],
                    ],
                ],
            ]);

            if (isset($response['id']) && $response['id'] != null) {
                // Rediriger vers PayPal pour le paiement
                foreach ($response['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        return redirect()->away($link['href']);
                    }
                }
            }

            return redirect()->route('payments.create')
                ->with('error', 'Une erreur est survenue lors de la création du paiement PayPal.');
        } catch (\Exception $e) {
            Log::error('PayPal Error: ' . $e->getMessage());
            return redirect()->route('payments.create')
                ->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Handle PayPal payment success
     */
    public function success(Request $request)
    {
        try {
            // Récupérer les données de paiement de la session
            $paymentData = Session::get('payment_data');
            if (!$paymentData) {
                return redirect()->route('payments.index')
                    ->with('error', 'Données de paiement non trouvées.');
            }

            // Capturer le paiement PayPal
            $response = $this->provider->capturePaymentOrder($request->token);

            if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                // Extraire les informations du payeur
                $payerId = $response['payer']['payer_id'] ?? null;
                $payerEmail = $response['payer']['email_address'] ?? null;
                $transactionId = $response['id'] ?? null;

                // Générer une référence unique
                $reference = Payment::generateReference(
                    $paymentData['school_id'],
                    $paymentData['school_year_id']
                );

                // Ajouter la période de paiement aux notes
                $paymentPeriod = date('F Y', strtotime($paymentData['payment_period']));
                $notes = "Période: " . $paymentPeriod;
                if (!empty($paymentData['notes'])) {
                    $notes .= "\n" . $paymentData['notes'];
                }

                // Créer le paiement dans la base de données
                $payment = Payment::create([
                    'reference' => $reference,
                    'student_id' => $paymentData['student_id'],
                    'amount' => $paymentData['amount'],
                    'payment_date' => $paymentData['payment_date'],
                    'status' => 'completed',
                    'payment_method' => 'paypal',
                    'notes' => $notes,
                    'school_id' => $paymentData['school_id'],
                    'school_year_id' => $paymentData['school_year_id'],
                    'transaction_id' => $transactionId,
                    'payer_id' => $payerId,
                    'payer_email' => $payerEmail,
                    'payment_details' => json_encode($response),
                    'payment_gateway' => 'paypal',
                ]);

                // Supprimer les données de paiement de la session
                Session::forget('payment_data');

                return redirect()->route('payments.show', $payment)
                    ->with('success', 'Paiement effectué avec succès via PayPal.');
            }

            return redirect()->route('payments.create')
                ->with('error', 'Le paiement PayPal a échoué.');
        } catch (\Exception $e) {
            Log::error('PayPal Success Error: ' . $e->getMessage());
            return redirect()->route('payments.create')
                ->with('error', 'Une erreur est survenue lors du traitement du paiement: ' . $e->getMessage());
        }
    }

    /**
     * Handle PayPal payment cancellation
     */
    public function cancel()
    {
        // Supprimer les données de paiement de la session
        Session::forget('payment_data');

        return redirect()->route('payments.create')
            ->with('error', 'Le paiement PayPal a été annulé.');
    }

    /**
     * Handle PayPal webhooks
     */
    public function webhook(Request $request)
    {
        try {
            $webhookId = config('paypal.webhook_id');
            if (empty($webhookId)) {
                Log::warning('PayPal Webhook ID not configured');
                return response()->json(['status' => 'error', 'message' => 'Webhook ID not configured'], 500);
            }

            $response = $this->provider->verifyWebhookSignature([
                'auth_algo' => $request->header('PAYPAL-AUTH-ALGO'),
                'cert_url' => $request->header('PAYPAL-CERT-URL'),
                'transmission_id' => $request->header('PAYPAL-TRANSMISSION-ID'),
                'transmission_sig' => $request->header('PAYPAL-TRANSMISSION-SIG'),
                'transmission_time' => $request->header('PAYPAL-TRANSMISSION-TIME'),
                'webhook_id' => $webhookId,
                'webhook_event' => $request->all(),
            ]);

            if ($response['verification_status'] !== 'SUCCESS') {
                Log::warning('PayPal Webhook Verification Failed', ['response' => $response]);
                return response()->json(['status' => 'error', 'message' => 'Webhook verification failed'], 400);
            }

            $event = $request->all();
            $eventType = $event['event_type'] ?? '';

            // Traiter les différents types d'événements
            switch ($eventType) {
                case 'PAYMENT.CAPTURE.COMPLETED':
                    $this->handlePaymentCompleted($event);
                    break;
                case 'PAYMENT.CAPTURE.DENIED':
                    $this->handlePaymentDenied($event);
                    break;
                case 'PAYMENT.CAPTURE.REFUNDED':
                    $this->handlePaymentRefunded($event);
                    break;
                default:
                    Log::info('PayPal Webhook: Unhandled event type', ['event_type' => $eventType]);
                    break;
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('PayPal Webhook Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle payment completed webhook event
     */
    private function handlePaymentCompleted($event)
    {
        $transactionId = $event['resource']['id'] ?? null;
        if (!$transactionId) {
            Log::warning('PayPal Webhook: Missing transaction ID', ['event' => $event]);
            return;
        }

        // Mettre à jour le paiement si nécessaire
        $payment = Payment::where('transaction_id', $transactionId)->first();
        if ($payment) {
            $payment->status = 'completed';
            $payment->save();
            Log::info('PayPal Webhook: Payment marked as completed', ['payment_id' => $payment->id]);
        } else {
            Log::warning('PayPal Webhook: Payment not found for transaction', ['transaction_id' => $transactionId]);
        }
    }

    /**
     * Handle payment denied webhook event
     */
    private function handlePaymentDenied($event)
    {
        $transactionId = $event['resource']['id'] ?? null;
        if (!$transactionId) {
            Log::warning('PayPal Webhook: Missing transaction ID', ['event' => $event]);
            return;
        }

        // Mettre à jour le paiement si nécessaire
        $payment = Payment::where('transaction_id', $transactionId)->first();
        if ($payment) {
            $payment->status = 'failed';
            $payment->save();
            Log::info('PayPal Webhook: Payment marked as failed', ['payment_id' => $payment->id]);
        } else {
            Log::warning('PayPal Webhook: Payment not found for transaction', ['transaction_id' => $transactionId]);
        }
    }

    /**
     * Handle payment refunded webhook event
     */
    private function handlePaymentRefunded($event)
    {
        $transactionId = $event['resource']['id'] ?? null;
        if (!$transactionId) {
            Log::warning('PayPal Webhook: Missing transaction ID', ['event' => $event]);
            return;
        }

        // Mettre à jour le paiement si nécessaire
        $payment = Payment::where('transaction_id', $transactionId)->first();
        if ($payment) {
            $payment->status = 'refunded';
            $payment->save();
            Log::info('PayPal Webhook: Payment marked as refunded', ['payment_id' => $payment->id]);
        } else {
            Log::warning('PayPal Webhook: Payment not found for transaction', ['transaction_id' => $transactionId]);
        }
    }
}
