<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    /** Start times of the six 2-hour slots, 10:00 AM to 10:00 PM. */
    public const SLOTS = ['10:00:00', '12:00:00', '14:00:00', '16:00:00', '18:00:00', '20:00:00'];

    /** How many days ahead a customer can book. */
    public const MAX_DAYS_AHEAD = 30;

    protected $table         = 'bookings';
    protected $primaryKey    = 'booking_id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'user_id', 'package_id', 'booking_date', 'start_time',
        'amount', 'booking_status', 'payment_status',
    ];

    /**
     * Admin list: one row per booking, with the filters from the search bar.
     * Call paginate() on the result.
     */
    public function filtered(array $filters): self
    {
        $this->select('bookings.*, packages.name AS package_name, users.full_name, users.company_name')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->join('users', 'users.user_id = bookings.user_id')
            ->orderBy('bookings.created_at', 'DESC')
            ->orderBy('bookings.booking_id', 'DESC');

        if ($filters['name'] !== '') {
            $this->groupStart()
                ->like('users.full_name', $filters['name'])
                ->orLike('users.company_name', $filters['name'])
                ->groupEnd();
        }

        if ($filters['package'] !== '') {
            $this->where('bookings.package_id', $filters['package']);
        }

        if ($filters['payment'] !== '') {
            $this->where('bookings.payment_status', $filters['payment']);
        }

        return $this;
    }

    /**
     * The statuses the admin may choose. Cancel is only for unpaid bookings, because
     * there is no refund. A cancelled booking stays cancelled, because its slot may
     * already be taken by someone else.
     */
    public static function allowedStatuses(array $booking): array
    {
        if ($booking['booking_status'] === 'Cancelled') {
            return ['Cancelled'];
        }

        return $booking['payment_status'] === 'Paid' ? ['Confirmed', 'Completed'] : ['Pending', 'Cancelled'];
    }

    /**
     * Change the status only if the payment has not changed in the meantime,
     * for example when the customer pays while the admin is cancelling.
     */
    public function changeStatus(array $booking, string $status): bool
    {
        $this->where('booking_id', $booking['booking_id'])
            ->where('payment_status', $booking['payment_status'])
            ->set('booking_status', $status)
            ->update();

        return $this->find($booking['booking_id'])['booking_status'] === $status;
    }

    /**
     * Only Cancelled bookings can be deleted.
     */
    public function deleteCancelled(int $bookingId): bool
    {
        $this->where('booking_status', 'Cancelled')->delete($bookingId);

        return $this->db->affectedRows() === 1;
    }

    /**
     * Paid revenue for every package, including packages with no sales yet.
     */
    public function revenueByPackage(): array
    {
        return $this->db->table('packages')
            ->select('packages.name, COUNT(bookings.booking_id) AS total_bookings, COALESCE(SUM(bookings.amount), 0) AS revenue')
            ->join('bookings', "bookings.package_id = packages.package_id AND bookings.payment_status = 'Paid'", 'left')
            ->groupBy('packages.package_id, packages.name')
            ->orderBy('packages.package_id')
            ->get()
            ->getResultArray();
    }

    /**
     * One customer's bookings, newest session first.
     */
    public function getByUser(int $userId): array
    {
        return $this->select('bookings.*, packages.name AS package_name')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('booking_date', 'DESC')
            ->orderBy('start_time', 'DESC')
            ->findAll();
    }

    /**
     * Save a booking if the facility still has a free unit in that slot.
     * Returns the new booking id, or null when the slot is fully booked.
     */
    public function reserve(int $userId, array $package, string $date, string $startTime): ?int
    {
        $this->db->transException(true)->transStart();

        // FOR UPDATE makes a second customer wait here until the first one is saved,
        // so two people can never take the last unit at the same time.
        $units = (int) $this->db->query(
            'SELECT units FROM facilities WHERE facility_id = ? FOR UPDATE',
            [$package['facility_id']]
        )->getRow()->units;

        // Units belong to the facility, so bookings from every package that uses it are counted.
        $taken = $this->join('packages', 'packages.package_id = bookings.package_id')
            ->where('packages.facility_id', $package['facility_id'])
            ->where('bookings.booking_date', $date)
            ->where('bookings.start_time', $startTime)
            ->where('bookings.booking_status !=', 'Cancelled')
            ->countAllResults();

        $bookingId = null;

        if ($taken < $units) {
            $bookingId = (int) $this->insert([
                'user_id'        => $userId,
                'package_id'     => $package['package_id'],
                'booking_date'   => $date,
                'start_time'     => $startTime,
                'amount'         => $package['price'], // copied, so later price changes do not affect it
                'booking_status' => 'Pending',
                'payment_status' => 'Unpaid',
            ]);
        }

        $this->db->transComplete();

        return $bookingId;
    }

    /**
     * One booking, but only if it belongs to this customer.
     */
    public function findOwn(int $bookingId, int $userId): ?array
    {
        return $this->select('bookings.*, packages.name AS package_name')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->where('bookings.user_id', $userId)
            ->find($bookingId);
    }

    /**
     * A booking can be paid while it is Pending, Unpaid and not started yet.
     */
    public static function canPay(array $booking): bool
    {
        return $booking['booking_status'] === 'Pending'
            && $booking['payment_status'] === 'Unpaid'
            && strtotime($booking['booking_date'] . ' ' . $booking['start_time']) > time();
    }
}
