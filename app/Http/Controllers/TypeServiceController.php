<?php

namespace App\Http\Controllers;

use App\Models\TypeService;
use Illuminate\Http\Request;

class TypeServiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    
    public function index(){
        $datas =  TypeService::where('isVisible',1)->get();
        return view('configuration.typeservice', compact('datas'));
    }
    public function store(Request $request){   
        $data = new TypeService();
        $data->name = $request->txtNombre;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_typeservice_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = TypeService::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_typeservice_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = TypeService::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        //$data->delete();
        return redirect()->route('conf_typeservice_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = TypeService::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_typeservice_inicio')->with('flash','Estado editado con exito');
    }
}
