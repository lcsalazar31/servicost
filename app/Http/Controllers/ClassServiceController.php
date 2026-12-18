<?php

namespace App\Http\Controllers;

use App\Models\ClassService;
use Illuminate\Http\Request;

class ClassServiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  ClassService::where('isVisible',1)->get();
        return view('configuration.classService', compact('datas'));
    }
    public function store(Request $request){   
        $data = new ClassService();
        $data->name = $request->txtNombre;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_classservice_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = ClassService::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_classservice_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = ClassService::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        //$data->delete();
        return redirect()->route('conf_classservice_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = ClassService::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_classservice_inicio')->with('flash','Estado editado con exito');
    }
}
