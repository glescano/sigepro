<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PresupuestoController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $presupuestos = DB::table("presupuestos as p")
                ->join("clientes as c", function ($join) {
                    $join->on("p.clientes_id", "=", "c.id");
                })
                ->select("p.id", "p.fecha", "c.nombre", "c.apellido")
                ->get();
        return view("presupuestos/index")
                        ->with(compact('presupuestos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $productos = \App\Models\Producto::all();
        $clientes = \App\Models\Cliente::all();
        $param = \App\Models\Parametro::where('nombre', 'Total horas trabajadas por mes')->first();
        
        $costosIndirectos = \App\Models\CostoIndirecto::all();
        $totalCI = 0;
        foreach($costosIndirectos as $ci){
            $totalCI += $ci->monto;
        }
        return view("presupuestos/create")->with(compact(["productos", "clientes", "param", "totalCI"]));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        try {
            DB::beginTransaction();
            $fecha = Carbon::now();
            $presupuesto = \App\Models\Presupuesto::create([
                'fecha' => $fecha->format('Y-m-d H:m:s'),
                'es_venta' => 0,
                'clientes_id' => intval($request->input("cliente"))
            ]);

            $ids = $request->input("hdnId");
            $cantidades = $request->input("hdnCantidad");
            $montos = $request->input("hdnMonto");

            $productos = array_map(null, $ids, $cantidades, $montos);

            for ($i = 0; $i < count($productos); $i++) {
                \App\Models\PresupuestoProducto::create([
                    'productos_id' => intval($productos[$i][0]),
                    'cantidad' => intval($productos[$i][1]),
                    'monto' => floatval($productos[$i][2]),
                    'presupuestos_id' => $presupuesto->id
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route("presupuestos.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $presupuesto = \App\Models\Presupuesto::findOrFail($id);
        $cliente = \App\Models\Cliente::findOrFail($presupuesto->clientes_id);
        $productos = DB::table("productos as prod")
                        ->join("presupuestos_productos as p", function ($join) {
                            $join->on("prod.id", "=", "p.productos_id");
                        })
                        ->where("p.presupuestos_id", $presupuesto->id)
                        ->select("prod.nombre", "p.cantidad", "p.monto")->get();
        return view("presupuestos/show")
                        ->with(compact(["presupuesto", "cliente", "productos"]));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $presupuesto = \App\Models\Presupuesto::findOrFail($id);
        $cliente = \App\Models\Cliente::findOrFail($presupuesto->clientes_id);
        $productosPresupuesto = DB::table("productos as prod")
                        ->join("presupuestos_productos as p", function ($join) {
                            $join->on("prod.id", "=", "p.productos_id");
                        })
                        ->where("p.presupuestos_id", $presupuesto->id)
                        ->select("p.id", "prod.nombre", "p.cantidad", "p.monto")->get();
        $productos = \App\Models\Producto::all();
        
        $param = \App\Models\Parametro::where('nombre', 'Total horas trabajadas por mes')->first();        
        $costosIndirectos = \App\Models\CostoIndirecto::all();
        $totalCI = 0;
        foreach($costosIndirectos as $ci){
            $totalCI += $ci->monto;
        }
        
        return view("presupuestos/edit")
                        ->with(compact(["presupuesto",
                            "cliente",
                            "productosPresupuesto",
                            "productos",
                            "param",
                            "totalCI"]));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        try {
            DB::beginTransaction();
            $presupuesto = \App\Models\Presupuesto::findOrFail($id);

            $ids = $request->input("hdnId");
            $cantidades = $request->input("hdnCantidad");
            $montos = $request->input("hdnMonto");
            $eliminados = $request->input("eliminados");            
            
            if (isset($ids)){
                $productos = array_map(null, $ids, $cantidades, $montos);

                for ($i = 0; $i < count($productos); $i++) {
                    \App\Models\PresupuestoProducto::create([
                        'productos_id' => intval($productos[$i][0]),
                        'cantidad' => intval($productos[$i][1]),
                        'monto' => floatval($productos[$i][2]),
                        'presupuestos_id' => $presupuesto->id
                    ]);
                }
            }

            
            
            $prodEliminados = explode(",", $eliminados);
            foreach($prodEliminados as $idEliminado){
                \App\Models\PresupuestoProducto::destroy($idEliminado);
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route("presupuestos.index");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        $cliente = \App\Models\Presupuesto::findOrFail($id);
        $cliente->delete();
        return redirect()->route("presupuestos.index");
    }
}
