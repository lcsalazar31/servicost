<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Insured;
use App\Models\TypeService;
use App\Models\ClassService;
use App\Models\StateService;
use App\Models\Resource;
use App\Models\AdmService;
use App\Models\Service;
use App\Models\Taxe;
use App\Models\Insurance;
use App\Models\Definition;
use App\Models\Parameter;
use App\Models\ServiceAdditional;
use App\Models\Shopping;
use App\Models\InvoiceReference;
use App\Models\AdditionalService;
use App\Models\ResourceAdditional;
use App\Models\Parameter_Additional;
use App\Models\Parameter_Festive;

class ServiceController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $insured    =  Insured::join('cities','cities.id','insureds.idCity')
                        ->where('insureds.isVisible',1)->where('insureds.state',1)
                        ->select('insureds.*','cities.name as cities_name')
                        ->OrderBy('insureds.name','asc')->get();

        $insuredSer =  InvoiceReference::join('invoice_management','invoice_references.idInvoice','invoice_management.id')
                        ->join('state_invoices','state_invoices.id','invoice_management.idState')
                        ->where('invoice_references.idService','!=','null')
                        ->select('invoice_references.IdService','invoice_management.date','invoice_management.invoice','invoice_management.idState','state_invoices.color','state_invoices.name')
                        ->get();

        $state      =  StateService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $type       =  TypeService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $class      =  ClassService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $resource   =  Resource::where('isVisible',1)->where('state',1)->OrderBy('firstname','asc')->get();
        $service    =  AdmService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        //$additional =  Additional::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $insurances =  Insurance::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $definition =  Definition::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $parmTransp =  Parameter::where('id',1)->get();
        $serviceAdd =  ServiceAdditional::all();
        $resourcAdd =  ResourceAdditional::all();

        //Compras
        $shop_serv = Shopping::join('suppliers','suppliers.id','shoppings.idSupplier')
                        ->where('shoppings.idService','!=',null)
                        ->where('shoppings.isVisible',1)
                        ->where('shoppings.state',1)
                        ->select('shoppings.idService','shoppings.date','shoppings.invoice','shoppings.idSupplier','suppliers.name','shoppings.total','shoppings.type','shoppings.reference')
                        ->orderBy('shoppings.date')
                        ->get();

        $datas    =  Service::join('type_services','type_services.id','services.idType')
                        ->join('class_services','class_services.id','services.idClass')
                        ->join('state_services','state_services.id','services.idState')
                        ->join('insureds','insureds.id','services.idInsured')
                        ->join('resources','resources.id','services.idResource_tec')
                        ->join('adm_services','adm_services.id','services.idService')
                        //->leftjoin('shoppings','services.id','shoppings.idService')
                        ->where('services.isVisible',1)
                        ->select('services.id','services.authorization','type_services.name as type_name','class_services.name as class_name','state_services.name as state_name',
                                'services.date','services.time','insureds.name as insured_name','resources.firstname as resources_firstname','resources.lastname as resources_lastname',
                                'adm_services.name as service_name','services.visit',"services.*","state_services.color as state_color","state_services.text_color as state_text_color")
                        ->get();
        return view('service.service', compact('datas','insured','type','class','resource','service','state','insurances','definition','parmTransp','serviceAdd','resourcAdd','insuredSer','shop_serv'));
    }
    public function detail($Id){
        $insured    = Insured::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $state      = StateService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $type       = TypeService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $class      = ClassService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        $resource   = Resource::where('isVisible',1)->where('state',1)->OrderBy('firstname','asc')->get();
        $service    = AdmService::where('isVisible',1)->where('state',1)->OrderBy('name','asc')->get();
        
        $carbon = Carbon::now();

        // Datos del Servicio 
        $dataInsure = Service::join('adm_services','adm_services.id','services.idService')
                        ->where('services.id',$Id)
                        ->select('services.*','adm_services.idType')
                        ->get();
        $dataIn                 = $dataInsure->first();
        $dataIns_idInsured      = $dataIn->idInsured;
        $dataIns_idType         = $dataIn->idType;
        $dataIns_authorization  = $dataIn->authorization;
        $dateSer                = $dataIn->date;
        $timeSer                = $dataIn->time;

        //validamos si la fecha es festivo
        $param_fes = Parameter_Festive::all();
        $param_add = Parameter_Additional::all();
        $data_f = $param_fes->first();
        $fest = ''; 
        $dia = Carbon::parse($dateSer)->dayOfWeek;
        
        // Parametros
        //Valor por kilometro adicional
        $parametKm = Parameter::where('id',2) ->select('value')->get();
        $dataKm = $parametKm->first();
        $value_km = $dataKm->value;

        //impuesto kilometro adicional
        $parametImpKm = Parameter::where('id',5) ->select('value')->get();
        $dataImpKm = $parametImpKm->first();
        $value_imp_km = $dataImpKm->value;

        //iva kilometro adicional
        $parametIvaKm = Parameter::where('id',7) ->select('value')->get();
        $dataIvaKm = $parametIvaKm->first();
        $value_iva_km = $dataIvaKm->value;

        //impuesto horario adicional
        $parametImpHAd = Parameter::where('id',6) ->select('value')->get();
        $dataImpHAd = $parametImpHAd->first();
        $value_imp_ha = $dataImpHAd->value;

        //iva horario adicional
        $parametIvaHAd = Parameter::where('id',8) ->select('value')->get();
        $dataIvaHAd = $parametIvaHAd->first();
        $value_iva_ha = $dataIvaHAd->value;

        // datos de servicios
        $datas = Insured::join('cities','cities.id','insureds.idCity')
                        ->where('insureds.id',$dataIns_idInsured)
                        ->select('insureds.name as insured_name','insureds.phone as insured_phone','insureds.email as insured_email'
                            ,'insureds.address as insured_address','cities.name as insured_city')
                        ->get();

        // servicios adicionales
        $serv_adici = ServiceAdditional::join('adm_services','adm_services.id','service_additionals.idAdditional')
                        ->select('adm_services.name as name','service_additionals.*')
                        ->get();

        // recursos adicionales
        $recu_adici = ResourceAdditional::join('resources','resources.id','resource_additionals.idResource')
                        ->select('resources.firstname','resources.lastname','resource_additionals.*')
                        ->get();

        //Impuestos del Servicio
        $taxes_serv = Taxe::where('taxes.isVisible',1)->where('taxes.state',1)->where('taxes.typeTaxes',1)
                        ->where('taxes.autoRetencion',0) 
                        ->where('taxes.retencion',0)
                        ->select('taxes.name','taxes.percentage','taxes.idType')
                        ->orderBy('taxes.percentage','asc')
                        ->get();
        $taxes_tran = Taxe::where('taxes.isVisible',1)->where('taxes.state',1)->where('taxes.typeTaxes',5)
                        ->where('taxes.autoRetencion',0) 
                        ->where('taxes.retencion',0)
                        ->select('taxes.name','taxes.percentage','taxes.idType')
                        ->orderBy('taxes.percentage','asc')
                        ->get();

        //Compras
        $shop_serv = Shopping::join('suppliers','suppliers.id','shoppings.idSupplier')
                        ->where('shoppings.idService','!=',null)
                        ->where('shoppings.isVisible',1)
                        ->where('shoppings.state',1)
                        ->select('shoppings.idService','shoppings.date','shoppings.invoice','shoppings.idSupplier','suppliers.name','shoppings.total','shoppings.type','shoppings.reference')
                        ->orderBy('shoppings.date')
                        ->get();


        $datasServ  =  Service::join('type_services','type_services.id','services.idType')
                        ->join('class_services','class_services.id','services.idClass')
                        ->join('state_services','state_services.id','services.idState')
                        ->join('insureds','insureds.id','services.idInsured')
                        ->leftjoin('insurances','insurances.id','services.IdInsurance')
                        ->join('cities','cities.id','insureds.idCity')
                        ->leftjoin('resources','resources.id','services.idResource_tec') //recurso
                        ->join('resources as transporte','transporte.id','services.idResource_veh') //vehiculo
                        ->leftjoin('resources as manager','manager.id','services.IdManager') //gestor
                        ->leftjoin('resources as responsible','responsible.id','services.IdResponsible') //responsable
                        ->join('adm_services','adm_services.id','services.idService')
                        ->leftjoin('definitions','definitions.id','services.IdDefinition') //definicion
                        ->where('services.authorization',$dataIns_authorization)
                        ->select('services.id','services.authorization','type_services.name as type_name','class_services.name as class_name','state_services.name as state_name','state_services.color as state_color',
                                'state_services.text_color as state_text_color','services.date','services.time','resources.firstname as resources_firstname','resources.lastname as resources_lastname',
                                'adm_services.name as service_name','transporte.firstname as transporte_firstname','transporte.lastname as transporte_lastname',
                                'manager.firstname as manager_firstname','manager.lastname as manager_lastname',
                                'responsible.firstname as responsible_firstname','responsible.lastname as responsible_lastname',
                                'insureds.name as insured_name','insureds.phone as insured_phone','insureds.email as insured_email','insureds.address as insured_address','cities.name as insured_city',
                                'services.visit',"services.*","insurances.name as insurances_name","definitions.name as definitions_name")
                        ->orderBy('services.date','desc')
                        ->get();

        return view('service.service_view', compact('datas','dataIns_authorization','datasServ','param_fes','param_add','value_km','value_imp_km','value_iva_km','value_imp_ha','value_iva_ha','serv_adici',
                                                    'recu_adici','taxes_serv','taxes_tran','shop_serv','carbon'));
    }
    public function store(Request $request){   
        $data = new Service();
        $data->authorization = $request->txtAutorizacion;
        $data->idType = $request->txtTipo;
        $data->idClass = $request->txtClase;
        $data->idState = $request->txtEstado;
        $data->date = $request->txtFecha;
        $data->visit = $request->txtVisita;
        $data->idInsured = $request->txtAsegurado;
        $data->time = $request->txtHora;
        $data->idService = $request->txtServicio;
        $data->price = $request->txtValorServicio;
        $data->idResource_tec = $request->txtRecurso;
        $data->price_tec = $request->txtValorTecnico;
        $data->idResource_veh = $request->txtTransporte;
        $data->price_veh = $request->txtValorTransporte;
        $data->nDocument = $request->txtDocumento;
        $data->dateClose = $request->txtFechaCierre;
        $data->nAnexo = $request->txtAnexo;
        $data->comment = $request->txtObservacion;

        $data->IdInsurance = $request->txtAseguradora;
        $data->km = $request->txtKm;
        $data->IdManager = $request->txtGestor;
        $data->IdDefinition = $request->txtDefinicion;
        $data->IdDiagnosis = $request->txtDiagnostico;
        $data->IdResponsible = $request->txtResponsable;

        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('service_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Service::find($id);
        $data->authorization = $request->txtAutorizacionE;
        $data->idType = $request->txtTipoE;
        $data->idClass = $request->txtClaseE;
        $data->idState = $request->txtEstadoE;
        $data->date = $request->txtFechaE;
        $data->visit = $request->txtVisitaE;
        $data->idInsured = $request->txtAseguradoE;
        $data->time = $request->txtHoraE;
        $data->idService = $request->txtServicioE;
        $data->price = $request->txtValorServicioE;
        $data->idResource_tec = $request->txtRecursoE;
        $data->price_tec = $request->txtValorTecnicoE;
        $data->idResource_veh = $request->txtTransporteE;
        $data->price_veh = $request->txtValorTransporteE;
        $data->nDocument = $request->txtDocumentoE;
        $data->dateClose = $request->txtFechaCierreE;
        $data->nAnexo = $request->txtAnexoE;
        $data->comment = $request->txtObservacionE;

        $data->IdInsurance = $request->txtAseguradoraE;
        $data->km = $request->txtKmE;
        $data->IdManager = $request->txtGestorE;
        $data->IdDefinition = $request->txtDefinicionE;
        $data->IdDiagnosis = $request->txtDiagnosticoE;
        $data->IdResponsible = $request->txtResponsableE;
        $data->save();
        return redirect()->route('service_inicio')->with('flash','Dato editado con exito');
    }
    public function invoice(Request $request){
        $id = $request->txtIdI;
        $data = Service::find($id);
        $data->idInvoice = $request->txtFactura;
        $data->save();
        return redirect()->route('service_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Service::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('service_inicio')->with('flash','Dato eliminado con exito');
    }

    //guardar servicio adicional
    public function store_additional(Request $request){   
        $data = new ServiceAdditional();
        $data->idService = $request->txtIdAdc;
        $data->idAdditional = $request->txtServicioAdc;
        $data->price = $request->txtPriceAdc;
        $data->price_tec = $request->txtPriceTecAdc;

        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('service_inicio')->with('flash','Dato agregado con exito');
    }
    public function destroy_additional(Request $request){
        $id = $request->txtIdAdd;
        $data = ServiceAdditional::find($id);
        $data->delete();
        return redirect()->route('service_inicio')->with('flash','Dato eliminado con exito');
    }
    //guardar recurso adicional
    public function store_re_additional(Request $request){   
        $data = new ResourceAdditional();
        $data->idService = $request->txtIdRes;
        $data->idResource = $request->txtRecursoRes;

        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('service_inicio')->with('flash','Dato agregado con exito');
    }
    public function destroy_re_additional(Request $request){
        $id = $request->txtIdR;
        $data = ResourceAdditional::find($id);
        $data->delete();
        return redirect()->route('service_inicio')->with('flash','Dato eliminado con exito');
    }

    public function store_close_serv(Request $request){
        $id = $request->txtIdClos;
        $data = Service::find($id);
        //$data->nDocument = $request->txtNAnexoClos;
        $data->dateClose = $request->txtFechaCierreClos;
        $data->save();
        return redirect()->route('service_inicio')->with('flash','Dato editado con exito');
    }
    
}
