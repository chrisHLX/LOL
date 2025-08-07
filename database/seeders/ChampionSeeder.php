<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Champion;

class ChampionSeeder extends Seeder
{
    public function run()
    {
        $json = file_get_contents(database_path('data/champions.json'));
        $champions = json_decode($json, true);

        foreach ($champions as $champ) {
            Champion::updateOrCreate(
                ['champion_id' => $champ['id']],
                ['name' => $champ['name']]
            );
        }
    }
}
