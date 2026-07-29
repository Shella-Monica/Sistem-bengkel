<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\MechanicTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BonusController extends Controller
{
    protected $folder = 'area.bonus.';
    protected $page = 'bonus';
    protected $title = 'Bonus Mekanik';

    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        return view($this->folder . 'index', $data);
    }

    public function datatable(Request $request)
    {
        $query = MechanicTransaction::join('transactions', 'mechanic_transactions.transaction_id', '=', 'transactions.id')
        ->join('mechanics', 'mechanic_transactions.mechanic_id', '=', 'mechanics.id')
        ->join('list_transactions', 'mechanic_transactions.list_transaction_id', '=', 'list_transactions.id')
        ->leftJoin('items', 'items.id', '=', 'list_transactions.item_id')
        ->leftJoin('services', 'services.id', '=', 'list_transactions.service_id');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->start_date;
            $endDate = date('Y-m-d 23:59:59', strtotime($request->end_date));
            $query->whereBetween('transactions.created_at', [$startDate, $endDate]);
        }

        if ($request->filled('search_mechanic')) {
            $query->where('mechanics.mechanic_name', 'like', "%{$request->search_mechanic}%");
        }

        $totalBonus = $query->sum('mechanic_transactions.bonus');

        $mechanic = $query->select(
            'mechanic_transactions.transaction_id',
            DB::raw("CONCAT_WS(', ', items.item_name, services.service_name) as item_service_name"),
            'transactions.code',
            'mechanic_transactions.bonus',
            'transactions.created_at',
            'mechanics.mechanic_name as mechanic'
        )
            ->groupBy(
                'mechanic_transactions.transaction_id',
                'mechanics.mechanic_name',
                'mechanic_transactions.list_transaction_id',
                'mechanic_transactions.bonus',
                'transactions.created_at',
                'transactions.code',
                'items.item_name',
                'services.service_name'
            )
            ->orderBy('transactions.created_at', 'DESC');

        $dataTable = DataTables::of($mechanic)
            ->editColumn('transaction_id', function ($mechanic) {
                return encryptString($mechanic->transaction_id);
            })
            ->editColumn('created_at', function ($mechanic) {
                return dateFormatter($mechanic->created_at);
            })
            ->addIndexColumn()
            ->filter(function ($query) use ($request) {
                if ($request->filled('search_mechanic')) {
                    $query->where('mechanics.mechanic_name', 'like', "%{$request->search_mechanic}%");
                }
            }, true);

        return $dataTable->with('totalBonus', $totalBonus)->make(true);
    }

    function detail($id)
    {
        $id_transaction = decryptString($id);

        $transactionController = new TransactionController;
        $transaction = $transactionController->transactionById($id_transaction);
        if ($transaction == false) {
            abort(404);
        }

        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];
        $data['transaction'] = $transaction;


        return view($this->folder . 'detail', $data);
    }

    function mechanicDatatable(Request $request, $transaction_id)
    {
        $mechanic = MechanicTransaction::join('mechanics', 'mechanic_transactions.mechanic_id', '=', 'mechanics.id')
            ->select(
                'mechanic_transactions.id',
                'mechanic_transactions.bonus',
                'mechanics.mechanic_name',
            )
            ->where('mechanic_transactions.transaction_id', decryptString($transaction_id));

        $datatable = DataTables::eloquent($mechanic)
            ->editColumn('id', function ($mechanic) {
                return encryptString($mechanic->id);
            })
            ->editColumn('bonus', function ($mechanic) {
                return $mechanic->bonus ?? 0;
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function update(Request $request, $id)
    {
        $id = decryptString($id);
        $bonus = $request->bonus;

        try {
            $data = MechanicTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            MechanicTransaction::find($id)->update(['bonus' => $bonus]);
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = "Berhasil perbarui data !!";
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = "Gagal perbarui data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function deleteMechanic(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = MechanicTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            MechanicTransaction::find($id)->delete();
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = "Berhasil menghapus data !!";
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = "Gagal menghapus data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }
}
