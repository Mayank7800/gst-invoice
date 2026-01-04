<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Seller;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = Seller::all();

        foreach ($sellers as $seller) {
            for ($i = 1; $i <= 10; $i++) {
                Product::create([
                    'seller_id' => $seller->id,
                    'name' => $seller->name . ' Product ' . $i,
                    'hsn_sac' => 'HSN' . rand(1000, 9999),
                    'unit' => 'pcs',
                    'rate' => rand(100, 2000),
                    'CGST (%)' => rand(1, 15),
                    'SGST (%)' => rand(1, 15),
                    'IGST (%)' => rand(1, 15),
 
                ]);
            }
        }
    }
}
