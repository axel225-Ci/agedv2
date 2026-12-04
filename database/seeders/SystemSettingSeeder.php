<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SystemSetting::updateOrCreate(
            ['id' => 1],
            [
                'commission_rate' => 15,
                'currency' => 'FCFA',
                'base_price' => 25000,
                'min_price' => 15000,
                'support_email' => 'contact@aged.ci',
                'support_phone' => '+225 07 00 00 00 00',
                'whatsapp_number' => '+225 05 00 00 00 00',
                'notify_tutors_on_booking' => true,
                'notify_parents_on_payment' => true,
            ]
        );
    }
}
