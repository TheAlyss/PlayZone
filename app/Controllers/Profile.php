<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\UserModel;

/**
 * My Profile. The user id always comes from the session, never from the URL,
 * so a customer can only see and change their own information.
 */
class Profile extends BaseController
{
    public function index(): string
    {
        return view('profile/profile_view', [
            'title'    => 'My Profile',
            'user'     => $this->currentUser(),
            'bookings' => (new BookingModel())->getByUser(session('user_id')),
        ]);
    }

    public function edit(): string
    {
        return view('profile/edit_view', [
            'title'       => 'Edit Profile',
            'breadcrumbs' => ['My Profile' => 'profile'],
            'user'        => $this->currentUser(),
        ]);
    }

    public function update()
    {
        $user  = $this->currentUser();
        $rules = UserModel::detailRules($user['customer_type']);

        // The password fields are optional, but filling one means filling all three.
        $changePassword = $this->request->getPost('current_password')
            || $this->request->getPost('new_password')
            || $this->request->getPost('confirm_password');

        if ($changePassword) {
            $rules += [
                'current_password' => [
                    'rules'  => 'required',
                    'errors' => ['required' => 'Enter your current password.'],
                ],
            ] + UserModel::passwordRules('new_password');
        }

        if (! $this->validate($rules)) {
            return $this->edit();
        }

        $input = $this->validator->getValidated();

        if ($changePassword && ! password_verify($input['current_password'], $user['password'])) {
            $this->validator->setError('current_password', 'Current password is wrong.');

            return $this->edit();
        }

        // Username and customer type are locked, so they are never read from the form.
        $data = array_intersect_key($input, array_flip(['full_name', 'email', 'phone', 'date_of_birth', 'company_name']));

        if ($changePassword) {
            $data['password'] = password_hash($input['new_password'], PASSWORD_DEFAULT);
        }

        (new UserModel())->update($user['user_id'], $data);
        session()->set('full_name', $data['full_name']);

        return redirect()->to('profile')->with('success', 'Your profile has been updated.');
    }

    private function currentUser(): array
    {
        return (new UserModel())->find(session('user_id'));
    }
}
