<?php

namespace Modules\GlobalSetting\database\seeders;

use Illuminate\Database\Seeder;

class GlobalSettingDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            GlobalSettingInfoSeeder::class,
            EmailTemplateSeeder::class,
            SmsTemplateSeeder::class,
            WhatsappTemplateSeeder::class,
            SeoInfoSeeder::class,
            CustomPaginationSeeder::class,
        ]);
    }
}
