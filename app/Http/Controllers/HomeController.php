<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Service;
use App\Models\StateService;
use App\Models\InvoiceManagement;
use App\Models\StateInvoice;
use App\Models\Insured;
use App\Models\Shopping;



class HomeController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index(){

        $services = Service::join('state_services', 'state_services.id', '=', 'services.idState')
                ->where('services.isVisible',1)
                ->groupBy('services.idState','state_services.name','state_services.color')
                ->select(
                    'state_services.name','state_services.color',
                    DB::raw('COUNT(services.idState) AS cont')
                )
                ->orderBy(DB::raw('COUNT(services.idState)'),'desc')
                ->get();

        $invoices = InvoiceManagement::join('state_invoices', 'state_invoices.id', '=', 'invoice_management.idState')
                ->where('invoice_management.isVisible',1)
                ->groupBy('invoice_management.idState','state_invoices.name','state_invoices.color')
                ->select(
                    'state_invoices.name','state_invoices.color',
                    DB::raw('COUNT(invoice_management.idState) AS cont')
                )
                ->orderBy(DB::raw('COUNT(invoice_management.idState)'),'desc')
                ->get();

        $insureds = Insured::where('insureds.isVisible',1)->select('id')->get();
        $shoppings = Shopping::where('shoppings.isVisible',1)->select('id')->get();

        return view('home',compact('services','invoices','insureds','shoppings'));
    }
}
