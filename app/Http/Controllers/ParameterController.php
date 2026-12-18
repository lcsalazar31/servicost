<?php

namespace App\Http\Controllers;

use App\Models\Parameter;
use App\Models\Parameter_Additional;
use App\Models\Parameter_Festive;

use Illuminate\Http\Request;

class ParameterController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    
    public function index(){
        $datas =  Parameter::all();
        $datas_pa =  Parameter_Additional::all();
        $datas_fe =  Parameter_Festive::all();
        return view('configuration.parameter', compact('datas','datas_pa','datas_fe'));
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Parameter::find($id);
        if($request->txtType == 1){
            $data->value = $request->txtValorNum;
        }else{
            $data->value = $request->txtValorFech;
        }
        $data->save();
        return redirect()->route('conf_parameter_inicio')->with('flash','Dato editado con exito');
    }
    public function update_add(Request $request){
        $datas_pa =  Parameter_Additional::all();
        $i=1;
        foreach ($datas_pa as $key) {
            $id = $key->id;
            $data = Parameter_Additional::find($id);
            $data->ini   = $request->input('txtHoraIni_'.$id);
            $data->end   = $request->input('txtHoraFin_'.$id);
            $data->value = $request->input('txtValor_'.$id);
            $data->save();
        }
        return redirect()->route('conf_parameter_inicio')->with('flash','Dato editado con exito');
    }

    public function store(Request $request){   
        $data = new Parameter_Festive();
        $data->date = $request->txtDate;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_parameter_inicio')->with('flash','Dato agregado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Parameter_Festive::find($id);
        $data->delete();
        return redirect()->route('conf_parameter_inicio')->with('flash','Dato eliminado con exito');
    }
}
