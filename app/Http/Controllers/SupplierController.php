<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  Supplier::where('isVisible',1)->get();
        return view('buy.supplier', compact('datas'));
    }
    public function store(Request $request){   
        $data = new Supplier();
        $data->nit = $request->txtNit;
        $data->name = $request->txtNombre;
        $data->phone = $request->txtTelefono;
        $data->address = $request->txtDireccion;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('supplier_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Supplier::find($id);
        $data->nit = $request->txtNitE;
        $data->name = $request->txtNombreE;
        $data->phone = $request->txtTelefonoE;
        $data->address = $request->txtDireccionE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('supplier_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Supplier::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('supplier_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Supplier::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('supplier_inicio')->with('flash','Estado editado con exito');
    }
}
