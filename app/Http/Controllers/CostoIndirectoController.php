<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CostoIndirectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $costosIndirectos = \App\Models\CostoIndirecto::all();
        return view("costosindirectos/index")
                        ->with(compact("costosIndirectos"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("costosindirectos/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        \App\Models\CostoIndirecto::create([
            "nombre" => $request->input("nombre"),
            "monto" => $request->input("monto"),
        ]);

        return redirect("costos-indirectos");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // No implementado
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $costoIndirecto = \App\Models\CostoIndirecto::findOrFail($id);
        return view("costosindirectos/edit")
                        ->with(compact("costoIndirecto"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $costoIndirecto = \App\Models\CostoIndirecto::findOrFail($id);
        $costoIndirecto->nombre = $request->input("nombre");
        $costoIndirecto->monto = $request->input("monto");
        $costoIndirecto->save();
        
        return redirect("costos-indirectos");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $costoIndirecto = \App\Models\CostoIndirecto::findOrFail($id);
        $costoIndirecto->delete();
        return redirect("costos-indirectos");
    }
}
