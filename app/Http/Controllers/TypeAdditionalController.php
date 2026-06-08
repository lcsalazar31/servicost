<?php

namespace App\Http\Controllers;

use App\Models\TypeAdditional;
use Illuminate\Http\Request;

class TypeAdditionalController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  TypeAdditional::all();
        return view('configuration.typeadditional', compact('datas'));
    }
    public function store(Request $request){   
        $data = new TypeAdditional();
        $data->name = $request->txtNombre;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_typeadditional_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = TypeAdditional::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_typeadditional_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = TypeAdditional::find($id);
        $data->delete();
        return redirect()->route('conf_typeadditional_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = TypeAdditional::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_typeadditional_inicio')->with('flash','Estado editado con exito');
    }
}
