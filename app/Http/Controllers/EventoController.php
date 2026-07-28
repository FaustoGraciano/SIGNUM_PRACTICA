<?php

namespace App\Http\Controllers;

use App\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with('user')
            ->orderBy('fecha_evento', 'desc')
            ->orderBy('hora_evento', 'desc')
            ->paginate(15);

        return view('eventos.index', compact('eventos'));
    }

    public function create()
    {
        $tiposEvento = Evento::$tiposEvento;

        return view('eventos.create', compact('tiposEvento'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'fecha_evento' => 'required|date',
            'hora_evento' => 'required|date_format:H:i',
            'tipo_evento' => 'required|in:' . implode(',', array_keys(Evento::$tiposEvento)),
            'turno' => 'in:,mañana,tarde,noche',
            'descripcion' => 'required|string',
        ]);

        Evento::create([
            'user_id' => Auth::id(),
            'fecha_evento' => $request->fecha_evento,
            'hora_evento' => $request->hora_evento,
            'tipo_evento' => $request->tipo_evento,
            'turno' => $request->turno,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('eventos.index')
            ->with('success', 'Evento registrado correctamente.');
    }
}