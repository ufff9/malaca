<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Bank Central Asia (BCA)',
                'bank_code' => 'BCA',
                'account_number' => '0840123456',
                'account_holder' => 'PT Malaca Tour Travel',
                'image' => 'assets/payment/bca.png',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Mandiri',
                'bank_code' => 'MANDIRI',
                'account_number' => '123000987654',
                'account_holder' => 'PT Malaca Tour Travel',
                'image' => 'assets/payment/mandiri.png',
                'is_active' => true,
            ],
            [
                'name' => 'Bank Rakyat Indonesia (BRI)',
                'bank_code' => 'BRI',
                'account_number' => '00210123456789',
                'account_holder' => 'PT Malaca Tour Travel',
                'image' => 'assets/payment/bri.png',
                'is_active' => true,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::create($method);
        }
    }
}
