<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productos = DB::table("productos")->paginate($perPage=10);
        //$productos = \App\Models\Producto::all();
        return view("productos/index")
                        ->with(["productos" => $productos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("productos/create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        \App\Models\Producto::create([
            "nombre" => $request->input("nombre"),
            "precio" => $request->input("precio"),
            "porcentaje_rentabilidad" => $request->input("porcentaje_rentabilidad"),
            "porcentaje_costo_indirecto" => $request->input("porcentaje_costo_indirecto"),
            "sobreescribe_precio" => $request->has("sobreescribe_precio") ? 1 : 0,
        ]);

        return redirect()->route("productos.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        return view("productos/show")
                        ->with(["producto" => $producto]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        return view("productos/edit")
                        ->with(["producto" => $producto]);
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
        $producto = \App\Models\Producto::findOrFail($id);
        $producto->nombre = $request->input("nombre");
        $producto->porcentaje_rentabilidad = $request->input("porcentaje_rentabilidad");
        $producto->porcentaje_costo_indirecto = $request->input("porcentaje_costo_indirecto");
        $producto->sobreescribe_precio = $request->has("sobreescribe_precio") ? 1 : 0;
        $producto->precio = $producto->sobreescribe_precio ? $request->input("precio") : $producto->precio;
        $producto->save();
        
        return redirect()->route("productos.index");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        $producto->delete();
        return redirect("productos");
    }
}
