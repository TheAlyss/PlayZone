<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    /** Banks in the mock FPX list. */
    public const BANKS = [
        'Maybank', 'CIMB Bank', 'Public Bank', 'RHB Bank',
        'Hong Leong Bank', 'AmBank', 'Bank Islam', 'BSN',
    ];

    protected $table         = 'payments';
    protected $primaryKey    = 'payment_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['booking_id', 'bank_name', 'account_holder', 'paid_at'];

    /**
     * Mark the booking as Paid and Confirmed, and save the payment.
     * The transaction makes both succeed together or fail together.
     * Returns false when the booking was already paid or cancelled.
     */
    public function payBooking(int $bookingId, string $bank, string $accountHolder): bool
    {
        $this->db->transException(true)->transStart();

        $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->where('booking_status', 'Pending')
            ->where('payment_status', 'Unpaid')
            ->update(['booking_status' => 'Confirmed', 'payment_status' => 'Paid']);

        $updated = $this->db->affectedRows() === 1;

        if ($updated) {
            $this->insert([
                'booking_id'     => $bookingId,
                'bank_name'      => $bank,
                'account_holder' => $accountHolder,
                'paid_at'        => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->transComplete();

        return $updated;
    }
}
