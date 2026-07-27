<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    protected $fillable = [
        'user_id', 'fecha_evento', 'hora_evento',
        'tipo_evento', 'turno', 'descripcion',
    ];

    public static $tiposEvento = [
        'ingreso'   => 'Ingreso',
        'egreso'    => 'Egreso',
        'novedad'   => 'Novedad',
        'incidente' => 'Incidente',
        'ronda'     => 'Ronda',
        'otro'      => 'Otro',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}