<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'reference',
        'student_id',
        'amount',
        'payment_date',
        'status',
        'payment_method',
        'notes',
        'school_id',
        'school_year_id',
        'transaction_id',
        'payer_id',
        'payer_email',
        'payment_details',
        'payment_gateway'
    ];

    protected $casts = [
        'amount' => 'float',
        'payment_date' => 'date',
        'payment_details' => 'json',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the school that owns the payment.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the school year that owns the payment.
     */
    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    /**
     * Generate a unique reference for the payment based on school year and school
     * Format: PAY-{SCHOOL_ID}-{SCHOOL_YEAR_SHORT}-{SEQUENTIAL_NUMBER}
     * Example: PAY-1-2324-00001
     *
     * @param int $schoolId
     * @param int|null $schoolYearId
     * @return string
     */
    public static function generateReference($schoolId, $schoolYearId = null)
    {
        // Get the school year
        $schoolYear = null;
        if ($schoolYearId) {
            $schoolYear = SchoolYear::find($schoolYearId);
        } else {
            $schoolYear = SchoolYear::getActive($schoolId);
        }

        if (!$schoolYear) {
            // Fallback to current year if no school year is found
            $yearShort = date('y') . (date('y') + 1);
        } else {
            // Extract year from school year name (e.g., "2023/2024" -> "2324")
            $yearShort = '';
            if (preg_match('/(\d{4})[\/\-](\d{4})/', $schoolYear->name, $matches)) {
                $yearShort = substr($matches[1], -2) . substr($matches[2], -2);
            } else {
                // Fallback to current year if format doesn't match
                $yearShort = date('y') . (date('y') + 1);
            }
        }

        // Get the last payment with a reference for this school and school year
        $lastPayment = self::where('school_id', $schoolId)
            ->where('reference', 'LIKE', "PAY-{$schoolId}-{$yearShort}-%")
            ->orderBy('id', 'desc')
            ->first();

        $sequentialNumber = 1;
        if ($lastPayment && preg_match('/PAY-\d+-\w+-(\d+)/', $lastPayment->reference, $matches)) {
            $sequentialNumber = (int)$matches[1] + 1;
        }

        // Format the reference
        return sprintf("PAY-%d-%s-%05d", $schoolId, $yearShort, $sequentialNumber);
    }
}
