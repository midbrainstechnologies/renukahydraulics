<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\DB;

class StateCitySeeder extends Seeder
{
    public function run()
    {
         DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    City::truncate();
    State::truncate();

    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $content = file_get_contents(storage_path('app/cities.js'));

        preg_match('/var state_arr = new Array\\((.*?)\\);/s', $content, $stateMatch);

        preg_match_all('/s_a\\[(\\d+)\\]="(.*?)";/s', $content, $cityMatches);

        $statesRaw = $stateMatch[1];

        preg_match_all('/"([^"]+)"/', $statesRaw, $states);

        $states = $states[1];

        foreach ($states as $index => $stateName) {

            $state = State::create([
                'name' => trim($stateName)
            ]);

            foreach ($cityMatches[1] as $k => $cityIndex) {

                if ((int)$cityIndex == ($index + 1)) {

                    $cities = explode('|', $cityMatches[2][$k]);

                    foreach ($cities as $city) {

                        $city = trim($city);

                        if ($city != '') {

                            City::create([
                                'state_id' => $state->id,
                                'name' => $city
                            ]);
                        }
                    }
                }
            }
        }
    }
}
