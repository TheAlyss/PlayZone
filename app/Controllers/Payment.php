<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;

/**
 * Mock FPX payment for one booking. No real money is involved.
 */
class Payment extends BaseController
{
    public function show(int $bookingId)
    {
        $booking = (new BookingModel())->findOwn($bookingId, session('user_id'));

        // Same message for "does not exist" and "belongs to someone else".
        if ($booking === null) {
            return redirect()->to('profile')->with('error', 'Booking not found.');
        }

        if (! BookingModel::canPay($booking)) {
            return redirect()->to('profile')->with('error', 'This booking can no longer be paid.');
        }

        return view('booking/payment_view', [
            'title'       => 'Payment',
            'breadcrumbs' => ['My Profile' => 'profile'],
            'booking'     => $booking,
            'banks'       => PaymentModel::BANKS,
        ]);
    }

    public function pay(int $bookingId)
    {
        $rules = [
            'bank_name' => [
                'rules'  => 'required|in_list[' . implode(',', PaymentModel::BANKS) . ']',
                'errors' => ['required' => 'Choose your bank.', 'in_list' => 'Choose a bank from the list.'],
            ],
            'account_holder' => [
                'rules'  => ['required', 'min_length[3]', 'max_length[100]', "regex_match[/^[\\p{L}\\p{N} .,'@&()\\/-]+$/u]"],
                'errors' => [
                    'required'    => 'Enter the account holder name.',
                    'min_length'  => 'Account holder name must be at least 3 characters.',
                    'max_length'  => 'Account holder name must be 100 characters or less.',
                    'regex_match' => 'Account holder name has characters that are not allowed.',
                ],
            ],
        ];

        $booking = (new BookingModel())->findOwn($bookingId, session('user_id'));

        // show() also handles a wrong or unpayable booking.
        if ($booking === null || ! BookingModel::canPay($booking) || ! $this->validate($rules)) {
            return $this->show($bookingId);
        }

        $input = $this->validator->getValidated();
        $paid  = (new PaymentModel())->payBooking($bookingId, $input['bank_name'], trim($input['account_holder']));

        return $paid
            ? redirect()->to('profile')->with('success', 'Payment successful. Your booking is confirmed.')
            : redirect()->to('profile')->with('error', 'This booking can no longer be paid.');
    }
}
