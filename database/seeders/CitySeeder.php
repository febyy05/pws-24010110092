<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $province = Province::where('code', 'BALI')->firstOrFail();

        $cities = [
            ['code' => '51.02', 'name' => 'Kabupaten Tabanan'],
            ['code' => '51.03', 'name' => 'Kabupaten Badung'],
            ['code' => '51.04', 'name' => 'Kabupaten Gianyar'],
            ['code' => '51.71', 'name' => 'Kota Denpasar'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}
