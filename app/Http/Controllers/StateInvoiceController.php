<?php

namespace App\Http\Controllers;

use App\Models\StateInvoice;
use Illuminate\Http\Request;

class StateInvoiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  StateInvoice::where('isVisible',1)->get();
        return view('configuration.stateInvoice', compact('datas'));
    }
    public function store(Request $request){   
        $data = new StateInvoice();
        $data->name = $request->txtNombre;
        $data->color = $request->txtColor;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_stateinvoice_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = StateInvoice::find($id);
        $data->name = $request->txtNombreE;
        $data->color = $request->txtColorE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_stateinvoice_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = StateInvoice::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('conf_stateinvoice_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = StateInvoice::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_stateinvoice_inicio')->with('flash','Estado editado con exito');
    }
}
