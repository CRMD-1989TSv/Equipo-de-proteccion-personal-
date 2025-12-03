<?php

namespace App\Http\Controllers;

use App\Models\empleado;
use App\Models\valeEquipo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\departamentos;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestra la lista de empleados.
     */
    public function index()
    {
        $empleado = empleado::all();
        $departamento = departamentos::all();
        return view('empleado.index', compact('empleado', 'departamento','area'));
    }

    /**
     * Busca un empleado por número y devuelve su información vía AJAX.
     */
    public function fetchEmp(Request $request)
    {
        if ($request->ajax()) {

            $query = $request->get('query');

            // Verifica que haya un número de empleado ingresado
            if (!empty($query) && empleado::where('empleadoNumero', '=', $query)->exists()) {

                // Obtiene el registro del empleado
                $empleado = DB::table('empleados')
                    ->where('empleadoNumero', '=', $query)
                    ->first();

                if ($empleado) {
                    // Prepara la información a enviar en formato JSON
                    $info = [
                        'valeSolicitante'  => $empleado->empleadoNombre ?? '',
                        'valePuesto'       => $empleado->empleadoPuesto ?? '',
                        'valeDepartamento' => $empleado->empleadoDepartamento ?? '',
                        'valeArea'       => $empleado->empleadoArea ?? '',
                        'valeUnidad'       => $empleado->empleadoUnidad ?? '',
                    ];

                    return response()->json($info);
                }

            } else {
                // Si no existe el empleado y el número tiene 3 caracteres
                if (strlen($query) == 3) {
                    return response()->json([
                        'message'          => 'NO HAY EMPLEADO RELACIONADO',
                        'valeSolicitante'  => '',
                        'valePuesto'       => '',
                        'valeDepartamento' => '',
                        'valeArea'       => '', 
                        'valeUnidad'       => ''
                    ]);
                }
            }
        }
    }

    /**
     * Muestra el formulario para crear un nuevo empleado.
     */
    public function create()
    {
        $departamento = departamentos::all();
        return view('empleado.create', compact('departamento','area'));
    }

    /**
     * Guarda un nuevo empleado en la base de datos.
     */
    public function store(Request $request)
    {
        $registrerEmpleado = new empleado();

        $registrerEmpleado->empleadoNumero = $request->empleadoNumero;
        $registrerEmpleado->empleadoNombre = $request->empleadoNombre;
        $registrerEmpleado->empleadoPuesto = $request->empleadoPuesto;
        $registrerEmpleado->empleadoDepartamento = $request->empleadoDepartamento;
        $registrerEmpleado->empleadoArea = $request->empleadoArea;
        $registrerEmpleado->empleadoUnidad = $request->empleadoUnidad;

        $registrerEmpleado->save();
        return redirect('panel');
    }

    /**
     * Muestra los detalles de un empleado.
     */
    public function show(empleado $empleado)
    {
        //
    }

    /**
     * Muestra el formulario para editar un empleado existente.
     */
    public function edit($id)
    {
        $dato = empleado::findOrFail($id);
        $departamento = departamentos::all();
        return view('empleado.edit', compact('dato', 'departamento','area'));
    }

    /**
     * Actualiza la información de un empleado en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $registrerEmpleado = empleado::find($id);
        $registrerEmpleado->empleadoNumero = $request->empleadoNumero;
        $registrerEmpleado->empleadoNombre = $request->empleadoNombre;
        $registrerEmpleado->empleadoPuesto = $request->empleadoPuesto;
        $registrerEmpleado->empleadoUnidad = $request->empleadoUnidad;
        $registrerEmpleado->empleadoDepartamento = $request->empleadoDepartamento;
        $registrerEmpleado->empleadoArea = $request->empleadoArea;

        $registrerEmpleado->save();
        return redirect('panel');
    }

    /**
     * Elimina un empleado.
     */
    public function destroy($id)
    {
        empleado::destroy($id);
        return redirect('panel')->with('success', 'Empleado eliminado correctamente');
    }
}
