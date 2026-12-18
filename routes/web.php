<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group([ 'middleware' => 'auth'], function (){
    
    // Configuracion --> General
        Route::get('/Configuracion/General/Parametros/Inicio', 'App\Http\Controllers\ParameterController@index')->name('conf_parameter_inicio');
        Route::post('/Configuracion/General/Parametros/Update', 'App\Http\Controllers\ParameterController@update')->name('conf_parameter_update');
        Route::post('/Configuracion/General/Parametros_add/Update', 'App\Http\Controllers\ParameterController@update_add')->name('conf_parameter_add_update');
        Route::post('/Configuracion/General/Parametros_st/Store', 'App\Http\Controllers\ParameterController@store')->name('conf_parameter_store');
        Route::post('/Configuracion/General/Parametros/Delete', 'App\Http\Controllers\ParameterController@destroy')->name('conf_parameter_delete');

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
        Route::get('/Configuracion/Servicios/Definicion/Inicio', 'App\Http\Controllers\DefinitionController@index')->name('conf_definition_inicio');
        Route::post('/Configuracion/Servicios/Definicion/Store', 'App\Http\Controllers\DefinitionController@store')->name('conf_definition_store');
        Route::post('/Configuracion/Servicios/Definicion/Update', 'App\Http\Controllers\DefinitionController@update')->name('conf_definition_update');
        Route::post('/Configuracion/Servicios/Definicion/Delete', 'App\Http\Controllers\DefinitionController@destroy')->name('conf_definition_delete');
        Route::post('/Configuracion/Servicios/Definicion/Change', 'App\Http\Controllers\DefinitionController@change')->name('conf_definition_change');
        
        Route::get('/Configuracion/Servicios/Aseguradora/Inicio', 'App\Http\Controllers\InsuranceController@index')->name('conf_insurances_inicio');
        Route::post('/Configuracion/Servicios/Aseguradora/Store', 'App\Http\Controllers\InsuranceController@store')->name('conf_insurances_store');
        Route::post('/Configuracion/Servicios/Aseguradora/Update', 'App\Http\Controllers\InsuranceController@update')->name('conf_insurances_update');
        Route::post('/Configuracion/Servicios/Aseguradora/Delete', 'App\Http\Controllers\InsuranceController@destroy')->name('conf_insurances_delete');
        Route::post('/Configuracion/Servicios/Aseguradora/Change', 'App\Http\Controllers\InsuranceController@change')->name('conf_insurances_change');
        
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

        Route::get('/Configuracion/Facturacion/EstadosFactura/Inicio', 'App\Http\Controllers\StateInvoiceController@index')->name('conf_stateinvoice_inicio');
        Route::post('/Configuracion/Facturacion/EstadosFactura/Store', 'App\Http\Controllers\StateInvoiceController@store')->name('conf_stateinvoice_store');
        Route::post('/Configuracion/Facturacion/EstadosFactura/Update', 'App\Http\Controllers\StateInvoiceController@update')->name('conf_stateinvoice_update');
        Route::post('/Configuracion/Facturacion/EstadosFactura/Delete', 'App\Http\Controllers\StateInvoiceController@destroy')->name('conf_stateinvoice_delete');
        Route::post('/Configuracion/Facturacion/EstadosFactura/Change', 'App\Http\Controllers\StateInvoiceController@change')->name('conf_stateinvoice_change');

    // Configuracion --> Adicional
        Route::get('/Configuracion/Adicional/TipoAdicional/Inicio', 'App\Http\Controllers\TypeAdditionalController@index')->name('conf_typeadditional_inicio');
        Route::post('/Configuracion/Adicional/TipoAdicional/Store', 'App\Http\Controllers\TypeAdditionalController@store')->name('conf_typeadditional_store');
        Route::post('/Configuracion/Adicional/TipoAdicional/Update', 'App\Http\Controllers\TypeAdditionalController@update')->name('conf_typeadditional_update');
        Route::post('/Configuracion/Adicional/TipoAdicional/Delete', 'App\Http\Controllers\TypeAdditionalController@destroy')->name('conf_typeadditional_delete');
        Route::post('/Configuracion/Adicional/TipoAdicional/Change', 'App\Http\Controllers\TypeAdditionalController@change')->name('conf_typeadditional_change');

        Route::get('/Configuracion/Adicional/Adicional/Inicio', 'App\Http\Controllers\AdditionalController@index')->name('conf_additional_inicio');
        Route::post('/Configuracion/Adicional/Adicional/Store', 'App\Http\Controllers\AdditionalController@store')->name('conf_additional_store');
        Route::post('/Configuracion/Adicional/Adicional/Update', 'App\Http\Controllers\AdditionalController@update')->name('conf_additional_update');
        Route::post('/Configuracion/Adicional/Adicional/Delete', 'App\Http\Controllers\AdditionalController@destroy')->name('conf_additional_delete');
        Route::post('/Configuracion/Adicional/Adicional/Change', 'App\Http\Controllers\AdditionalController@change')->name('conf_additional_change');

    // Configuracion --> Compra
        Route::get('/Configuracion/Compra/TipoCompra/Inicio', 'App\Http\Controllers\TypeBuyController@index')->name('conf_typebuy_inicio');
        Route::post('/Configuracion/Compra/TipoCompra/Store', 'App\Http\Controllers\TypeBuyController@store')->name('conf_typebuy_store');
        Route::post('/Configuracion/Compra/TipoCompra/Update', 'App\Http\Controllers\TypeBuyController@update')->name('conf_typebuy_update');
        Route::post('/Configuracion/Compra/TipoCompra/Delete', 'App\Http\Controllers\TypeBuyController@destroy')->name('conf_typebuy_delete');
        Route::post('/Configuracion/Compra/TipoCompra/Change', 'App\Http\Controllers\TypeBuyController@change')->name('conf_typebuy_change');

        Route::get('/Configuracion/Compra/Producto/Inicio', 'App\Http\Controllers\ProductController@index')->name('conf_product_inicio');
        Route::post('/Configuracion/Compra/Producto/Store', 'App\Http\Controllers\ProductController@store')->name('conf_product_store');
        Route::post('/Configuracion/Compra/Producto/Update', 'App\Http\Controllers\ProductController@update')->name('conf_product_update');
        Route::post('/Configuracion/Compra/Producto/Delete', 'App\Http\Controllers\ProductController@destroy')->name('conf_product_delete');
        Route::post('/Configuracion/Compra/Producto/Change', 'App\Http\Controllers\ProductController@change')->name('conf_product_change');
        
    // Configuracion --> Seguridad
        Route::get('/Configuracion/Seguridad/Perfil/Inicio', 'App\Http\Controllers\ProfileController@index')->name('conf_profile_inicio');
        Route::post('/Configuracion/Seguridad/Perfil/Store', 'App\Http\Controllers\ProfileController@store')->name('conf_profile_store');
        Route::post('/Configuracion/Seguridad/Perfil/Update', 'App\Http\Controllers\ProfileController@update')->name('conf_profile_update');
        Route::post('/Configuracion/Seguridad/Perfil/Delete', 'App\Http\Controllers\ProfileController@destroy')->name('conf_profile_delete');
        Route::post('/Configuracion/Seguridad/Perfil/Change', 'App\Http\Controllers\ProfileController@change')->name('conf_profile_change');

    

    //Compras --> Gestion de Compras
        Route::get('/Compras/GestionCompras/Inicio', 'App\Http\Controllers\ShoppingController@index')->name('shopping_inicio');
        Route::post('/Compras/GestionCompras/Store', 'App\Http\Controllers\ShoppingController@store')->name('shopping_store');
        Route::post('/Compras/GestionCompras/File', 'App\Http\Controllers\ShoppingController@file')->name('shopping_file');
        Route::post('/Compras/GestionCompras/DFile', 'App\Http\Controllers\ShoppingController@destroy_attach')->name('shopping_delete_file');
        Route::post('/Compras/GestionCompras/Update', 'App\Http\Controllers\ShoppingController@update')->name('shopping_update');
        Route::post('/Compras/GestionCompras/Delete', 'App\Http\Controllers\ShoppingController@destroy')->name('shopping_delete');
        Route::post('/Compras/GestionCompras/Change', 'App\Http\Controllers\ShoppingController@change')->name('shopping_change');
        Route::post('/Compras/GestionCompras/StoreD', 'App\Http\Controllers\ShoppingController@store_detail')->name('shopping_store_detaild');
        Route::post('/Compras/GestionCompras/DeleteD', 'App\Http\Controllers\ShoppingController@destroy_detail')->name('shopping_delete_detaild');

    //Compras --> Proveedores    
        Route::get('/Compras/Proveedores/Inicio', 'App\Http\Controllers\SupplierController@index')->name('supplier_inicio');
        Route::post('/Compras/Proveedores/Store', 'App\Http\Controllers\SupplierController@store')->name('supplier_store');
        Route::post('/Compras/Proveedores/Update', 'App\Http\Controllers\SupplierController@update')->name('supplier_update');
        Route::post('/Compras/Proveedores/Delete', 'App\Http\Controllers\SupplierController@destroy')->name('supplier_delete');
        Route::post('/Compras/Proveedores/Change', 'App\Http\Controllers\SupplierController@change')->name('supplier_change');

    //Facturacion --> Clientes    
        Route::get('/Facturacion/Clientes/Inicio', 'App\Http\Controllers\ClientController@index')->name('client_inicio');
        Route::post('/Facturacion/Clientes/Store', 'App\Http\Controllers\ClientController@store')->name('client_store');
        Route::post('/Facturacion/Clientes/Update', 'App\Http\Controllers\ClientController@update')->name('client_update');
        Route::post('/Facturacion/Clientes/Delete', 'App\Http\Controllers\ClientController@destroy')->name('client_delete');
        Route::post('/Facturacion/Clientes/Change', 'App\Http\Controllers\ClientController@change')->name('client_change');
        Route::post('/Facturacion/Clientes/Taxes', 'App\Http\Controllers\ClientController@taxes')->name('client_taxes');

        Route::get('/Facturacion/Gestion/Inicio', 'App\Http\Controllers\InvoiceManagementController@index')->name('management_inicio');
        Route::post('/Facturacion/Gestion/Store', 'App\Http\Controllers\InvoiceManagementController@store')->name('management_store');
        Route::post('/Facturacion/Gestion/Update', 'App\Http\Controllers\InvoiceManagementController@update')->name('management_update');
        Route::post('/Facturacion/Gestion/Delete', 'App\Http\Controllers\InvoiceManagementController@destroy')->name('management_delete');

        Route::post('/Facturacion/Gestion/StoreReference', 'App\Http\Controllers\InvoiceManagementController@store_reference')->name('management_store_reference');
        Route::post('/Facturacion/Gestion/DeleteReference', 'App\Http\Controllers\InvoiceManagementController@destroy_reference')->name('management_delete_reference');

        Route::post('/Facturacion/Gestion/StoreInvoiceTaxes', 'App\Http\Controllers\InvoiceManagementController@store_taxes')->name('management_store_invoice');
        Route::post('/Facturacion/Gestion/DeleteInvoiceTaxes', 'App\Http\Controllers\InvoiceManagementController@destroy_taxes')->name('management_delete_taxes');

    //Servicios --> Asegurado
        Route::get('/Servicio/Asegurado/Inicio', 'App\Http\Controllers\InsuredController@index')->name('insured_inicio');
        Route::post('/Servicio/Asegurado/Store', 'App\Http\Controllers\InsuredController@store')->name('insured_store');
        Route::post('/Servicio/Asegurado/Update', 'App\Http\Controllers\InsuredController@update')->name('insured_update');
        Route::post('/Servicio/Asegurado/Delete', 'App\Http\Controllers\InsuredController@destroy')->name('insured_delete');
        Route::post('/Servicio/Asegurado/Change', 'App\Http\Controllers\InsuredController@change')->name('insured_change');
    
    //Servicios --> Servicio
        Route::get('/Servicio/Inicio', 'App\Http\Controllers\ServiceController@index')->name('service_inicio');
        Route::get('/Servicio/Detalle/{Id}', 'App\Http\Controllers\ServiceController@detail')->name('service_detalle');
        Route::post('/Servicio/Store', 'App\Http\Controllers\ServiceController@store')->name('service_store');
        Route::post('/Servicio/Update', 'App\Http\Controllers\ServiceController@update')->name('service_update');
        Route::post('/Servicio/Invoice', 'App\Http\Controllers\ServiceController@invoice')->name('service_invoice');
        Route::post('/Servicio/Delete', 'App\Http\Controllers\ServiceController@destroy')->name('service_delete');

        Route::post('/Servicio/StoreAdditional', 'App\Http\Controllers\ServiceController@store_additional')->name('service_store_additional');
        Route::post('/Servicio/DeleteAdditional', 'App\Http\Controllers\ServiceController@destroy_additional')->name('service_delete_additional');

        Route::post('/Servicio/StoreRestoAdditional', 'App\Http\Controllers\ServiceController@store_re_additional')->name('service_store_resto_addit');
        Route::post('/Servicio/DeleteRestoAdditional', 'App\Http\Controllers\ServiceController@destroy_re_additional')->name('service_delete_resto_additional');

        Route::post('/Servicio/StoreClose', 'App\Http\Controllers\ServiceController@store_close_serv')->name('service_store_close');
});