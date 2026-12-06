<?php

namespace App\Services;

use App\Models\User;

class DefaultCategoryService
{
    public function createForUser(User $user): void
    {
        $categories = [
            'income' => [
                'Salary',
                'Freelance',
                'Allowance',
                'Scholarship',
                'Investment',
                'Gift',
                'Other Income',
            ],

            'expense' => [
                'Food & Drinks',
                'Transportation',
                'Shopping',
                'Housing',
                'Education',
                'Health',
                'Entertainment',
                'Bills & Utilities',
                'Subscriptions',
                'Other Expense',
            ],
        ];

        foreach ($categories as $type => $names) {
            foreach ($names as $name) {
                $user->categories()->firstOrCreate([
                    'name' => $name,
                    'type' => $type,
                ]);
            }
        }
    }
}