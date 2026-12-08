<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;


class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            '51.71' => [
                ['code' => '51.71.01', 'name' => 'Denpasar Selatan'],
                ['code' => '51.71.02', 'name' => 'Denpasar Timur'],
                ['code' => '51.71.03', 'name' => 'Denpasar Barat'],
                ['code' => '51.71.04', 'name' => 'Denpasar Utara'],
            ],
            '51.03' => [
                ['code' => '51.03.01', 'name' => 'Kuta Selatan'],
                ['code' => '51.03.02', 'name' => 'Kuta'],
                ['code' => '51.03.03', 'name' => 'Kuta Utara'],
            ],
            '51.04' => [
                ['code' => '51.04.01', 'name' => 'Sukawati'],
                ['code' => '51.04.02', 'name' => 'Blahbatuh'],
                ['code' => '51.04.03', 'name' => 'Gianyar'],
            ],
            '51.02' => [
                ['code' => '51.02.05', 'name' => 'Tabanan'],
                ['code' => '51.02.06', 'name' => 'Kediri'],
                ['code' => '51.02.08', 'name' => 'Baturiti'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();
            foreach ($districts as $district) {
                District::create($district + ['city_id' => $city->id]);
            }
        }
    }
}
