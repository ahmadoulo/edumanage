<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\SchoolYear;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Generating references for existing payments...');
        
        // Get all payments without a reference
        $payments = Payment::whereNull('reference')->get();
        
        $this->command->info('Found ' . $payments->count() . ' payments without a reference.');
        
        // Group payments by school
        $paymentsBySchool = $payments->groupBy('school_id');
        
        foreach ($paymentsBySchool as $schoolId => $schoolPayments) {
            $this->command->info('Processing ' . $schoolPayments->count() . ' payments for school ID: ' . $schoolId);
            
            // Group payments by school year
            $paymentsBySchoolYear = $schoolPayments->groupBy('school_year_id');
            
            foreach ($paymentsBySchoolYear as $schoolYearId => $yearPayments) {
                // Get the school year
                $schoolYear = null;
                if ($schoolYearId) {
                    $schoolYear = SchoolYear::find($schoolYearId);
                }
                
                // Extract year from school year name or use current year
                $yearShort = '';
                if ($schoolYear && preg_match('/(\d{4})[\/\-](\d{4})/', $schoolYear->name, $matches)) {
                    $yearShort = substr($matches[1], -2) . substr($matches[2], -2);
                } else {
                    // Fallback to current year
                    $yearShort = date('y') . (date('y') + 1);
                }
                
                $this->command->info('Processing ' . $yearPayments->count() . ' payments for school year: ' . ($schoolYear ? $schoolYear->name : 'Unknown') . ' (' . $yearShort . ')');
                
                // Sort payments by ID to ensure sequential numbering
                $sortedPayments = $yearPayments->sortBy('id');
                
                $sequentialNumber = 1;
                foreach ($sortedPayments as $payment) {
                    // Generate reference
                    $reference = sprintf("PAY-%d-%s-%05d", $schoolId, $yearShort, $sequentialNumber);
                    
                    // Update payment
                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update(['reference' => $reference]);
                    
                    $this->command->info('Updated payment ID ' . $payment->id . ' with reference: ' . $reference);
                    
                    $sequentialNumber++;
                }
            }
        }
        
        $this->command->info('All payments have been updated with references.');
    }
}
