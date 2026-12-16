<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;

/**
 * Admin: revenue report. Only Paid bookings count as revenue.
 */
class Revenue extends AdminController
{
    public function index(): string
    {
        $packages = (new BookingModel())->revenueByPackage();

        return view('admin/revenue_view', [
            'title'        => 'Revenue',
            'packages'     => $packages,
            'totalRevenue' => array_sum(array_column($packages, 'revenue')),
            'totalPaid'    => array_sum(array_column($packages, 'total_bookings')),
            'totalUnpaid'  => (new BookingModel())
                ->where('payment_status', 'Unpaid')
                ->where('booking_status !=', 'Cancelled')
                ->countAllResults(),
        ]);
    }
}
