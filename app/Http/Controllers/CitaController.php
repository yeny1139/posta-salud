<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PersonalMedico;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha'  => ['nullable', 'date_format:Y-m-d'],
            'estado' => ['nullable', Rule::in(Cita::ESTADOS)],
            'medico' => ['nullable', 'integer'],
        ], [
            'fecha.date_format' => 'La fecha del filtro no es válida.',
            'estado.in'         => 'El estado del filtro no es válido.',
        ]);

        $citas = Cita::query()
            ->visiblesPara($request->user())
            ->with(['paciente', 'personalMedico'])
            ->when($request->filled('fecha'),
                fn ($q) => $q->delDia(Carbon::parse($request->input('fecha'))))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->filled('medico'),
                fn ($q) => $q->where('personal_medico_id', $request->input('medico')))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('paciente', function ($p) use ($buscar) {
                    $p->where(function ($p) use ($buscar) {
                        $p->where('apellidos', 'ilike', "%$buscar%")
                          ->orWhere('dni', 'like', "$buscar%");
                    });
                });
            })
            ->orderByDesc('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        return view('citas.index', [
            'citas'   => $citas,
            'medicos' => PersonalMedico::orderBy('apellidos')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $cita = new Cita([
            'paciente_id'        => $request->query('paciente'),
            'personal_medico_id' => $request->query('medico'),
        ]);

        return view('citas.create', $this->datosFormulario(
            $cita, $request->query('fecha'), $request->query('hora')
        ));
    }

    public function store(StoreCitaRequest $request)
    {
        $cita = Cita::create($this->datosDe($request) + ['estado' => 'pendiente']);

        return redirect()->route('citas.show', $cita)
            ->with('ok', 'Cita programada para el ' . $cita->fecha_hora->format('d/m/Y H:i') . '.');
    }

    public function show(Cita $cita)
    {
        //
    }

    public function edit(Cita $cita)
    {
        //
    }

    public function update(UpdateCitaRequest $request, Cita $cita)
    {
        //
    }

    private function datosFormulario(Cita $cita, ?string $fecha, ?string $hora): array
    {
        return [
            'cita'      => $cita,
            'pacientes' => Paciente::orderBy('apellidos')->orderBy('nombres')->get(),
            'medicos'   => PersonalMedico::activos()->orderBy('apellidos')->get(),
            'turnos'    => Cita::turnos(),
            'fecha'     => $fecha,
            'hora'      => $hora,
        ];
    }

    private function datosDe(CitaRequest $request): array
    {
        $datos = $request->validated();
        $inicio = Carbon::parse($datos['fecha_hora']);

        return [
            'paciente_id'        => $datos['paciente_id'],
            'personal_medico_id' => $datos['personal_medico_id'],
            'fecha_hora'         => $inicio,
            'fecha_hora_fin'     => $inicio->copy()->addMinutes(Cita::DURACION_MINUTOS),
            'motivo'             => $datos['motivo'],
        ];
    }
    public function create(Request $request) 
{ 
    $cita = new Cita([ 
        'paciente_id'        => $request->query('paciente'), 
        'personal_medico_id' => $request->query('medico'), 
    ]); 
  
    return view('citas.create', $this->datosFormulario( 
        $cita, $request->query('fecha'), $request->query('hora'))); 
} 
  
public function store(StoreCitaRequest $request) 
{ 
    $cita = Cita::create($this->datosDe($request) + ['estado' => 'pendiente']); 
  
    return redirect()->route('citas.show', $cita) 
        ->with('ok', 'Cita programada para el ' 
            . $cita->fecha_hora->format('d/m/Y H:i') . '.'); 
} 
  
private function datosFormulario(Cita $cita, ?string $fecha, ?string $hora): array 
{ 
    return [ 
        'cita'      => $cita, 
        'pacientes' => Paciente::orderBy('apellidos')->orderBy('nombres')->get(), 
        'medicos'   => PersonalMedico::activos()->orderBy('apellidos')->get(), 
        'turnos'    => Cita::turnos(), 
        'fecha'     => $fecha, 
        'hora'      => $hora, 
    ]; 
} 
  
// Calcula el fin de la cita: inicio + duración (RN02) 
private function datosDe(CitaRequest $request): array 
{ 
    $datos  = $request->validated(); 
    $inicio = Carbon::parse($datos['fecha_hora']); 
  
    return [ 
        'paciente_id'        => $datos['paciente_id'], 
  'personal_medico_id' => $datos['personal_medico_id'], 
        'fecha_hora'         => $inicio, 
        'fecha_hora_fin'     => $inicio->copy()->addMinutes(Cita::DURACION_MINUTOS), 
        'motivo'             => $datos['motivo'], 
    ]; 
} 
}