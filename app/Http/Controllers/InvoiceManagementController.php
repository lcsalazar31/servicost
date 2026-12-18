<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;
use App\Models\InvoiceManagement;
use App\Models\TypeInvoice;
use App\Models\StateInvoice;
use App\Models\Client;
use App\Models\Service;
use App\Models\InvoiceReference;
use App\Models\Taxe;
use App\Models\TaxesApplyClient;
use App\Models\InvoiceTaxes;

class InvoiceManagementController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas =  InvoiceManagement::join('type_invoices','type_invoices.id','invoice_management.idTypeInvoice')
                        ->join('state_invoices','state_invoices.id','invoice_management.idState')
                        ->join('clients','clients.id','invoice_management.idClient')
                        ->where('invoice_management.isVisible',1)
                        ->select('invoice_management.*','type_invoices.name as type_name','state_invoices.name as state_name','state_invoices.color as state_color','clients.name as clients_name')
                        ->get();
        $typeInv =  TypeInvoice::where('state',1)->where('isVisible',1)->orderBy('name','asc')->get();
        $stateInv =  StateInvoice::where('state',1)->where('isVisible',1)->orderBy('name','asc')->get();
        $service =  Service::where('isVisible',1)->orderBy('authorization','asc')->orderBy('visit','asc')->get();
        $client =  Client::where('isVisible',1)->orderBy('name','asc')->get();
        $reference =  InvoiceReference::all();

        //$taxesServ =  Taxe::where('typeTaxes',2)->where('state',1)->where('isVisible',1)->get();

        $taxesExc = InvoiceTaxes::join('taxes','taxes.id','=','invoice_taxes.idTaxes')
                ->join('invoice_management','invoice_management.id','=','invoice_taxes.idInvoice')
                ->where('taxes.autoRetencion',0)
                ->where('taxes.retencion',0)
                ->select('invoice_taxes.id','invoice_taxes.idTaxes','invoice_taxes.idInvoice','taxes.percentage','taxes.name','invoice_management.subtotal')
                ->get();

        $taxesRete = InvoiceTaxes::join('taxes','taxes.id','=','invoice_taxes.idTaxes')
                ->join('invoice_management','invoice_management.id','=','invoice_taxes.idInvoice')
                ->where('taxes.autoRetencion','!=',0)
                ->orWhere('taxes.retencion','!=',0)
                ->select('invoice_taxes.id','invoice_taxes.idTaxes','invoice_taxes.idInvoice','taxes.percentage','taxes.name','invoice_management.subtotal','taxes.autoRetencion','taxes.retencion')
                ->get();
        $taxes =  Taxe::where('isVisible',1)->where('state',1)->where('typeTaxes',2)->orderBy('name','asc')->get();
        
        return view('invoici.management', compact('datas','typeInv','stateInv','client','service','reference','taxes','taxesExc','taxesRete'));
    }
    public function store(Request $request){   
        $data = new InvoiceManagement();
        $data->date = $request->txtFecha;
        $data->idTypeInvoice = $request->txtTipo;
        $data->invoice = $request->txtNumero;
        $data->idState = $request->txtEstado;
        $data->idClient = $request->txtCliente;
        $data->subtotal = $request->txtSubtotal;
        $data->datePay = $request->txtFechaPago;
        $data->comment = $request->txtObservacion;
        $data->save();
    
        //Se recorre los impuestos para agregarlos al detalle de la factura, ademas de excluyen los que no aplican 
        $taxesExc = TaxesApplyClient::where('idClient',$request->txtCliente)->select("idTaxes")->get();
        $exc = array();
        foreach ($taxesExc as $t) {
            array_push($exc, $t->idTaxes);
            $exc = array_unique($exc);
        }
        $taxes =  Taxe::whereNotIn('id', $exc)->where('isVisible',1)->where('state',1)->where('typeTaxes',2)->select("id")->get();
        foreach ($taxes as $t) {
            $data_tax = new InvoiceTaxes();
            $data_tax->idInvoice = $data->id;
            $data_tax->idTaxes   = $t->id;
            $data_tax->save();
        }
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('management_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = InvoiceManagement::find($id);
        $data->date = $request->txtFechaE;
        $data->idTypeInvoice = $request->txtTipoE;
        $data->invoice = $request->txtNumeroE;
        $data->idState = $request->txtEstadoE;
        $data->idClient = $request->txtClienteE;
        $data->subtotal = $request->txtSubtotalE;
        $data->datePay = $request->txtFechaPagoE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('management_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = InvoiceManagement::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('management_inicio')->with('flash','Dato eliminado con exito');
    }
    
    public function store_reference(Request $request){
        $data = new InvoiceReference();
        $data->idInvoice = $request->txtIdRefe;
        $data->idType = $request->txtSelTipoRefe;
        $data->idService = $request->txtServicioRefe;
        $data->other = $request->txtOtrosRefe;
        if($request->txtSelTipoRefe == 1){
            if(!is_null($request->txtServicioRefe)){
                $data->save();
            }
        }else{
            if(!is_null($request->txtOtrosRefe)){
                $data->save();
            }
        }
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('management_inicio')->with('flash','Dato agregado con exito');
    }
    public function destroy_reference(Request $request){
        $id = $request->txtIdD;
        $data = InvoiceReference::find($id);
        $data->delete();
        return redirect()->route('management_inicio')->with('flash','Dato eliminado con exito');
    }

    public function store_taxes(Request $request){
        $data = new InvoiceTaxes();
        $data->idInvoice = $request->txtIdCost;
        $data->idTaxes   = $request->txtIdImpuesto;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('management_inicio')->with('flash','Dato agregado con exito');
    }
    public function destroy_taxes(Request $request){
        $id = $request->txtIdDelete_Taxes;
        $data = InvoiceTaxes::find($id);
        $data->delete();
        return redirect()->route('management_inicio')->with('flash','Dato eliminado con exito');
    }
    //Session::put('nombre_usuario', 'Juan');

}
