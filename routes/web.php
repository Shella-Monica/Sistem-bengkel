<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Area\ItemController;
use App\Http\Controllers\Area\ReportController;
use App\Http\Controllers\Area\StruckController;
use App\Http\Controllers\Area\CashierController;
use App\Http\Controllers\Area\ProfileController;
use App\Http\Controllers\Area\ServiceController;
use App\Http\Controllers\Area\MechanicController;
use App\Http\Controllers\Area\PurchaseController;
use App\Http\Controllers\Area\DashboardController;
use App\Http\Controllers\Area\TransactionController;
use App\Http\Controllers\Area\ItemCategoryController;
use App\Http\Controllers\Area\UserManagementController;
use App\Http\Controllers\Area\ServiceCategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['guest', 'preventBackHistory'])->group(
    function () {
        Route::get('/', [AuthController::class, 'index'])->name('login');
        Route::post('/auth', [AuthController::class, 'auth'])->name('auth');
    }
);

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    return "Cache telah dibersihkan wak!";
});

Route::group(['middleware' => ['auth']], function () {
    Route::group(['prefix' => '/dashboard'], function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('/filter-income', [DashboardController::class, 'filterIncome']);
        Route::get('/filter-outcome', [DashboardController::class, 'filterOutcome']);
    });

    Route::get('/logout', [AuthController::class, 'logout']);

  

    Route::group(['prefix' => '/cashier'], function () {
        Route::get('/', [CashierController::class, 'index'])->name('cashier.index');
        Route::get('/draft', [CashierController::class, 'draft']);
        Route::get('/cart-datatable', [CashierController::class, 'cartDatatable']);
        Route::post('/add-cart', [CashierController::class, 'addCart']);
        Route::post('/add-cart-2', [CashierController::class, 'addCart2']);
        Route::post('/add-cart-3', [CashierController::class, 'addCart3']);
        Route::post('/add-cart-4', [CashierController::class, 'addCart4']);
        Route::post('/update-mechanic', [CashierController::class, 'updateMechanic']);
        Route::put('/edit-cart-qty/{id}', [CashierController::class, 'editCartQty']);
        Route::put('/edit-cart-price/{id}', [CashierController::class, 'editCartPrice']);
        Route::put('/edit-cart-discount/{id}', [CashierController::class, 'editCartDiscount']);
        Route::delete('/delete-cart/{id}', [CashierController::class, 'deleteCart']);
        Route::post('/reset-cart', [CashierController::class, 'resetCart']);
        Route::post('/save-draft', [CashierController::class, 'saveDraft']);
        Route::post('/submit-transaction', [CashierController::class, 'submitTransaction']);
        Route::get('/success/{id}', [CashierController::class, 'successTransaction']);
    });

    Route::group(['prefix' => '/item-category'], function () {
        Route::get('/', [ItemCategoryController::class, 'index']);
        Route::get('/datatable', [ItemCategoryController::class, 'datatable']);
        Route::get('/list', [ItemCategoryController::class, 'list']);
        Route::get('/detail/{id}', [ItemCategoryController::class, 'detail']);
        Route::post('/create', [ItemCategoryController::class, 'create']);
        Route::put('/update/{id}', [ItemCategoryController::class, 'update']);
        Route::delete('/delete/{id}', [ItemCategoryController::class, 'delete']);
    });

    Route::group(['prefix' => '/item'], function () {
        Route::get('/', [ItemController::class, 'index']);
        Route::get('/statistics', [ItemController::class, 'statistics']);
        Route::get('/datatable', [ItemController::class, 'datatable']);
        Route::get('/datatablePaginateCashier', [ItemController::class, 'datatablePaginateCashier']);
        Route::get('/list', [ItemController::class, 'list']);
        Route::get('/detail/{id}', [ItemController::class, 'detail']);
        Route::post('/create', [ItemController::class, 'create']);
        Route::put('/update/{id}', [ItemController::class, 'update']);
        Route::delete('/delete/{id}', [ItemController::class, 'delete']);
    });

    Route::group(['prefix' => '/service-category'], function () {
        Route::get('/', [ServiceCategoryController::class, 'index']);
        Route::get('/datatable', [ServiceCategoryController::class, 'datatable']);
        Route::get('/list', [ServiceCategoryController::class, 'list']);
        Route::get('/detail/{id}', [ServiceCategoryController::class, 'detail']);
        Route::post('/create', [ServiceCategoryController::class, 'create']);
        Route::put('/update/{id}', [ServiceCategoryController::class, 'update']);
        Route::delete('/delete/{id}', [ServiceCategoryController::class, 'delete']);
    });

    Route::group(['prefix' => '/service'], function () {
        Route::get('/', [ServiceController::class, 'index']);
        Route::get('/datatable', [ServiceController::class, 'datatable']);
        Route::get('/detail/{id}', [ServiceController::class, 'detail']);
        Route::post('/create', [ServiceController::class, 'create']);
        Route::put('/update/{id}', [ServiceController::class, 'update']);
        Route::delete('/delete/{id}', [ServiceController::class, 'delete']);
    });

    Route::group(['prefix' => '/mechanic'], function () {
        Route::get('/', [MechanicController::class, 'index']);
        Route::get('/list', [MechanicController::class, 'list']);
        Route::get('/datatable', [MechanicController::class, 'datatable']);
        Route::get('/detail/{id}', [MechanicController::class, 'detail']);
        Route::post('/create', [MechanicController::class, 'create']);
        Route::put('/update/{id}', [MechanicController::class, 'update']);
        Route::delete('/delete/{id}', [MechanicController::class, 'delete']);
    });




    Route::group(['prefix' => '/user-management'], function () {
        Route::get('/', [UserManagementController::class, 'index']);
        Route::get('/datatable', [UserManagementController::class, 'datatable']);
        Route::get('/detail/{id}', [UserManagementController::class, 'detail']);
        Route::post('/create', [UserManagementController::class, 'create']);
        Route::put('/update/{id}', [UserManagementController::class, 'update']);
        Route::delete('/delete/{id}', [UserManagementController::class, 'delete']);
    });

    Route::group(['prefix' => '/purchase'], function () {
        Route::get('/', [PurchaseController::class, 'index']);
        Route::get('/datatable', [PurchaseController::class, 'datatable']);
        Route::get('/listDatatable/{id}', [PurchaseController::class, 'listDatatable']);
        Route::get('/form', [PurchaseController::class, 'form']);
        Route::get('/draft', [PurchaseController::class, 'draft']);
        Route::post('/save-draft', [PurchaseController::class, 'saveDraft']);
        Route::get('/cart-datatable', [PurchaseController::class, 'cartDatatable']);
        Route::post('/add-cart', [PurchaseController::class, 'addCart']);
        Route::put('/edit-cart-qty/{id}', [PurchaseController::class, 'editCartQty']);
        Route::put('/edit-cart-price/{id}', [PurchaseController::class, 'editCartPrice']);
        Route::delete('/delete-cart/{id}', [PurchaseController::class, 'deleteCart']);
        Route::post('/reset-cart', [PurchaseController::class, 'resetCart']);
        Route::post('/submit-purchase', [PurchaseController::class, 'submitPurchase']);
        Route::get('/edit/{id}', [PurchaseController::class, 'edit']);
        Route::get('/detail/{id}', [PurchaseController::class, 'detail']);
        Route::get('/item-datatable/{id}', [PurchaseController::class, 'itemDatatable']);
        Route::put('/edit-data/{id}', [PurchaseController::class, 'editData']);
        Route::post('/add-item/{id}', [PurchaseController::class, 'addItem']);
        Route::put('/edit-item-qty/{id}', [PurchaseController::class, 'editItemQty']);
        Route::put('/edit-item-price/{id}', [PurchaseController::class, 'editItemPrice']);
        Route::delete('/delete-item/{id}', [PurchaseController::class, 'deleteItem']);
        Route::put('/edit/{id}', [PurchaseController::class, 'editData']);
        Route::delete('/delete/{id}', [PurchaseController::class, 'deleteData']);
    });

    Route::group(['prefix' => '/transaction'], function () {
        Route::get('/', [TransactionController::class, 'index']);
        Route::get('/datatable', [TransactionController::class, 'datatable']);
        Route::get('/detail/{id}', [TransactionController::class, 'detail'])->name('transaction.detail');
        Route::get('/list-datatable/{id}', [TransactionController::class, 'listDatatable']);
        Route::post('/add-list/{transaction_id}', [TransactionController::class, 'addList']);
        Route::post('/update-status', [TransactionController::class, 'updateStatus']);
        Route::put('/edit-list-qty/{id}', [TransactionController::class, 'editListQty']);
        Route::put('/update-mechanic/{id}', [TransactionController::class, 'updateMechanic']);
        Route::delete('/delete-detail/{id}', [TransactionController::class, 'deleteDetail']);
        Route::get('/transactions/{id}', [TransactionController::class, 'show']);
        Route::put('/edit/{id}', [TransactionController::class, 'editData']);
        Route::get('/edit-transaction/{id}', [TransactionController::class, 'editTransaction']);
        Route::get('/editCart/{id}', [TransactionController::class, 'editCartdatatable']);
        Route::delete('/delete-list/{id}', [TransactionController::class, 'deleteList']);
    });

    Route::group(['prefix' => '/struck'], function () {
        Route::get('/{action}/{id}', [StruckController::class, 'index']);
    });


    Route::group(['prefix' => '/report'], function () {
        Route::get('/', [ReportController::class, 'index']);
        Route::get('/all/invoice', [ReportController::class, 'invoice']);
        Route::get('/all/{year}/', [ReportController::class, 'year']);
        Route::get('/purchase/{year}/', [ReportController::class, 'expense']);
        Route::get('/all/{year}/{month}', [ReportController::class, 'month']);
        Route::get('/all/{year}/{month}/{date}', [ReportController::class, 'date']);
        Route::get('/detail/{id}', [ReportController::class, 'detail']);
      //  Route::get('transaction/detail/{id}', [TransactionController::class, 'detail'])->name('transaction.detail');
        Route::get('purchase/detail/{id}', [PurchaseController::class, 'detail'])->name('purchase.detail');
        Route::get('/detail-purchase/{id}', [ReportController::class, 'detailPurchase']);
        Route::get('/detail-transaction/{id}', [ReportController::class, 'detailTransaction'])->name('report.detail-transaction');
        Route::get('/statistic-recap', [ReportController::class, 'statisticRecap'])->name('statistic.recap');
        Route::get('/recap-transaction-datatable/{start}/{end}', [ReportController::class, 'recapTransactionDatatable']);
        Route::get('/recap-salary-datatable', [ReportController::class, 'recapsalaryDatatable']);
        Route::get('/recap-mechanic-datatable/{start}/{end}', [ReportController::class, 'recapMechanicDatatable']);
        Route::get('/recap-purchase-datatable/{start}/{end}', [ReportController::class, 'recapPurchaseDatatable']);
        Route::get('/recap-expense-datatable/{start}/{end}', [ReportController::class, 'recapExpenseDatatable']);
        Route::get('/recap-expense-datatable-category/{start}/{end}', [ReportController::class, 'recapExpenseDatatablecategory']);
        Route::get('/index', [ReportController::class, 'filter'])->name('index');
        Route::get('/report/expense/{id}', [ReportController::class, 'showExpense'])->name('report.expense.show');
        Route::get('/fetch-data', 'ReportController@fetchData');
        // routes/web.php
Route::post('report/simpan-bonus', [ReportController::class, 'simpanBonus'])->name('report.simpanBonus');

    });

   

  
    Route::group(['prefix' => '/profile'], function () {
        Route::get('/', [ProfileController::class, 'index']);
        Route::put('/update', [ProfileController::class, 'update']);
    });
});
