<?php

namespace App\Http\Controllers;

use App\Models\AdmService;
use App\Models\TypeService;
use Illuminate\Http\Request;

class AdmServiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  AdmService::where('isVisible',1)->get();
        $typeServ =  TypeService::where('state',1)->get();
        return view('configuration.admService', compact('datas','typeServ'));
    }
    public function store(Request $request){   
        $data = new AdmService();
        $data->name = $request->txtNombre;
        $data->comment = $request->txtObservacion;
        $data->idType = $request->txtTipoServicio;
        $data->price = $request->txtPrecio;
        $data->price_tec = $request->txtPrecioTec;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_admService_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = AdmService::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->idType = $request->txtTipoServicioE;
        $data->price = $request->txtPrecioE;
        $data->price_tec = $request->txtPrecioTecE;
        $data->save();
        return redirect()->route('conf_admService_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = AdmService::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('conf_admService_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = AdmService::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_admService_inicio')->with('flash','Estado editado con exito');
    }
}
