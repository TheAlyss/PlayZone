<?php

namespace App\Controllers\Admin;

use App\Models\PackageModel;
use App\Models\UserModel;

/**
 * Admin: view, filter and edit customers.
 */
class Customers extends AdminController
{
    public function index(): string
    {
        $model   = new UserModel();
        $filters = $this->filters();

        return view('admin/customers_view', [
            'title'     => 'Customers',
            'filters'   => $filters,
            'packages'  => (new PackageModel())->findAll(),
            'customers' => $model->filteredCustomers($filters)->paginate(self::PER_PAGE),
            'pager'     => $model->pager,
        ]);
    }

    public function edit(int $userId)
    {
        $user = $this->findCustomer($userId);

        if ($user === null) {
            return redirect()->to('admin/customers')->with('error', 'Customer not found.');
        }

        return view('admin/customer_edit_view', [
            'title'       => 'Edit Customer',
            'breadcrumbs' => ['Customers' => 'admin/customers'],
            'user'        => $user,
        ]);
    }

    public function update(int $userId)
    {
        $user = $this->findCustomer($userId);

        if ($user === null || ! $this->validate(UserModel::detailRules($user['customer_type']))) {
            return $this->edit($userId);
        }

        // Only the validated details are saved. Username, type and password cannot be changed here.
        (new UserModel())->update($userId, $this->validator->getValidated());

        return redirect()->to('admin/customers')->with('success', $user['username'] . ' has been updated.');
    }

    /** The admin account itself cannot be opened here. */
    private function findCustomer(int $userId): ?array
    {
        return (new UserModel())->where('role', 'customer')->find($userId);
    }
}
