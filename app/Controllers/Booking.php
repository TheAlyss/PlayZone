<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PackageModel;

/**
 * Book Now: choose a package, a date and a time slot.
 */
class Booking extends BaseController
{
    public function create(): string
    {
        return view('booking/booking_view', [
            'title'      => 'Book Now',
            'packages'   => (new PackageModel())->getWithFacility(),
            'selectedId' => $this->request->getPost('package_id') ?? $this->request->getGet('package') ?? '',
            'lastDate'   => $this->lastDate(),
        ]);
    }

    public function store()
    {
        $rules = [
            'package_id' => [
                'rules'  => 'required|is_not_unique[packages.package_id]',
                'errors' => ['required' => 'Choose a package.', 'is_not_unique' => 'Choose a package from the list.'],
            ],
            'booking_date' => [
                'rules'  => 'required|valid_date[Y-m-d]',
                'errors' => ['required' => 'Choose a date.', 'valid_date' => 'Enter a valid date.'],
            ],
            'start_time' => [
                'rules'  => 'required|in_list[' . implode(',', BookingModel::SLOTS) . ']',
                'errors' => ['required' => 'Choose a time slot.', 'in_list' => 'Choose a time slot from the list.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return $this->create();
        }

        $input   = $this->validator->getValidated();
        $date    = date('Y-m-d', strtotime($input['booking_date']));
        $time    = $input['start_time'];
        $package = (new PackageModel())->find($input['package_id']);

        if ($package['corporate_only'] && session('customer_type') !== 'Corporate') {
            return $this->rejected('package_id', 'This package is for Corporate accounts only.');
        }

        if ($date < date('Y-m-d')) {
            return $this->rejected('booking_date', 'This date has passed. Choose today or a later date.');
        }

        if ($date > $this->lastDate()) {
            return $this->rejected('booking_date', 'You can only book up to ' . BookingModel::MAX_DAYS_AHEAD . ' days ahead.');
        }

        if (strtotime("{$date} {$time}") <= time()) {
            return $this->rejected('start_time', 'This slot has already started. Choose a later slot.');
        }

        $bookingId = (new BookingModel())->reserve(session('user_id'), $package, $date, $time);

        if ($bookingId === null) {
            return $this->rejected('start_time', 'This slot is fully booked. Choose another slot or date.');
        }

        return redirect()->to('payment/' . $bookingId);
    }

    /** Show the form again with a message under one field. */
    private function rejected(string $field, string $message): string
    {
        $this->validator->setError($field, $message);

        return $this->create();
    }

    private function lastDate(): string
    {
        return date('Y-m-d', strtotime('+' . BookingModel::MAX_DAYS_AHEAD . ' days'));
    }
}
