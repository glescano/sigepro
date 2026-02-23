<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoManoObraController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $productos = \App\Models\Producto::all();
        return view("productos/index")
                        ->with(["productos" => $productos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function createWithProduct($id) {
        $producto = \App\Models\Producto::findOrFail($id);
        $manosObra = \App\Models\ManoObra::all();
        return view("productos-manoobra/create")
                        ->with(["producto" => $producto,
                            "manosObra" => $manosObra]);
    }
    
    function actualizarPrecioProducto($idProducto){
        $manosObra = \App\Models\ProductoManoObra::where('productos_id', $idProducto)->get();
        $precio = 0;
        foreach($manosObra as $mo){
            $precio = $mo->precio + $precio;
        }
        
        $producto = \App\Models\Producto::findOrFail($idProducto);
        $producto->precio = $precio;
        $producto->save();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        $manoObra = \App\Models\ManoObra::findOrFail($request->input("manoObra"));
        $precio = (intval($request->input("minutos")) / 60) * $manoObra->precio_hora;
        $idProducto = intval($request->input("idProducto"));

        \App\Models\ProductoManoObra::create([
            "manos_obra_id" => $manoObra->id,
            "minutos" => intval($request->input("minutos")),
            "precio" => $precio,
            "productos_id" => $idProducto
        ]);
        
        //Se debe actualizar el precio del producto
        $this->actualizarPrecioProducto($idProducto);

        return redirect("productos-manoobra/$idProducto");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $producto = \App\Models\Producto::findOrFail($id);
        $manosObraAsociadas = DB::table("productos_mano_obra as pmo")
                        ->join("manos_obra as mo", function ($join) {
                            $join->on("pmo.manos_obra_id", "=", "mo.id");
                        })
                        ->select("pmo.id", "pmo.manos_obra_id", "pmo.minutos",
                                "pmo.precio", "pmo.productos_id", "mo.nombre")
                        ->where("productos_id", $id)->get();

        return view("productos-manoobra/show")
                        ->with(["manosObra" => $manosObraAsociadas,
                            "producto" => $producto]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $productoManoObra = \App\Models\ProductoManoObra::findOrFail($id);
        $producto = \App\Models\Producto::findOrFail($productoManoObra->productos_id);
        $manoObra = \App\Models\ManoObra::findOrFail($productoManoObra->manos_obra_id);
        return view("productos-manoobra/edit")
                        ->with(["productoManoObra" => $productoManoObra,
                            "producto" => $producto,
                            "manoObra" => $manoObra]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        $productoManoObra = \App\Models\ProductoManoObra::findOrFail($id);
        $manoObra = \App\Models\ManoObra::findOrFail($productoManoObra->manos_obra_id);
        $precio = (intval($request->input("minutos")) / 60) * $manoObra->precio_hora;
        
        $productoManoObra->minutos = intval($request->input("minutos"));
        $productoManoObra->precio = $precio;
        $productoManoObra->save();
        
        //Se debe actualizar el precio del producto
        $this->actualizarPrecioProducto($productoManoObra->productos_id);

        return redirect()->route("productos-manoobra.show", ["productos_manoobra" => $productoManoObra->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $productoManoObra = \App\Models\ProductoManoObra::findOrFail($id);
        $idProducto = $productoManoObra->productos_id;
        $productoManoObra->delete();
        return redirect()->route("productos-manoobra.show", ["productos_manoobra" => $idProducto]);
    }
    
    public function getTotalHoras(Request $request){
        
        $idProd = $request->input('idProd');
        // se recupera en minutos
        $manosObras = \App\Models\ProductoManoObra::where('productos_id', $idProd)->get();
        $totalMin = 0;
        foreach($manosObras as $mo){
            $totalMin += $mo->minutos;
        }           

        // Return a JSON response
        return response()->json([
            'status' => 'success',
            'message' => 'Data received successfully!',
            'data' => $totalMin/60
        ]);
    }
}
