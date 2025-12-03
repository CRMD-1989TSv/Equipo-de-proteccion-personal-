<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\empleado;
use App\Models\departamentos;
use App\Models\EPP;
use App\Models\area;
use App\Models\valeEquipo;
class estadisticaValeController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
    
     public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $vale = valeEquipo::all();
        $departamento = departamentos::all();
        $empleado = empleado::all();
        $equipo = EPP::all();

        return view('estadisticasVale.index',compact('vale','departamento','empleado','equipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
