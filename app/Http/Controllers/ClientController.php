<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Taxe;
use App\Models\TaxesApplyClient;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  Client::where('isVisible',1)->get();
        $taxesNot =  TaxesApplyClient::join('taxes', 'taxes_apply_clients.idTaxes','=','taxes.id')
                        ->select('taxes_apply_clients.id as idNot','taxes_apply_clients.idTaxes', 'taxes_apply_clients.idClient','taxes.name','taxes.percentage',)->get();

        /*$taxes =  Taxe::leftJoin('taxes_apply_clients', 'taxes_apply_clients.idTaxes','=','taxes.id')
                        ->where("taxes.typeTaxes",2)
                        ->select("taxes_apply_clients.idClient","taxes.*")
                        ->get();*/

        $taxes =  Taxe::where("taxes.typeTaxes",2)
                        ->select("taxes.*")
                        ->get();

        return view('invoici.client', compact('datas','taxes','taxesNot'));
    }
    public function store(Request $request){   
        $data = new Client();
        $data->identi = $request->txtNit;
        $data->name = $request->txtNombre;
        $data->email = $request->txtEmail;
        $data->adreess = $request->txtDireccion;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('client_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Client::find($id);
        $data->identi = $request->txtNitE;
        $data->name = $request->txtNombreE;
        $data->email = $request->txtEmailE;
        $data->adreess = $request->txtDireccionE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('client_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Client::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        //$data->delete();
        return redirect()->route('client_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Client::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('client_inicio')->with('flash','Estado editado con exito');
    }

    public function taxes(Request $request){
        if($request->txtState == 2){
            $data = new TaxesApplyClient();
            $data->idTaxes = $request->txtIdTax;
            $data->idClient = $request->txtIdCli;
            $data->save();
        }else{
            $id = $request->txtIdT;
            $data = TaxesApplyClient::find($id);
            $data->delete();
        }
        return redirect()->route('client_inicio')->with('flash','Estado editado con exito');
    }
}
