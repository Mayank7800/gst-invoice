<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        Customer::create([
            'name'    => 'John Doe',
            'address' => '12, Park Street, Kolkata, West Bengal',
            'gstin'   => '19CCCCC2222C3Z7',
            'contact' => '9876501234',
            'email'   => 'john@example.com'
        ]);

        Customer::create([
            'name'    => 'Jane Smith',
            'address' => '78, MG Road, Pune, Maharashtra',
            'gstin'   => '27DDDDD3333D4Z8',
            'contact' => '9123405678',
            'email'   => 'jane@example.com'
        ]);
    }
}
