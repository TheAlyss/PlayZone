<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'user_id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    // "role" is left out on purpose, so no form can ever create an admin.
    protected $allowedFields = [
        'username', 'password', 'full_name', 'email', 'phone',
        'customer_type', 'date_of_birth', 'company_name',
    ];

    /**
     * Admin list of customers, with the filters from the search bar.
     * Package and payment look at the customer's bookings.
     */
    public function filteredCustomers(array $filters): self
    {
        $this->select('users.*')
            ->select('(SELECT COUNT(*) FROM bookings WHERE bookings.user_id = users.user_id) AS total_bookings', false)
            ->where('role', 'customer')
            ->orderBy('full_name');

        if ($filters['name'] !== '') {
            $this->groupStart()
                ->like('full_name', $filters['name'])
                ->orLike('company_name', $filters['name'])
                ->groupEnd();
        }

        if ($filters['package'] !== '' || $filters['payment'] !== '') {
            $matching = $this->db->table('bookings')->select('user_id');

            if ($filters['package'] !== '') {
                $matching->where('package_id', $filters['package']);
            }
            if ($filters['payment'] !== '') {
                $matching->where('payment_status', $filters['payment']);
            }

            $this->whereIn('user_id', $matching);
        }

        return $this;
    }

    /**
     * Validation rules for the details that the Register and Edit forms share.
     * The last field depends on the customer type.
     */
    public static function detailRules(string $customerType): array
    {
        $rules = [
            'full_name' => [
                'rules'  => ['required', 'min_length[3]', 'max_length[100]', "regex_match[/^\\p{L}[\\p{L} .'@\\/-]*$/u]"],
                'errors' => [
                    'required'    => 'Enter your full name.',
                    'min_length'  => 'Full name must be at least 3 characters.',
                    'max_length'  => 'Full name must be 100 characters or less.',
                    'regex_match' => 'Full name can only contain letters and spaces.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[100]',
                'errors' => [
                    'required'    => 'Enter your email.',
                    'valid_email' => 'Enter a valid email, for example name@example.com.',
                    'max_length'  => 'Email must be 100 characters or less.',
                ],
            ],
            'phone' => [
                'rules'  => 'required|regex_match[/^0[1-9][0-9]{8,9}$/]',
                'errors' => [
                    'required'    => 'Enter your phone number.',
                    'regex_match' => 'Enter 10 or 11 digits without spaces or dashes, for example 0123456789.',
                ],
            ],
        ];

        if ($customerType === 'Corporate') {
            $rules['company_name'] = [
                'rules'  => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required'   => 'Enter your company name.',
                    'min_length' => 'Company name must be at least 2 characters.',
                    'max_length' => 'Company name must be 100 characters or less.',
                ],
            ];
        } else {
            $rules['date_of_birth'] = [
                'rules'  => 'required|valid_date[Y-m-d]|min_age[13]|max_age[100]',
                'errors' => [
                    'required'   => 'Enter your date of birth.',
                    'valid_date' => 'Enter a valid date.',
                    'min_age'    => 'You must be at least 13 years old to register.',
                    'max_age'    => 'Enter your real date of birth.',
                ],
            ];
        }

        return $rules;
    }

    /** Rules for choosing a new password, used by Register and Change Password. */
    public static function passwordRules(string $field): array
    {
        return [
            $field => [
                'rules'  => 'required|min_length[8]|max_length[72]',
                'errors' => [
                    'required'   => 'Enter a password.',
                    'min_length' => 'Password must be at least 8 characters.',
                    'max_length' => 'Password is too long.',
                ],
            ],
            'confirm_password' => [
                'rules'  => "required|matches[{$field}]",
                'errors' => [
                    'required' => 'Enter the password again.',
                    'matches'  => 'The passwords do not match.',
                ],
            ],
        ];
    }
}
