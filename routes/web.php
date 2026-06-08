<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group([ 'middleware' => 'auth'], function (){
    
    // Configuracion --> General
    Route::get('/Configuracion/General/Impuestos/Inicio', 'App\Http\Controllers\TaxeController@index')->name('conf_taxe_inicio');
    Route::post('/Configuracion/General/Impuestos/Store', 'App\Http\Controllers\TaxeController@store')->name('conf_taxe_store');
    Route::post('/Configuracion/General/Impuestos/Update', 'App\Http\Controllers\TaxeController@update')->name('conf_taxe_update');
    Route::post('/Configuracion/General/Impuestos/Delete', 'App\Http\Controllers\TaxeController@destroy')->name('conf_taxe_delete');
    Route::post('/Configuracion/General/Impuestos/Change', 'App\Http\Controllers\TaxeController@change')->name('conf_taxe_change');

    Route::get('/Configuracion/General/Ciudad/Inicio', 'App\Http\Controllers\CityController@index')->name('conf_city_inicio');
    Route::post('/Configuracion/General/Ciudad/Store', 'App\Http\Controllers\CityController@store')->name('conf_city_store');
    Route::post('/Configuracion/General/Ciudad/Update', 'App\Http\Controllers\CityController@update')->name('conf_city_update');
    Route::post('/Configuracion/General/Ciudad/Delete', 'App\Http\Controllers\CityController@destroy')->name('conf_city_delete');
    Route::post('/Configuracion/General/Ciudad/Change', 'App\Http\Controllers\CityController@change')->name('conf_city_change');

    // Configuracion --> Servicios
    Route::get('/Configuracion/Servicios/TipoServicio/Inicio', 'App\Http\Controllers\TypeServiceController@index')->name('conf_typeservice_inicio');
    Route::post('/Configuracion/Servicios/TipoServicio/Store', 'App\Http\Controllers\TypeServiceController@store')->name('conf_typeservice_store');
    Route::post('/Configuracion/Servicios/TipoServicio/Update', 'App\Http\Controllers\TypeServiceController@update')->name('conf_typeservice_update');
    Route::post('/Configuracion/Servicios/TipoServicio/Delete', 'App\Http\Controllers\TypeServiceController@destroy')->name('conf_typeservice_delete');
    Route::post('/Configuracion/Servicios/TipoServicio/Change', 'App\Http\Controllers\TypeServiceController@change')->name('conf_typeservice_change');

    Route::get('/Configuracion/Servicios/AdmServicios/Inicio', 'App\Http\Controllers\AdmServiceController@index')->name('conf_admService_inicio');
    Route::post('/Configuracion/Servicios/AdmServicios/Store', 'App\Http\Controllers\AdmServiceController@store')->name('conf_admService_store');
    Route::post('/Configuracion/Servicios/AdmServicios/Update', 'App\Http\Controllers\AdmServiceController@update')->name('conf_admService_update');
    Route::post('/Configuracion/Servicios/AdmServicios/Delete', 'App\Http\Controllers\AdmServiceController@destroy')->name('conf_admService_delete');
    Route::post('/Configuracion/Servicios/AdmServicios/Change', 'App\Http\Controllers\AdmServiceController@change')->name('conf_admService_change');

    Route::get('/Configuracion/Servicios/EstadosServicios/Inicio', 'App\Http\Controllers\StateServiceController@index')->name('conf_stateservice_inicio');
    Route::post('/Configuracion/Servicios/EstadosServicios/Store', 'App\Http\Controllers\StateServiceController@store')->name('conf_stateservice_store');
    Route::post('/Configuracion/Servicios/EstadosServicios/Update', 'App\Http\Controllers\StateServiceController@update')->name('conf_stateservice_update');
    Route::post('/Configuracion/Servicios/EstadosServicios/Delete', 'App\Http\Controllers\StateServiceController@destroy')->name('conf_stateservice_delete');
    Route::post('/Configuracion/Servicios/EstadosServicios/Change', 'App\Http\Controllers\StateServiceController@change')->name('conf_stateservice_change');

    Route::get('/Configuracion/Servicios/ClaseServicios/Inicio', 'App\Http\Controllers\ClassServiceController@index')->name('conf_classservice_inicio');
    Route::post('/Configuracion/Servicios/ClaseServicios/Store', 'App\Http\Controllers\ClassServiceController@store')->name('conf_classservice_store');
    Route::post('/Configuracion/Servicios/ClaseServicios/Update', 'App\Http\Controllers\ClassServiceController@update')->name('conf_classservice_update');
    Route::post('/Configuracion/Servicios/ClaseServicios/Delete', 'App\Http\Controllers\ClassServiceController@destroy')->name('conf_classservice_delete');
    Route::post('/Configuracion/Servicios/ClaseServicios/Change', 'App\Http\Controllers\ClassServiceController@change')->name('conf_classservice_change');

    Route::get('/Configuracion/Servicios/Recursos/Inicio', 'App\Http\Controllers\ResourceController@index')->name('conf_resource_inicio');
    Route::post('/Configuracion/Servicios/Recursos/Store', 'App\Http\Controllers\ResourceController@store')->name('conf_resource_store');
    Route::post('/Configuracion/Servicios/Recursos/Update', 'App\Http\Controllers\ResourceController@update')->name('conf_resource_update');
    Route::post('/Configuracion/Servicios/Recursos/Delete', 'App\Http\Controllers\ResourceController@destroy')->name('conf_resource_delete');
    Route::post('/Configuracion/Servicios/Recursos/Change', 'App\Http\Controllers\ResourceController@change')->name('conf_resource_change');

    // Configuracion --> Facturacion
    Route::get('/Configuracion/Facturacion/TipoFactura/Inicio', 'App\Http\Controllers\TypeInvoiceController@index')->name('conf_typeinvoice_inicio');
    Route::post('/Configuracion/Facturacion/TipoFactura/Store', 'App\Http\Controllers\TypeInvoiceController@store')->name('conf_typeinvoice_store');
    Route::post('/Configuracion/Facturacion/TipoFactura/Update', 'App\Http\Controllers\TypeInvoiceController@update')->name('conf_typeinvoice_update');
    Route::post('/Configuracion/Facturacion/TipoFactura/Delete', 'App\Http\Controllers\TypeInvoiceController@destroy')->name('conf_typeinvoice_delete');
    Route::post('/Configuracion/Facturacion/TipoFactura/Change', 'App\Http\Controllers\TypeInvoiceController@change')->name('conf_typeinvoice_change');

    Route::get('/Configuracion/Adicional/TipoAdicional/Inicio', 'App\Http\Controllers\TypeAdditionalController@index')->name('conf_typeadditional_inicio');
    Route::post('/Configuracion/Adicional/TipoAdicional/Store', 'App\Http\Controllers\TypeAdditionalController@store')->name('conf_typeadditional_store');
    Route::post('/Configuracion/Adicional/TipoAdicional/Update', 'App\Http\Controllers\TypeAdditionalController@update')->name('conf_typeadditional_update');
    Route::post('/Configuracion/Adicional/TipoAdicional/Delete', 'App\Http\Controllers\TypeAdditionalController@destroy')->name('conf_typeadditional_delete');
    Route::post('/Configuracion/Adicional/TipoAdicional/Change', 'App\Http\Controllers\TypeAdditionalController@change')->name('conf_typeadditional_change');

    Route::get('/Configuracion/Compra/TipoCompra/Inicio', 'App\Http\Controllers\TypeBuyController@index')->name('conf_typebuy_inicio');
    Route::post('/Configuracion/Compra/TipoCompra/Store', 'App\Http\Controllers\TypeBuyController@store')->name('conf_typebuy_store');
    Route::post('/Configuracion/Compra/TipoCompra/Update', 'App\Http\Controllers\TypeBuyController@update')->name('conf_typebuy_update');
    Route::post('/Configuracion/Compra/TipoCompra/Delete', 'App\Http\Controllers\TypeBuyController@destroy')->name('conf_typebuy_delete');
    Route::post('/Configuracion/Compra/TipoCompra/Change', 'App\Http\Controllers\TypeBuyController@change')->name('conf_typebuy_change');

});