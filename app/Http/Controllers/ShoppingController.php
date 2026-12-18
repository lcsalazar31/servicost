<?php

namespace App\Http\Controllers;

use App\Models\Shopping;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ShoppingProduct;
use App\Models\ShoppingAttach;
use App\Models\Service;
use Illuminate\Http\Request;

class ShoppingController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    public function index(){
        $datas       =  Shopping::where('isVisible',1)->get();
        $datasDetail =  ShoppingProduct::where('isVisible',1)->get();
        $datasAttach =  ShoppingAttach::where('isVisible',1)->get();
        $services    =  Service::where('isVisible',1)
            ->OrderBy('authorization','asc')
            ->OrderBy('visit','asc')
            ->get();
        $suppliers   =  Supplier::where('state',1)->where('isVisible',1)->get();
        $products    =  Product::where('state',1)->where('isVisible',1)->OrderBy('name','asc')->get();
        return view('buy.shopping', compact('datas','suppliers','products','datasDetail','datasAttach','services'));
    }
    public function store(Request $request){   
        $data = new Shopping();
        $data->date = $request->txtFecha;
        $data->reference = $request->txtReferencia;
        $data->idService = $request->txtServicio;
        $data->type = $request->txtTipo;
        $data->invoice = $request->txtFactura;
        $data->idSupplier = $request->txtProveedor;
        $data->subtotal = $request->txtSubTotal;
        $data->iva = $request->txtIva;
        $data->total = $request->txtTotal;
        $data->comment = $request->txtObservacion;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('shopping_inicio')->with('flash','Dato agregado con exito');
    }
    public function file(Request $request){
        $name = $request->file('file_compra')->getClientOriginalName();   
        $path = $request->file('file_compra')->store('/','public');
        $data = new ShoppingAttach();
        $data->idShopping = $request->txtIdA;
        $data->name = $name;
        $data->url = $path;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('shopping_inicio')->with('flash','Dato agregado con exito');
    }
    public function store_detail(Request $request){   
        $data = new ShoppingProduct();
        $data->idShopping = $request->txtIdS;
        $data->idProduct = $request->txtProductoS;
        $data->count = $request->txtCantidadS;
        $data->total = $request->txtValorS;
        $data->save();
        $request->session()->put('flash', 'Dato agregado con exito');
        return redirect()->route('shopping_inicio')->with('flash','Dato agregado con exito');
    }
    public function update(Request $request){
        $id = $request->txtIdE;
        $data = Shopping::find($id);
        $data->date = $request->txtFechaE;
        $data->reference = $request->txtReferenciaE;
        $data->idService = $request->txtServicioE;
        $data->type = $request->txtTipoE;
        $data->invoice = $request->txtFacturaE;
        $data->idSupplier = $request->txtProveedorE;
        $data->subtotal = $request->txtSubTotalE;
        $data->iva = $request->txtIvaE;
        $data->total = $request->txtTotalE;
        $data->comment = $request->txtObservacionE;
        $data->save();
        return redirect()->route('shopping_inicio')->with('flash','Dato editado con exito');
    }
    public function destroy(Request $request){
        $id = $request->txtIdD;
        $data = Shopping::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('shopping_inicio')->with('flash','Dato eliminado con exito');
    }
    public function destroy_detail(Request $request){
        $id = $request->txtIdDD;
        $data = ShoppingProduct::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('shopping_inicio')->with('flash','Dato eliminado con exito');
    }
    public function destroy_attach(Request $request){
        $id = $request->txtIdDDA;
        $data = ShoppingAttach::find($id);
        $data->isVisible = 0;
        $data->user_id_visible = auth()->user()->id;
        $data->save();
        return redirect()->route('shopping_inicio')->with('flash','Dato eliminado con exito');
    }
    public function change(Request $request){
        $id = $request->txtIdC;
        $data = Shopping::find($id);
        $data->state = $request->txtState;
        $data->save();
        return redirect()->route('shopping_inicio')->with('flash','Estado editado con exito');
    }
}
