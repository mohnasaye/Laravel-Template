<?php

namespace Database\Seeders;

use App\Enums\ProfileTypes;
use App\Models\Country;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * A class defines the user table seeder
 */
class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
//        $palestine = Country::where('iso', 'PS')->first()->id;
//        $ksa = Country::where('iso', 'SA')->first()->id;

        $users = [
//            [
//                'name' => 'admin Oqoodi',
//                'user_type' => ProfileTypes::ADMIN->value,
//                'email_verified_at' => now(),
//                'mobile_verified_at' => now(),
//                'mobile' => '970599718338',
//                'country_id' => $palestine,
//                'password' => bcrypt('oqoodi@admin.com'),
//                'email' => 'admin@oqoodi.com',
//            ],
//            [
//                'name' => 'Dev Oqoodi',
//                'user_type' => ProfileTypes::ADMIN->value,
//                'email_verified_at' => now(),
//                'mobile_verified_at' => now(),
//                'mobile' => '',
//                'country_id' => $palestine,
//                'password' => bcrypt('dev@oqoodi.com'),
//                'email' => 'dev@oqoodi.com',
//            ],
//            ['name' => 'Provider Oqoodi',
//                'user_type' => ProfileTypes::PROVIDER->value,
//                'email_verified_at' => now(),
//                'mobile_verified_at' => now(),
//                'mobile' => '905314679981',
//                'country_id' => $palestine,
//                'password' => bcrypt('provider@oqoodi.com'),
//                'email' => 'provider@oqoodi.com',
//            ],
//            [
//                'name' => 'Seeker Oqoodi',
//                'user_type' => ProfileTypes::SEEKER->value,
//                'email_verified_at' => now(),
//                'mobile_verified_at' => now(),
//                'mobile' => '970569966214',
//                'country_id' => $ksa,
//                'password' => bcrypt('seeker@oqoodi.com'),
//                'email' => 'seeker@oqoodi.com',
//            ]
        ];

        User::insert($users);
    }
}
