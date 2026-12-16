<?php

namespace App\Controllers\Admin;

use App\Models\BookingModel;
use App\Models\PackageModel;

/**
 * Admin: view, filter, update and delete bookings.
 */
class Bookings extends AdminController
{
    public function index(): string
    {
        $model   = new BookingModel();
        $filters = $this->filters();

        return view('admin/bookings_view', [
            'title'    => 'Bookings',
            'filters'  => $filters,
            'packages' => (new PackageModel())->findAll(),
            'bookings' => $model->filtered($filters)->paginate(self::PER_PAGE),
            'pager'    => $model->pager,
        ]);
    }

    public function edit(int $bookingId)
    {
        $booking = $this->findBooking($bookingId);

        if ($booking === null) {
            return redirect()->to('admin/bookings')->with('error', 'Booking not found.');
        }

        return view('admin/booking_edit_view', [
            'title'       => 'Edit Booking',
            'breadcrumbs' => ['Bookings' => 'admin/bookings'],
            'booking'     => $booking,
            'statuses'    => BookingModel::allowedStatuses($booking),
        ]);
    }

    public function update(int $bookingId)
    {
        $booking = $this->findBooking($bookingId);

        if ($booking === null) {
            return redirect()->to('admin/bookings')->with('error', 'Booking not found.');
        }

        $rules = [
            'booking_status' => [
                'rules'  => 'required|in_list[' . implode(',', BookingModel::allowedStatuses($booking)) . ']',
                'errors' => ['required' => 'Choose a status.', 'in_list' => 'This status is not allowed for this booking.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->edit($bookingId);
        }

        $changed = (new BookingModel())->changeStatus($booking, $this->validator->getValidated()['booking_status']);

        return $changed
            ? redirect()->to('admin/bookings')->with('success', 'Booking #' . $bookingId . ' has been updated.')
            : redirect()->to('admin/bookings')->with('error', 'The payment changed while you were editing. Open the booking again.');
    }

    public function delete(int $bookingId)
    {
        return (new BookingModel())->deleteCancelled($bookingId)
            ? redirect()->to('admin/bookings')->with('success', 'Booking #' . $bookingId . ' has been deleted.')
            : redirect()->to('admin/bookings')->with('error', 'Only cancelled bookings can be deleted.');
    }

    private function findBooking(int $bookingId): ?array
    {
        return (new BookingModel())
            ->select('bookings.*, packages.name AS package_name, users.full_name, users.phone')
            ->join('packages', 'packages.package_id = bookings.package_id')
            ->join('users', 'users.user_id = bookings.user_id')
            ->find($bookingId);
    }
}
