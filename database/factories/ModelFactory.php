<?php

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/

use Faker\Generator as Faker;

$factory->define(App\User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'password' => bcrypt('password'),
        'remember_token' => str_random(10),
    ];
});

$factory->define(App\Evento::class, function (Faker $faker) {
    // Arreglo de tipos definido directamente para evitar que Faker reciba null y falle count()
    $tipos = ['ingreso', 'egreso', 'novedad', 'incidente', 'ronda', 'otro'];
    $turnos = ['mañana', 'tarde', 'noche'];

    return [
        'user_id' => function () {
            return \DB::table('users')->inRandomOrder()->first()->id;
        },
        'fecha_evento' => $faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
        'hora_evento' => $faker->time('H:i:s'),
        'tipo_evento' => $faker->randomElement($tipos),
        'turno' => $faker->randomElement($turnos),
        'descripcion' => $faker->sentence(12),
    ];
});