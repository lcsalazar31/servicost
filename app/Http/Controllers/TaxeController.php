<?php

namespace App\Http\Controllers;

use App\Models\Taxe;
use App\Models\TypeAdditional;
use App\Models\TypeBuy;
use App\Models\TypeInvoice;
use App\Models\TypeService;
use Illuminate\Http\Request;

class TaxeController extends Controller
{
    //
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  Taxe::all();
        $typeServ =  TypeService::where('state',1)->get();
        $typeInvo =  TypeInvoice::where('state',1)->get();
        $typeAddi =  TypeAdditional::where('state',1)->get();
        $typeBuy =  TypeBuy::where('state',1)->get();
        return view('configuration.taxes', compact('datas','typeServ','typeInvo','typeAddi','typeBuy'));
    }
    public function store(Request $request){   
        $data = new Taxe();
        $data->name = $request->txtNombre;
        $data->percentage = $request->txtPorcentaje;
        $data->typeTaxes = $request->txtTipoImpuesto;
        switch ($request->txtTipoImpuesto) {
            case 1: $data->idType = $request->txtTipoServicio; break;
            case 2: $data->idType = $request->txtTipoFactura; break;
            case 3: $data->idType = $request->txtTipoAdicional; break;
            case 4: $data->idType = $request->txtTipoCompra; break;
        }
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_taxe_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Taxe::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_taxe_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Taxe::find($id);
        $data->delete();
        return redirect()->route('conf_taxe_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Taxe::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_taxe_inicio')->with('flash','Estado editado con exito');
    }
}
