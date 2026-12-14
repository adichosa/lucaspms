<?php
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login/hash', 'Login::test');
$routes->get('/logout', 'Login::logout');


$routes->get('/plans', 'Registration::plans');
$routes->post('/demo-request', 'Registration::demoRequest');
$routes->get('/register', 'Registration::form');
$routes->get('/register/(:segment)', 'Registration::form/$1');
$routes->post('/register', 'Registration::store');
$routes->get('/billing', 'Billing::index', ['filter' => 'auth']);
$routes->get('/billing/checkout/(:segment)', 'SubscriptionPayments::checkout/$1', ['filter' => 'auth']);
$routes->post('/billing/checkout/gcash/(:segment)', 'SubscriptionPayments::startGcash/$1', ['filter' => 'auth']);
$routes->post('/billing/paypal/attempt/(:segment)', 'SubscriptionPayments::createPayPalAttempt/$1', ['filter' => 'auth']);
$routes->post('/billing/paypal/confirm', 'SubscriptionPayments::confirmPayPal', ['filter' => 'auth']);
$routes->post('/billing/paypal/cancel', 'SubscriptionPayments::cancelPayPal', ['filter' => 'auth']);
$routes->post('/webhooks/paymongo', 'SubscriptionWebhooks::paymongo');
$routes->post('/webhooks/paypal', 'SubscriptionWebhooks::paypal');


$routes->get('/login/arrtojson', 'Login::arr_to_json');
$routes->get('/admin/login-logs', 'LoginLogs::index', ['filter' => 'auditadmin']);
$routes->get('/help', 'Help::index');
$routes->get('/help/manual.pdf', 'Help::pdf');
$routes->get('/tenant-branding/logo', 'TenantBranding::logo', ['filter' => 'auth']);
$routes->get('/tenant-branding/letterhead', 'TenantBranding::letterhead', ['filter' => 'auth']);

$routes->group('suppliers', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Suppliers::index');
    $routes->get('create', 'Suppliers::create');
    $routes->post('store', 'Suppliers::store');
    $routes->get('edit/(:num)', 'Suppliers::edit/$1');
    $routes->post('update/(:num)', 'Suppliers::update/$1');
    $routes->get('delete/(:num)', 'Suppliers::delete/$1');

    $routes->get('populate', 'Suppliers::populate');
    $routes->post('search', 'Suppliers::search');
    $routes->get('get-suppliers', 'Suppliers::getSuppliers');
    $routes->get('fetch', 'Suppliers::getSuppliers2');
    $routes->get('fetch-supplier-info', 'Suppliers::getSuppliers3');
});

$routes->group('clients', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Clients::index');
    $routes->get('create', 'Clients::create');

    $routes->get('create-modal', 'Clients::create_modal');
    $routes->post('store-modal', 'Clients::store_modal');
    $routes->get('get-clients', 'Clients::getClients');

    $routes->post('store', 'Clients::store');
    $routes->get('edit/(:num)', 'Clients::edit/$1');
    $routes->post('update/(:num)', 'Clients::update/$1');
    $routes->get('delete/(:num)', 'Clients::delete/$1');    
    $routes->get('populate', 'Clients::populate');
    $routes->post('search', 'Clients::search');
});

$routes->group('contractors', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Contractors::index');
    $routes->get('create', 'Contractors::create');

    $routes->get('create-modal', 'Contractors::create_modal');
    $routes->post('store-modal', 'Contractors::store_modal');
    $routes->get('get-contractors', 'Contractors::getContractors');

    $routes->post('store', 'Contractors::store');
    $routes->get('edit/(:num)', 'Contractors::edit/$1');
    $routes->post('update/(:num)', 'Contractors::update/$1');
    $routes->get('delete/(:num)', 'Contractors::delete/$1');

    $routes->get('populate', 'Contractors::populate');
    $routes->post('search', 'Contractors::search');
});

$routes->group('units', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Units::index');
    $routes->get('create', 'Units::create');
    $routes->post('store', 'Units::store');

    $routes->get('edit/(:num)', 'Units::edit/$1');
    $routes->get('edit/(:any)/(:num)', 'Units::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Units::edit/$1/$2/$3');

    $routes->post('update/(:num)', 'Units::update/$1');
    $routes->get('delete/(:num)', 'Units::delete/$1');
    
    $routes->post('search', 'Units::search');
    $routes->get('fetch', 'Units::fetchUnits');
});

$routes->group('brands', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Brands::index');
    $routes->get('create', 'Brands::create');
    $routes->post('store', 'Brands::store');
    $routes->get('edit/(:num)', 'Brands::edit/$1');
    $routes->post('update/(:num)', 'Brands::update/$1');
    $routes->get('delete/(:num)', 'Brands::delete/$1');
    
    $routes->post('search', 'Brands::search');
});

$routes->group('gas-stations', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'GasStations::index');
    $routes->get('create', 'GasStations::create');
    $routes->post('store', 'GasStations::store');
    $routes->get('edit/(:num)', 'GasStations::edit/$1');
    $routes->post('update/(:num)', 'GasStations::update/$1');
    $routes->get('delete/(:num)', 'GasStations::delete/$1');
    
    $routes->post('search', 'GasStations::search');
    $routes->get('get-gasstations', 'GasStations::getGasStations');
});

$routes->group('categories', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Categories::index');
    $routes->get('create', 'Categories::create');
    $routes->post('store', 'Categories::store');
    $routes->get('edit/(:num)', 'Categories::edit/$1');
    $routes->post('update/(:num)', 'Categories::update/$1');
    $routes->get('delete/(:num)', 'Categories::delete/$1');
    
    $routes->post('search', 'Categories::search');
    $routes->get('fetch', 'Categories::fetchCategories');
});

$routes->group('items', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Items::index');

    $routes->get('/(:any)/(:any)', 'Items::index/$1/$2');
    $routes->get('create', 'Items::create');
    $routes->get('create/(:any)', 'Items::create/$1');
    $routes->get('create/(:any)/(:any)', 'Items::create/$1/$2');

    $routes->post('store', 'Items::store');
    $routes->get('inventory/(:num)/(:num)', 'Items::inventory/$1/$2');
    $routes->post('inventory_store', 'Items::inventory_store');
    
    $routes->get('edit/(:num)', 'Items::edit/$1/1');
    $routes->get('edit/(:any)/(:num)', 'Items::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Items::edit/$1/$2/$3');

    $routes->get('move/(:any)/(:num)', 'Items::move/$1/$2');
    $routes->get('move/(:any)/(:num)/(:any)', 'Items::move/$1/$2/$3');


    $routes->post('update/(:num)', 'Items::update/$1');

    $routes->get('delete/(:num)', 'Items::delete/$1');
    $routes->get('delete/(:num)/(:any)', 'Items::delete/$1/$2');
    $routes->get('delete/(:num)/(:any)/(:any)', 'Items::delete/$1/$2/$3');
    
    $routes->post('search', 'Items::search');
    $routes->get('fetch', 'Items::fetchItems');
    $routes->get('fetch2', 'Items::fetchItems5');
    $routes->get('fetch3', 'Items::fetchItems6');

    $routes->get('get-items', 'Items::fetchItems2');
    $routes->get('get-item-info', 'Items::fetchItems3');
    $routes->get('get-item-info2', 'Items::fetchItems4');
});

$routes->group('boq', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Boq::index');
    $routes->get('create', 'Boq::create');
    $routes->post('store', 'Boq::store');
    $routes->get('inventory/(:num)/(:num)', 'Boq::inventory/$1/$2');
     $routes->post('inventory_store', 'Boq::inventory_store');
    $routes->get('edit/(:num)', 'Boq::edit/$1');
    $routes->post('update/(:num)', 'Boq::update/$1');
    $routes->get('delete/(:num)', 'Boq::delete/$1');
    
    $routes->post('search', 'Boq::search');
    $routes->get('fetch', 'Boq::fetchItems');
    $routes->get('fetch2', 'Boq::fetchItems5');

    $routes->get('get-items', 'Boq::fetchItems2');
    $routes->get('get-item-info', 'Boq::fetchItems3');
    $routes->get('get-item-info2', 'Boq::fetchItems4');

    $routes->get('test', 'Boq::test');
});

$routes->group('models', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Models::index');
    $routes->get('create', 'Models::create');
    $routes->post('store', 'Models::store');
    $routes->get('edit/(:num)', 'Models::edit/$1');
    $routes->post('update/(:num)', 'Models::update/$1');
    $routes->get('delete/(:num)', 'Models::delete/$1');
    
    $routes->post('search', 'Models::search');
});

$routes->group('projects', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Projects::index');
    $routes->get('create', 'Projects::create');
    $routes->get('fetch/', 'Projects::fetch');
    $routes->post('store', 'Projects::store');
    $routes->get('inventory/(:num)/(:num)', 'Projects::inventory/$1/$2');
     $routes->post('inventory_store', 'Projects::inventory_store');
    $routes->get('edit/(:num)', 'Projects::edit/$1');
    $routes->post('update/(:num)', 'Projects::update/$1');
    $routes->get('closeout/(:num)', 'Projects::closeout/$1');
    $routes->post('closeout/(:num)/finish', 'Projects::finish/$1');
    $routes->get('delete/(:num)', 'Projects::delete/$1');
    
    
    $routes->post('search', 'Projects::search');
    $routes->post('search2', 'Projects::search2');
    // $routes->get('edit-grid', 'Projects::editgrid');
    $routes->get('items', 'Projects::fetchItems');
    $routes->post('delete-selected', 'Projects::delete_selected');
    $routes->get('get-projects', 'Projects::getProjects');
    $routes->get('get-project-detail-by-id', 'Projects::getProjectDetailByID');
});

$routes->group('equipments', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Equipments::index');
    $routes->get('create', 'Equipments::create');
    $routes->post('store', 'Equipments::store');
    $routes->get('edit/(:num)', 'Equipments::edit/$1');
    $routes->post('update/(:num)', 'Equipments::update/$1');
    $routes->get('delete/(:num)', 'Equipments::delete/$1');

    $routes->get('populate', 'Equipments::populate');
    $routes->post('search', 'Equipments::search');
    $routes->get('get-equipments', 'Equipments::getEquipments');
    $routes->get('history/(:num)', 'Equipments::history/$1');
    $routes->post('history/(:num)', 'Equipments::history/$1');
    $routes->get('fuel/(:num)', 'Equipments::fuel/$1');
});

$routes->group('equipment-operators', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'EquipmentOperators::index');
    $routes->get('create', 'EquipmentOperators::create');
    $routes->post('store', 'EquipmentOperators::store');
    $routes->get('edit/(:num)', 'EquipmentOperators::edit/$1');
    $routes->post('update/(:num)', 'EquipmentOperators::update/$1');
    $routes->get('delete/(:num)', 'EquipmentOperators::delete/$1');

    $routes->get('populate', 'EquipmentOperators::populate');
    $routes->post('search', 'EquipmentOperators::search');
    $routes->get('get-equipmentoperators', 'EquipmentOperators::getEquipmentOperators');
});

$routes->group('users', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->post('delete/(:num)', 'Users::delete/$1');
    $routes->post('search', 'Users::search');

    $routes->get('grant-form-edit', 'Users::grant_form_edit');
    $routes->post('update-editable', 'Users::update_editable');

    $routes->get('get-users', 'Users::getUsers');
    $routes->get('get-workers', 'Users::getWorkers');    
});

$routes->group('rs', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Rs::index');
    $routes->get('create', 'Rs::create');
    $routes->get('fetch/', 'Rs::fetch');
    $routes->get('fetch-project/', 'Rs::fetchProject');
    $routes->post('store', 'Rs::store');

    $routes->get('view/(:any)/(:num)', 'Rs::view/$1/$2'); 
    $routes->get('view/(:any)/(:num)/(:any)', 'Rs::view/$1/$2/$3');
    $routes->get('view/(:any)/(:num)/(:any)/(:any)', 'Rs::view/$1/$2/$3/$4'); 

    $routes->get('edit/(:any)/(:num)', 'Rs::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Rs::edit/$1/$2/$3');
    $routes->get('edit/(:any)/(:num)/(:any)/(:any)', 'Rs::edit/$1/$2/$3/$4'); 

    $routes->post('update/(:num)', 'Rs::update/$1');

    $routes->get('delete/(:num)', 'Rs::delete/$1');
    $routes->get('delete/(:num)/(:any)', 'Rs::delete/$1/$2');
    $routes->get('delete/(:num)/(:any)/(:any)', 'Rs::delete/$1/$2/$3');
    $routes->get('delete/(:num)/(:any)/(:any)/(:any)', 'Rs::delete/$1/$2/$3/$4');

    $routes->post('search', 'Rs::search');
    $routes->get('items', 'Rs::fetchItems');    
    $routes->post('delete-selected', 'Rs::delete_selected');
    $routes->get('get-rs', 'Rs::getRS');
});

$routes->group('po', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Po::index');
    $routes->get('create', 'Po::create');
    $routes->get('fetch/', 'Po::fetch');
    $routes->get('fetch2/', 'Po::fetch2');

    $routes->post('store', 'Po::store');

    $routes->get('view/(:any)/(:num)', 'Po::view/$1/$2/');
    $routes->get('view/(:any)/(:num)/(:any)', 'Po::view/$1/$2/$3');

    $routes->get('edit/(:any)/(:num)', 'Po::edit/$1/$2/');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Po::edit/$1/$2/$3');

    $routes->post('update/(:any)', 'Po::update/$1');

    $routes->get('delete/(:any)', 'Po::delete/$1');
    $routes->get('delete/(:any)/(:any)', 'Po::delete/$1/$2');
    $routes->get('delete/(:any)/(:any)/(:any)', 'Po::delete/$1/$2/$3');

    $routes->get('test', 'Po::test');
    
    $routes->post('search', 'Po::search');   
    $routes->get('items', 'Po::fetchItems');    
    $routes->post('delete-selected', 'Po::delete_selected');

    $routes->get('get-po', 'Po::getPO');
    $routes->get('get-po2', 'Po::getPO2');

    $routes->get('fetch-project', 'Po::fetchProject');
    $routes->get('fetch-project2', 'Po::fetchProject2');
});

$routes->group('rir', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Rir::index');
    $routes->get('create', 'Rir::create');
    $routes->get('fetch/', 'Rir::fetch');
    $routes->post('store', 'Rir::store');

    $routes->get('view/(:any)/(:num)', 'Rir::view/$1/$2');
    $routes->get('view/(:any)/(:num)/(:any)', 'Rir::view/$1/$2/$3');
    $routes->get('view/(:any)/(:num)/(:any)/(:any)', 'Rir::view/$1/$2/$3/$4'); 

    $routes->get('edit/(:any)/(:num)', 'Rir::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Rir::edit/$1/$2/$3');
    $routes->get('edit/(:any)/(:num)/(:any)/(:any)', 'Rir::edit/$1/$2/$3/$4'); 

    $routes->post('update/(:any)', 'Rir::update/$1');

    $routes->get('delete/(:any)', 'Rir::delete/$1'); 
    $routes->get('delete/(:any)/(:any)', 'Rir::delete/$1/$2');
    $routes->get('delete/(:any)/(:any)/(:any)', 'Rir::delete/$1/$2/$3');
    $routes->get('delete/(:any)/(:any)/(:any)/(:any)', 'Rir::delete/$1/$2/$3/$4');

    $routes->post('search', 'Rir::search');   
    $routes->get('items', 'Rir::fetchItems');    
    $routes->post('delete-selected', 'Rir::delete_selected');
});


$routes->group('stock-cards', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Stockcards::index');
    $routes->get('create', 'Stockcards::create');
    $routes->get('fetch/', 'Stockcards::fetch');
    $routes->get('fetch-project/', 'Stockcards::fetchProject');
    $routes->post('store', 'Stockcards::store');
    $routes->get('edit/(:num)', 'Stockcards::edit/$1');
    $routes->post('update/(:num)', 'Stockcards::update/$1');
    $routes->get('delete/(:num)', 'Stockcards::delete/$1');
    
    $routes->post('search', 'Stockcards::search');
    $routes->get('items', 'Stockcards::fetchItems');    
    $routes->post('delete-selected', 'Stockcards::delete_selected');
    $routes->get('get-stockcards', 'Stockcards::getStockcards');

    $routes->post('generate', 'Stockcards::generate');
    $routes->get('sanitize', 'Stockcards::sanitize');
});

$routes->group('manual', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Manual::index');
    $routes->get('create', 'Manual::create');
    $routes->get('fetch/', 'Manual::fetch');
    $routes->get('fetch-project/', 'Manual::fetchProject');
    $routes->post('store', 'Manual::store');
    $routes->get('edit/(:num)', 'Manual::edit/$1');
    $routes->post('update/(:num)', 'Manual::update/$1');
    $routes->get('delete/(:num)', 'Manual::delete/$1');
    
    $routes->post('search', 'Manual::search');
    $routes->get('items', 'Manual::fetchItems');    
    $routes->post('delete-selected', 'Manual::delete_selected');
    $routes->get('get-manual', 'Manual::getRS');
});

$routes->group('misc-cost', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'MiscCost::index');
    $routes->get('create', 'MiscCost::create');
    $routes->get('fetch/', 'MiscCost::fetch');
    $routes->get('fetch-project/', 'MiscCost::fetchProject');
    $routes->post('store', 'MiscCost::store');
    $routes->get('edit/(:num)', 'MiscCost::edit/$1');
    $routes->post('update/(:num)', 'MiscCost::update/$1');
    $routes->get('delete/(:num)', 'MiscCost::delete/$1');
    
    $routes->post('search', 'MiscCost::search');
    $routes->get('items', 'MiscCost::fetchItems');    
    $routes->post('delete-selected', 'MiscCost::delete_selected');
    $routes->get('get-misccost', 'MiscCost::getMiscCost');
});

$routes->group('settings', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Settings::index');
    $routes->post('saveforms/', 'Settings::saveForms');
    $routes->post('save-tenant', 'Settings::saveTenant');
});


$routes->group('jo', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Jo::index');
    $routes->get('create', 'Jo::create');
    $routes->get('fetch/', 'Jo::fetch');
    $routes->get('fetch-project/', 'Jo::fetchProject');
    $routes->post('store', 'Jo::store');
    
    $routes->get('view/(:any)/(:num)', 'Jo::view/$1/$2/');
    $routes->get('view/(:any)/(:num)/(:any)', 'Jo::view/$1/$2/$3');

    $routes->get('edit/(:any)/(:num)', 'Jo::edit/$1/$2/');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Jo::edit/$1/$2/$3');

    $routes->post('update/(:num)', 'Jo::update/$1');
    $routes->get('delete/(:num)', 'Jo::delete/$1');

    $routes->get('delete/(:num)', 'Jo::delete/$1');
    $routes->get('delete/(:num)/(:any)', 'Jo::delete/$1/$2');
    $routes->get('delete/(:num)/(:any)/(:any)', 'Jo::delete/$1/$2/$3');
    
    $routes->post('search', 'Jo::search');
    $routes->get('items', 'Jo::fetchItems');    
    $routes->post('delete-selected', 'Jo::delete_selected');
    $routes->get('get-jo', 'Jo::getJO');
});

$routes->group('wrs', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Wrs::index');
    $routes->get('create', 'Wrs::create');
    $routes->get('fetch/', 'Wrs::fetch');
    $routes->get('fetch-project/', 'Wrs::fetchProject');
    $routes->post('store', 'Wrs::store');
    
    $routes->get('view/(:any)/(:num)', 'Wrs::view/$1/$2');
    $routes->get('view/(:any)/(:num)/(:any)', 'Wrs::view/$1/$2/$3');
    $routes->get('view/(:any)/(:num)/(:any)/(:any)', 'Wrs::view/$1/$2/$3/$4'); 

    $routes->get('edit/(:any)/(:num)', 'Wrs::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Wrs::edit/$1/$2/$3');
    $routes->get('edit/(:any)/(:num)/(:any)/(:any)', 'Wrs::edit/$1/$2/$3/$4'); 

    $routes->post('update/(:num)', 'Wrs::update/$1');

    $routes->get('delete/(:num)', 'Wrs::delete/$1');
    $routes->get('delete/(:num)/(:any)', 'Wrs::delete/$1/$2');
    $routes->get('delete/(:num)/(:any)/(:any)', 'Wrs::delete/$1/$2/$3');
    $routes->get('delete/(:num)/(:any)/(:any)/(:any)', 'Wrs::delete/$1/$2/$3/$4');
    
    $routes->post('search', 'Wrs::search');
    $routes->get('items', 'Wrs::fetchItems');    
    $routes->post('delete-selected', 'Wrs::delete_selected');
    $routes->get('get-wrs', 'Wrs::getWRS');
});

$routes->group('labor', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Labor::index');
    $routes->get('create', 'Labor::create');
    $routes->get('fetch/', 'Labor::fetch');
    $routes->get('fetch-project/', 'Labor::fetchProject');
    $routes->post('store', 'Labor::store');
    $routes->get('edit/(:num)', 'Labor::edit/$1');
    $routes->post('update/(:num)', 'Labor::update/$1');
    $routes->get('delete/(:num)', 'Labor::delete/$1');
    
    $routes->post('search', 'Labor::search');   
    $routes->post('delete-selected', 'Labor::delete_selected');
    $routes->post('delete-selected2', 'Labor::delete_selected2');
    $routes->get('get-labor', 'Labor::getLabor');
    $routes->get('fetch-accomplishment', 'Labor::fetchAccomplishment');
    $routes->get('fetch-daily-allowance', 'Labor::fetchDailyAllowance');
});

$routes->group('contact', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Contact::index');
    
});


$routes->group('products', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Product::index');
    $routes->get('fetch', 'Product::fetch');
    $routes->post('saveAll', 'Product::saveAll');
    $routes->post('deleteSelected', 'Product::deleteSelected');
    $routes->get('categories', 'Product::fetchCategories');
});

$routes->get('/device', 'Device::index');
$routes->get('/test', 'Device::test');
$routes->get('/pricing', 'Pricing::index');

$routes->group('report', ['filter' => 'auth'],function ($routes) {
    $routes->get('sales', 'Reports\Report::sales');
    $routes->get('rs/(:num)', 'Reports\Report::rs/$1');
    $routes->get('po/(:any)', 'Reports\Report::po/$1');
    $routes->get('rir/(:any)', 'Reports\Report::rir/$1');
    $routes->get('wrs/(:num)', 'Reports\Report::wrs/$1');
    $routes->get('jo/(:num)', 'Reports\Report::jo/$1');
    $routes->get('labor/(:num)', 'Reports\Report::labor/$1');
    
});



$routes->group('superadmin', [
    'filter' => 'superadmin'
], function($routes) {

    $routes->get('/', 'SuperAdmin\Dashboard::index');

    $routes->get('tenants', 'SuperAdmin\Tenants::index');
    $routes->get('tenants/create', 'SuperAdmin\Tenants::create');
    $routes->post('tenants/store', 'SuperAdmin\Tenants::store');

    $routes->get('tenants/edit/(:num)', 'SuperAdmin\Tenants::edit/$1');
    $routes->post('tenants/update/(:num)', 'SuperAdmin\Tenants::update/$1');
    $routes->post('tenants/status/(:num)', 'SuperAdmin\Tenants::status/$1');

    $routes->get('tenants/(:num)/users', 'SuperAdmin\TenantUsers::index/$1');
    $routes->get('tenants/(:num)/users/create', 'SuperAdmin\TenantUsers::create/$1');
    $routes->post('tenants/(:num)/users/store', 'SuperAdmin\TenantUsers::store/$1');

    

});


$routes->post(
    'superadmin/tenants/manage/(:num)',
    'SuperAdmin\Tenants::manage/$1'
);

$routes->post(
    'superadmin/tenants/exit-manage',
    'SuperAdmin\Tenants::exitManage'
);
