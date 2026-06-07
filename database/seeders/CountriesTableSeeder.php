<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder to seed the countries table
 */
class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run():void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('countries')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $countries = [
            ['is_enabled' => true, 'arabic_name' => 'فلسطين', 'iso' => 'PS', 'iso3' => 'PSE', 'english_name' => 'Palestinian Territory, Occupied', 'phone_code' => '+970', 'currency' => 'Israeli New Shekel', 'currency_code' => 'ILS', 'capital' => 'Jerusalem'],
            ['is_enabled' => true, 'arabic_name' => 'قطر', 'iso' => 'QA', 'iso3' => 'QAT', 'english_name' => 'Qatar', 'phone_code' => '+974', 'currency' => 'Qatari Riyal', 'currency_code' => 'QAR', 'capital' => 'Doha'],
            ['is_enabled' => true, 'arabic_name' => 'مصر', 'iso' => 'EG', 'iso3' => 'EGY', 'english_name' => 'Egypt', 'phone_code' => '+20', 'currency' => 'Egyptian Pound', 'currency_code' => 'EGP', 'capital' => 'Cairo'],
            ['is_enabled' => true, 'arabic_name' => 'الكويت', 'iso' => 'KW', 'iso3' => 'KWT', 'english_name' => 'Kuwait', 'phone_code' => '+965', 'currency' => 'Kuwaiti Dinar', 'currency_code' => 'KWD', 'capital' => 'Kuwait City'],
            ['is_enabled' => true, 'arabic_name' => 'المملكة العربية السعودية', 'iso' => 'SA', 'iso3' => 'SAU', 'english_name' => 'Saudi Arabia', 'phone_code' => '+966', 'currency' => 'Saudi Riyal', 'currency_code' => 'SAR', 'capital' => 'Riyadh'],
            ['is_enabled' => true, 'arabic_name' => 'الولايات المتحدة الأمريكية', 'iso' => 'US', 'iso3' => 'USA', 'english_name' => 'United States of America', 'phone_code' => '+1', 'currency' => 'US Dollar', 'currency_code' => 'USD', 'capital' => 'Washington, D.C.'],
            ['is_enabled' => true, 'arabic_name' => 'اليابان', 'iso' => 'JP', 'iso3' => 'JPN', 'english_name' => 'Japan', 'phone_code' => '+81', 'currency' => 'Japanese Yen', 'currency_code' => 'JPY', 'capital' => 'Tokyo'],
            ['is_enabled' => true, 'arabic_name' => 'الصين', 'iso' => 'CN', 'iso3' => 'CHN', 'english_name' => 'China', 'phone_code' => '+86', 'currency' => 'Renminbi', 'currency_code' => 'CNY', 'capital' => 'Beijing'],
            ['is_enabled' => true, 'arabic_name' => 'إيطاليا', 'iso' => 'IT', 'iso3' => 'ITA', 'english_name' => 'Italy', 'phone_code' => '+39', 'currency' => 'Euro', 'currency_code' => 'EUR', 'capital' => 'Rome'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
