<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Insured;
use App\Models\City;

class InsuredController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $cities = City::where('isVisible',1)->orderBy('name', 'asc')->get();
        $datas =  Insured::where('isVisible',1)->get();
        return view('service.insured', compact('datas', 'cities'));
    }
    public function store(Request $request){   
        $data = new Insured();
        $data->cc = $request->txtCc;
        $data->name = $request->txtNombre;
        $data->phone = $request->txtTelefono;
        $data->idCity = $request->txtCiudad;
        $data->address = $request->txtDireccion;
        $data->email = $request->txtEmail;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('insured_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Insured::find($id);
        $data->cc = $request->txtCcE;
        $data->name = $request->txtNombreE;
        $data->phone = $request->txtTelefonoE;
        $data->idCity = $request->txtCiudadE;
        $data->address = $request->txtDireccionE;
        $data->email = $request->txtEmailE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('insured_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Insured::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('insured_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Insured::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('insured_inicio')->with('flash','Estado editado con exito');
    }
}
