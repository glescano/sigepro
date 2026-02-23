<?php

namespace App\Http\Controllers;

use App\Models\Parametro;
use Illuminate\Http\Request;

class ParametroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $parametros = \App\Models\Parametro::all();
        return view("parametros/index")
                        ->with(compact('parametros'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("parametros/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        \App\Models\Parametro::create([
            "nombre" => $request->input("nombre"),
            "valor" => $request->input("valor")
        ]);

        return redirect()->route("parametros.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Parametro  $parametro
     * @return \Illuminate\Http\Response
     */
    public function show(Parametro $id)
    {
        $parametro = \App\Models\Parametro::findOrFail($id);
        return view("parametros/show")
                        ->with(compact('parametro'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Parametro  $parametro
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $parametro = \App\Models\Parametro::findOrFail($id);
        return view("parametros/edit")
                        ->with(compact("parametro"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Parametro  $parametro
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $parametro = \App\Models\Parametro::findOrFail($id);
        $parametro->nombre = $request->input("nombre");
        $parametro->valor = $request->input("valor");
        $parametro->save();
        
        return redirect()->route("parametros.index");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Parametro  $parametro
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $parametro = \App\Models\Parametro::findOrFail($id);
        $parametro->delete();
        return redirect()->route("parametros.index");
    }
}
