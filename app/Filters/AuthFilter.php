<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Customer pages: the visitor must be logged in as a customer.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session('isLoggedIn')) {
            // Remember the page so the customer returns to it after logging in.
            if ($request->is('get')) {
                session()->set('redirect_url', (string) current_url(true));
            }

            return redirect()->to('login')->with('error', 'Please log in first.');
        }

        if (session('role') !== 'customer') {
            return redirect()->to('admin/bookings');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
