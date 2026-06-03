<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Models\Shipment;
use Illuminate\Http\Request;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {
    return view('main');
});

Route::get('/master', function () {
    return view('admin.master');
});

// Admin Login
Route::get('/admin-login', [AdminController::class, 'showLogin'])->name('admin.adminform');
Route::post('/admin-login', [AdminController::class, 'login'])->name('admin.login');

// User Login & Register
Route::post('/user-login', [UserController::class, 'login'])->name('Auth.login');
Route::post('/user-register', [UserController::class, 'register'])->name('Auth.register');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
});

// Logout
Route::post('/logout', function () {
    session()->flush();
    return redirect('/login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| Dashboard & Shipments (Admin/Staff)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [ShipmentController::class, 'dashboard'])->name('admin.dashboard');

// Shipment CRUD
Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipment.index');
Route::get('/create', [ShipmentController::class, 'create'])->name('shipment.create');
Route::post('/store', [ShipmentController::class, 'store'])->name('shipment.store');
Route::get('/edit/{id}', [ShipmentController::class, 'edit'])->name('shipment.edit');
Route::post('/update/{id}', [ShipmentController::class, 'update'])->name('shipment.update');
Route::get('/delete/{id}', [ShipmentController::class, 'delete'])->name('shipment.delete');

// Print & Reports
Route::get('/shipment/print/{id}', [ShipmentController::class, 'print'])->name('shipment.print');


// Status View
Route::get('/status', function () {
    $shipments = Shipment::all();
    return view('admin.status', compact('shipments'));
})->name('status');


/*
|--------------------------------------------------------------------------
| Customers & Linking (The Fix)
|--------------------------------------------------------------------------
*/

// Main Customer Page (List)
Route::get('/customers', [ShipmentController::class, 'customerIndex'])->name('customers.index');

// NEW: Linking Route (Iske baghair error aa raha tha)
Route::post('/shipment/link', [ShipmentController::class, 'linkCourier'])->name('shipment.link');


/*
|--------------------------------------------------------------------------
| Agents Management
|--------------------------------------------------------------------------
*/

// Agents Management 
Route::get('/agents', [AgentController::class, 'index'])->name('admin.agentview');

Route::get('/agent/create', [AgentController::class, 'create'])->name('admin.create');

Route::post('/agent/store', [AgentController::class, 'store'])->name('admin.store');

Route::get('/agent/edit/{id}', [AgentController::class, 'edit'])->name('admin.edit');

Route::post('/agent/update/{id}', [AgentController::class, 'update'])->name('admin.update');

Route::get('/agent/delete/{id}', [AgentController::class, 'delete'])->name('admin.delete');


// Customer routes removed to prevent route name conflicts


//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // Logout ke baad main page (home) par bhej dega
})->name('logout');

/*
|--------------------------------------------------------------------------
| Public Tracking
|--------------------------------------------------------------------------
*/
Route::get('/track', [ShipmentController::class, 'trackForm'])->name('tracking.form');
Route::post('/track', [ShipmentController::class, 'trackSearch'])->name('tracking.search');

/*
|--------------------------------------------------------------------------
| Agent Panel Routes
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AgentAuthController;
use App\Http\Controllers\AgentPanelController;

Route::prefix('agent-panel')->group(function () {
    // Guest Agent Routes
    Route::middleware('guest:agent')->group(function () {
        Route::get('/login', [AgentAuthController::class, 'showLogin'])->name('agent.login');
        Route::post('/login', [AgentAuthController::class, 'login'])->name('agent.login.post');
    });

    // Authenticated Agent Routes
    Route::middleware('auth:agent')->group(function () {
        Route::post('/logout', [AgentAuthController::class, 'logout'])->name('agent.logout');
        
        Route::get('/dashboard', [AgentPanelController::class, 'dashboard'])->name('agent.dashboard');
        
        Route::get('/shipments', [AgentPanelController::class, 'shipments'])->name('agent.shipments');
        Route::get('/shipments/create', [AgentPanelController::class, 'createShipment'])->name('agent.shipment.create');
        Route::post('/shipments/store', [AgentPanelController::class, 'storeShipment'])->name('agent.shipment.store');
        Route::get('/shipments/edit/{id}', [AgentPanelController::class, 'editShipment'])->name('agent.shipment.edit');
        Route::post('/shipments/update/{id}', [AgentPanelController::class, 'updateShipment'])->name('agent.shipment.update');
        
        Route::get('/shipments/sms/{id}', [AgentPanelController::class, 'sendSms'])->name('agent.shipment.sms');
    });
});