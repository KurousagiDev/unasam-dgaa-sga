<?php

use Illuminate\Database\Seeder;
use ComunidadesCampesinas\Database\Seeders\ComunidadesCampesinasSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ComunidadesCampesinasSeeder::class);
    }
}
