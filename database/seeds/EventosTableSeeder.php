<?php

use Illuminate\Database\Seeder;
use App\Evento;

class EventosTableSeeder extends Seeder
{
    public function run()
    {
        for ($i = 0; $i < 10; $i++) {
            factory(App\Evento::class)->create();
}
    }
}