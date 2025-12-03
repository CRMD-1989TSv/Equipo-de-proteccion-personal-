<?php

namespace App\Http\Controllers;

use App\Models\Epp;
use App\Models\valeEquipo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class EppController extends Controller
{
    /**
     * Constructor con middleware de autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    

    /**
     * Muestra el listado de EPPs
     */
   public function index()
{
    $epps = Epp::all();

    // 🔹 Si el usuario logueado es admin o superAdmin y hay EPP con unidades < 5
    if (auth()->check() && in_array(auth()->user()->role, ['admin', 'superAdmin'])) {
        $lowStock = $epps->where('eppUnidades', '<', 5);
        if ($lowStock->count() > 0) {
            $mensaje = '⚠️ Algunos EPPs tienen menos de 5 unidades disponibles.';
            // Pasar mensaje a la vista
            return view('epp.index', compact('epps', 'mensaje'));
        }
    }

    return view('epp.index', compact('epps'));
}

    /**
     * Búsqueda AJAX de EPP por número de registro
     */
    public function fetchEpp(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');

            if (!empty($query) && DB::table('epps')->where('eppEco', '=', $query)->exists()) {

                $epp = DB::table('epps')
                    ->where('eppEco', '=', $query)
                    ->first();

                if ($epp) {
                    return response()->json([
                        'valeEnombre' => $epp->eppNombre ?? '',
                    ]);
                }

            } else {
                return response()->json([
                    'valeEnombre' => '',
                    'message' => 'NO HAY EPP RELACIONADO',
                ]);
            }
        }
    }

    /**
     * Muestra el formulario de creación de EPP
     */
    public function create()
    {
        return view('epp.create');
    }

    /**
     * Guarda un nuevo EPP en la base de datos
     */
    public function store(Request $request)
    {
        // 🔹 Validar los datos del formulario
        $request->validate([
            'eppEco' => 'required|numeric',
            'eppNombre' => 'required|string|max:255',
            'eppTalla' => 'required|string|max:100',
            'eppImagen' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'eppUnidades' => 'required|numeric',
            'eppDestino' => 'required|string|max:255',
        ]);

        // 🔹 Crear nueva instancia
        $registerEpp = new Epp();

        $registerEpp->eppEco = $request->eppEco;
        $registerEpp->eppNombre = $request->eppNombre;
        $registerEpp->eppTalla = $request->eppTalla;
        $registerEpp->eppUnidades = $request->eppUnidades;
        $registerEpp->eppDestino = $request->eppDestino;

         if($request->hasFile('eppImagen')){ 

         $registerEpp['eppImagen']=$request->file('eppImagen')->store('images','public');

        } 
        $registerEpp->save();
         return redirect('panel');
       



    }

    /**
     * Muestra la vista de edición
     */
    public function edit($id)
    {
        $dato = Epp::findOrFail($id);
        return view('epp.edit', compact('dato'));
    }

    /**
     * Actualiza un EPP existente
     */
    public function update(Request $request, $id)
{
    $registerEpp = Epp::findOrFail($id);

    $request->validate([
        'eppEco' => 'required|numeric',
        'eppNombre' => 'required|string|max:255',
        'eppTalla' => 'required|string|max:100',
        'eppImagen' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'eppUnidades' => 'required|numeric',
        'eppDestino' => 'required|string|max:255',
    ]);

    $registerEpp->eppEco = $request->eppEco;
    $registerEpp->eppNombre = $request->eppNombre;
    $registerEpp->eppTalla = $request->eppTalla;
    $registerEpp->eppUnidades = $request->eppUnidades;
    $registerEpp->eppDestino = $request->eppDestino;

    // ✅ Solo si se sube una nueva imagen, la actualiza
    if ($request->hasFile('eppImagen')) {
        // Opcional: eliminar la imagen anterior si existe
        if ($registerEpp->eppImagen && Storage::disk('public')->exists($registerEpp->eppImagen)) {
            Storage::disk('public')->delete($registerEpp->eppImagen);
        }

        $registerEpp->eppImagen = $request->file('eppImagen')->store('images', 'public');
    }

    $registerEpp->save();

    return redirect('panel')->with('success', 'EPP actualizado correctamente');
}


    /**
     * Elimina un EPP
     */
    public function destroy($id)
    {
        EPP::destroy($id); 
        return redirect('panel')->with('success', 'EPP eliminado correctamente');
    }
}
