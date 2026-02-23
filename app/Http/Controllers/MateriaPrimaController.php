<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriaPrimaController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $matprimas = \App\Models\MateriaPrima::all();
        return view("materiasprimas/index")
                        ->with(["materiasPrimas" => $matprimas]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        return view("materiasprimas/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        \App\Models\MateriaPrima::create([
            "nombre" => $request->input("nombre"),
            "precio_unitario" => $request->input("precioUnitario"),
            "precio_total" => $request->input("precio")
        ]);

        return redirect("materias-primas");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $matprima = \App\Models\MateriaPrima::findOrFail($id);
        return view("materiasprimas/show")
                        ->with(["materiaprima" => $matprima]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $matprima = \App\Models\MateriaPrima::findOrFail($id);
        return view("materiasprimas/edit")
                        ->with(["materiaprima" => $matprima]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        $matPrima = \App\Models\MateriaPrima::findOrFail($id);
        $matPrima->nombre = $request->input("nombre");
        $matPrima->precio_total = $request->input("precio");
        $matPrima->precio_unitario = $request->input("precioUnitario");
        $matPrima->save();
        
        return redirect("materias-primas");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $matPrima = \App\Models\MateriaPrima::findOrFail($id);
        $matPrima->delete();
        return redirect("materias-primas");
    }
}
