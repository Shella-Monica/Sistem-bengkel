<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StruckController extends Controller
{
    function index($action, $id)
    {
        $id = decryptString($id);

        if ($action == 'transaction') {
            $page = 'transaction';
        } else {
            $page = 'cashier';
        }

        $transaction_controller = new TransactionController();
        $transaction = $transaction_controller->groupedByServiceId($id);
        if ($transaction == false) {
            abort(404);
        }
        $data['transaction'] = $transaction;
        $data['web'] = [
            'title' => 'Struk Transaksi',
            'page' => $page
        ];

        return view('area.struck.index', $data);
    }
}
