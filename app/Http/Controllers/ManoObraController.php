<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManoObraController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $manosObra = \App\Models\ManoObra::all();
        return view("manosobra/index")
                        ->with(["manosobra" => $manosObra]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        return view("manosobra/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        \App\Models\ManoObra::create([
            "nombre" => $request->input("nombre"),
            "precio_hora" => $request->input("precio"),
        ]);

        return redirect("manos-obra");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $manoObra = \App\Models\ManoObra::findOrFail($id);
        return view("manosobra/show")
                        ->with(["manoobra" => $manoObra]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $manoObra = \App\Models\ManoObra::findOrFail($id);
        return view("manosobra/edit")
                        ->with(["manoobra" => $manoObra]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        $manoObra = \App\Models\ManoObra::findOrFail($id);
        $manoObra->nombre = $request->input("nombre");
        $manoObra->precio_hora = $request->input("precio");
        $manoObra->save();
        
        return redirect("manos-obra");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $manoObra = \App\Models\ManoObra::findOrFail($id);
        $manoObra->delete();
        return redirect("manos-obra");
    }
}
