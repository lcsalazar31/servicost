<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  Resource::where('isVisible',1)->get();
        return view('configuration.resource', compact('datas'));
    }
    public function store(Request $request){   
        $data = new Resource();
        $data->identi = $request->txtIdentificacion;
        $data->firstname = $request->txtNombre;
        $data->lastname = $request->txtApellido;
        $data->phone = $request->txtTelefono;
        $data->email = $request->txtEmail;
        $data->isTecnical = $request->txtEsTecnico;
        $data->isTransport = $request->txtEsTransporte;
        $data->isAdministrative = $request->txtEsAdministrativo;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('conf_resource_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Resource::find($id);
        $data->identi = $request->txtIdentificacionE;
        $data->firstname = $request->txtNombreE;
        $data->lastname = $request->txtApellidoE;
        $data->phone = $request->txtTelefonoE;
        $data->email = $request->txtEmailE;
        $data->isTecnical = $request->txtEsTecnicoE;
        $data->isTransport = $request->txtEsTransporteE;
        $data->isAdministrative = $request->txtEsAdministrativoE;
        $data->save();
        return redirect()->route('conf_resource_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Resource::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('conf_resource_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Resource::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('conf_resource_inicio')->with('flash','Estado editado con exito');
    }
}
