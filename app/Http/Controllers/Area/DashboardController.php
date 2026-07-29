<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data['web'] = [
            'title' => 'Dashboard',
            'page' => 'dashboard'
        ];

        $data['total_stock'] = Item::sum('stock');
        $data['transaction'] = Transaction::whereDate('created_at', date('Y-m-d'))->count();
       

        return view('area.dashboard.index', $data);
    }

   
    
}
