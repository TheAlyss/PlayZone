<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Register, Log In and Log Out.
 */
class Auth extends BaseController
{
    private const REMEMBER_COOKIE = 'remember_username';

    public function register(): string
    {
        return view('auth/register_view', ['title' => 'Register']);
    }

    public function saveRegister()
    {
        $type = $this->request->getPost('customer_type') === 'Corporate' ? 'Corporate' : 'Personal';

        $rules = [
            'customer_type' => [
                'rules'  => 'required|in_list[Personal,Corporate]',
                'errors' => ['required' => 'Choose a customer type.', 'in_list' => 'Choose Personal or Corporate.'],
            ],
            'username' => [
                'rules'  => 'required|alpha_numeric|min_length[4]|max_length[20]|is_unique[users.username]',
                'errors' => [
                    'required'      => 'Enter a username.',
                    'alpha_numeric' => 'Username can only contain letters and numbers.',
                    'min_length'    => 'Username must be at least 4 characters.',
                    'max_length'    => 'Username must be 20 characters or less.',
                    'is_unique'     => 'This username is taken. Choose another one.',
                ],
            ],
        ] + UserModel::detailRules($type) + UserModel::passwordRules('password');

        if (! $this->validate($rules)) {
            return $this->register();
        }

        $input = $this->validator->getValidated();

        (new UserModel())->insert([
            'username'      => $input['username'],
            'password'      => password_hash($input['password'], PASSWORD_DEFAULT),
            'full_name'     => trim($input['full_name']),
            'email'         => $input['email'],
            'phone'         => $input['phone'],
            'customer_type' => $type,
            'date_of_birth' => $input['date_of_birth'] ?? null,
            'company_name'  => $input['company_name'] ?? null,
        ]);

        return redirect()->to('login')->with('success', 'Your account is ready. Please log in.');
    }

    public function login(): string
    {
        return $this->loginPage();
    }

    public function checkLogin()
    {
        $rules = [
            'username' => ['rules' => 'required|string', 'errors' => ['required' => 'Enter your username.']],
            'password' => ['rules' => 'required|string', 'errors' => ['required' => 'Enter your password.']],
        ];

        if (! $this->validate($rules)) {
            return $this->loginPage();
        }

        $input = $this->validator->getValidated();
        $user  = (new UserModel())->where('username', $input['username'])->first();

        // One message for both cases, so nobody can find out which usernames exist.
        if ($user === null || ! password_verify($input['password'], $user['password'])) {
            return $this->loginPage('Invalid username or password.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'       => (int) $user['user_id'],
            'username'      => $user['username'],
            'full_name'     => $user['full_name'],
            'role'          => $user['role'],
            'customer_type' => $user['customer_type'],
            'isLoggedIn'    => true,
        ]);

        // Return to the page the customer wanted, for example Book Now.
        $wanted = session('redirect_url') ?? 'profile';
        session()->remove('redirect_url');

        $response = redirect()->to($user['role'] === 'admin' ? 'admin/bookings' : $wanted);

        if ($this->request->getPost('remember')) {
            $response->setCookie(self::REMEMBER_COOKIE, $user['username'], 30 * DAY);
        } else {
            $response->deleteCookie(self::REMEMBER_COOKIE);
        }

        return $response;
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }

    private function loginPage(?string $error = null): string
    {
        return view('auth/login_view', [
            'title'      => 'Log In',
            'error'      => $error,
            'remembered' => (string) $this->request->getCookie(self::REMEMBER_COOKIE),
        ]);
    }
}
