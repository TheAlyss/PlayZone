<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Shared by the admin list pages.
 */
abstract class AdminController extends BaseController
{
    protected const PER_PAGE = 10;

    /**
     * The search bar values from the URL. Anything unexpected becomes "no filter".
     */
    protected function filters(): array
    {
        $name    = $this->request->getGet('name');
        $package = $this->request->getGet('package');
        $payment = $this->request->getGet('payment');

        return [
            'name'    => is_string($name) ? trim($name) : '',
            'package' => is_string($package) && ctype_digit($package) ? $package : '',
            'payment' => in_array($payment, ['Paid', 'Unpaid'], true) ? $payment : '',
        ];
    }
}
