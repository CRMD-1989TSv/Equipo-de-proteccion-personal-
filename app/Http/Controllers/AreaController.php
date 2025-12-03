<?php

namespace App\Http\Controllers;

use App\Models\area;
use App\Http\Models\valeEquipo;
use App\Models\departamentos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class AreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
     public function showEncriptado($area_encriptado)
    {
        try {
            $area_id = Crypt::decrypt($area_encriptado);
            $area = area::findOrFail($area_id);
            // Realiza cualquier otra lógica que necesites para mostrar el recurso
            return view('areas.show', compact('area'));
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Manejar el error de descifrado aquí
        }
    }
     
    public function index()
    {
        $area = area::all();
        $departamento = departamentos::all();
        return view('area.index', compact('area','departamento'));
        
    }

    public function fetchAre(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query');


            if ($query != '' && area::where('id', '=', $query)->exists()) {
                $response = DB::table('areas')->where('id', 'like', $query)->get();
                $data = $response;

                foreach ($data as $key) {
                    $info = array(
                        'valeCc' => $key->areaCC,
                    );
                }
                echo json_encode($info);
            } else {
                if (strlen($query) == 3) {
                    echo json_encode("NO HAY DEPARTAMENTOS REALACIONADO");
                    $info = array(
                        'valeCc' => '',
                    );
                }
            }
        }
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamento = departamentos::all();
        return view('area.create', compact('departamento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $registrerArea = new area();
        $registrerArea->areaNombre = $request->areaNombre;
        $registrerArea->areaDepartamento = $request->areaDepartamento;
        $registrerArea->areaDescripcion = $request->areaDescripcion;

        $registrerArea->save();

        return redirect('panel');
    }

    /**
     * Display the specified resource.
     */
    public function show(area $area)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dato = area::findOrFail($id);
        $departamento = departamentos::all();
        return view('area.edit', compact('dato','departamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $registrerArea = area::find($id);

        $registrerArea->areaNombre = $request->areaNombre;
        $registrerArea->areaDepartamento = $request->areaDepartamento;
        $registrerArea->areaDescripcion = $request->areaDescripcion;
        $registrerArea->save();

        return redirect('panel');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(area $area)
    {
        //
    }
}
