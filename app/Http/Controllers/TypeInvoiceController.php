<?php

namespace App\Http\Controllers;

use App\Models\TypeInvoice;
use Illuminate\Http\Request;

class TypeInvoiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  TypeInvoice::where('isVisible',1)->get();
        return view('configuration.typeinvoice', compact('datas'));
    }
    public function store(Request $request){   
        $data = new TypeInvoice();
        $data->name = $request->txtNombre;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_typeinvoice_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = TypeInvoice::find($id);
        $data->name = $request->txtNombreE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('conf_typeinvoice_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = TypeInvoice::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('conf_typeinvoice_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = TypeInvoice::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_typeinvoice_inicio')->with('flash','Estado editado con exito');
    }
}
