<?php

namespace App\Http\Controllers;

use App\Models\ValeEquipo;
use App\Http\Controllers\Controller;
use App\Models\departamentos;
use App\Models\area;
use App\Models\epp;
use Carbon\Carbon;
use App\Models\empleado;
use Illuminate\Http\Request;
use App\Mail\solicitudVale;
use App\Mail\StockBajo;
use App\Mail\valeAceptado;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Http\Controllers\Auth;


class ValeEquipoController extends Controller
{
     public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $vale = ValeEquipo::orderBy('created_at', 'desc')->get();
        $departamento = departamentos::all();
        $empleado = empleado::all();
        $area = area::all();
        $epps = epp::all();
        $user = User::all();
        $fechaActual = Carbon::now();
        return view('valeEquipo.index', compact('vale', 'departamento','fechaActual','area', 'empleado', 'user','epps'));
    }

    public function actualizarEstado($id, Request $request)
    {
        $estadoSeleccionado = $request->input('estadoSeleccionado');
        $dato = ValeEquipo::find($id);
        $dato->valeEstado = $estadoSeleccionado;
        $dato->save();
        return redirect()->route('ValeEquipo')->with('mensaje', 'Estado actualizado con éxito');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamento = departamentos::all();
        $area = area::all();
        $empleado = empleado::all();
        $fechaActual = Carbon::now();
        return view('ValeEquipo.create', compact('departamento','area', 'fechaActual', 'empleado'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $registrerVale = new ValeEquipo();
        $registrerVale->valeNumero = $request->valeNumero;
        $registrerVale->valeFecha = $request->valeFecha;
        $registrerVale->valeSolicitante = $request->valeSolicitante;
        $registrerVale->valePuesto = $request->valePuesto;
        $registrerVale->valeArea = $request->valeArea;
        $registrerVale->valeUnidad = $request->valeUnidad;
        $registrerVale->valeNumeroepp = $request->valeNumeroepp;
        $registrerVale->valeEnombre = $request->valeEnombre;
        $registrerVale->valeTalla = $request->valeTalla;
        $registrerVale->valeUnidades = $request->valeUnidades;
        $registrerVale->valeMotivo = $request->valeMotivo;

        if($request->hasFile('valeImagen')){
            $registrerVale['valeImagen']=$request->file('valeImagen')->store('motive','public');
        }

        $registrerVale->valeEstado = 'Pendiente';
        $registrerVale->valeCantidad = '';
        $registrerVale->save();

        // Enviar correo de notificación
         Mail::to('cristianherrer157@gmail.com')->send(new solicitudVale());
        // Mail::to('aevo203@hotmail.com')->send(new solicitudVale());

        return redirect()->route('valeEquipo.create')->with('mensaje', 'Vale registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(ValeEquipo $valeEquipo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dato = ValeEquipo::findOrFail($id);
        $vale = ValeEquipo::all();
        $departamento = departamentos::all();
        $area = area::all();
        $empleado = empleado::all();
        $epps = epp::all();
        $fechaActual = Carbon::now();
        return view('valeEquipo.edit', compact('dato', 'departamento','area','fechaActual', 'empleado', 'epps', 'vale'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $ActualizarVale = ValeEquipo::findOrFail($id);
    $estadoAnterior = $ActualizarVale->valeEstado;
    $ActualizarVale->valeEstado = $request->valeEstado;
    $ActualizarVale->valeEcoepp = $request->valeEcoepp;
    $ActualizarVale->save();

    // Guardar quién valida el vale (admin o superAdmin)
    if (auth()->check() && in_array(auth()->user()->role, ['admin', 'superAdmin'])) {
        $ActualizarVale->valeCantidad = auth()->user()->name;
    }

    $ActualizarVale->save();

    // 📧 Correo del responsable (el mismo que recibe las notificaciones del vale)
    $correoResponsable = 'cristianherrer157@gmail.com';

    // 🧮 Buscar el EPP correspondiente al valeNumeroepp (eppEco)
    $epps = epp::where('eppEco', $ActualizarVale->valeNumeroepp)->first();

    if ($epps) {
        // Si el vale se acaba de aceptar, restamos las unidades
        if ($request->valeEstado === 'Aceptado' && $estadoAnterior !== 'Aceptado') {
            // Restar las unidades solicitadas
            $nuevaCantidad = max(0, $epps->eppUnidades - $ActualizarVale->valeUnidades);
            $epps->eppUnidades = $nuevaCantidad;
            $epps->save();

            // Enviar correo de confirmación de aceptación
            Mail::to($correoResponsable)->send(new valeAceptado($ActualizarVale));
        }
    }

    return redirect('valeEquipo')->with('mensaje', 'Vale actualizado correctamente');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ValeEquipo $valeEquipo)
    {
        //
    }

    
}

