<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seller;

class SellerSeeder extends Seeder
{
    public function run()
    {
        Seller::create([
            'name'    => 'ABC Pvt Ltd',
            'address' => '123, MG Road, Mumbai, Maharashtra',
            'gstin'   => '27AAAAA0000A1Z5',
            'contact' => '9876543210',
            'email'   => 'info@abc.com'
        ]);

        Seller::create([
            'name'    => 'XYZ Traders',
            'address' => '456, Brigade Road, Bangalore, Karnataka',
            'gstin'   => '29BBBBB1111B2Z6',
            'contact' => '9123456780',
            'email'   => 'contact@xyz.com'
        ]);
    }
}
