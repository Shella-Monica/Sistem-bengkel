<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Models\Item;
use App\Models\ListTransaction;
use App\Models\Mechanic;
use App\Models\MechanicTransaction;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TransactionController extends Controller
{
    protected $folder = 'area.transaction.';
    protected $page = 'transaction';
    protected $title = 'Transaksi Penjualan';


    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        return view($this->folder . 'index', $data);
    }

    function datatable1(Request $request)
    {
        $transaction = Transaction::select(
        'transactions.id',
        'transactions.code',
        'transactions.plate_number',
        'transactions.created_at',
        'transactions.mechanic_id',
        'transactions.price_total',
        'mechanics.mechanic_name as mechanic_name'
    )
    ->leftjoin('mechanics', 'transactions.mechanic_id', '=', 'mechanics.id')
    

        ->where('draft_status', '0');

        if ($request->has('date_filter') && $request->date_filter != '') {
            $transaction->whereDate('created_at', $request->date_filter);
        }

        if (!$request->has('order')) {
            $transaction->orderBy('created_at', 'DESC');
        }

        $datatable = DataTables::eloquent($transaction)
            ->editColumn('id', function ($transaction) {
                return encryptString($transaction->id);
            })
            ->editColumn('created_at', function ($transaction) {
                return dateTimeFormatter($transaction->created_at);
            })
          
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    public function transactionById($id)
    {
        try {
            $result = Transaction::findOrFail($id);
        } catch (\Throwable $th) {
            return false;
        }

        $result->list = ListTransaction::query()
            ->leftJoin('items', function ($join) {
                $join->on('list_transactions.item_id', '=', 'items.id')
                    ->where('list_transactions.type', 'item');
            })
            ->leftJoin('services', function ($join) {
                $join->on('list_transactions.service_id', '=', 'services.id')
                    ->where('list_transactions.type', 'service');
            })
            ->select(
                'list_transactions.id',
                'list_transactions.type',
                'list_transactions.item_id',
                'list_transactions.service_id',
                'list_transactions.qty',
                'list_transactions.user_id',
                'list_transactions.selling_price',
                'list_transactions.capital_price',
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name'),
            )
            ->where('list_transactions.transaction_id', $id)
            ->get();

        $result->mechanic = MechanicTransaction::select('id', 'transaction_id', 'mechanic_id', 'bonus')
            ->with('mechanic:id,mechanic_name')
            ->where('transaction_id', $id)
            ->get();

        return $result;
    }

    public function groupedByServiceId($id)
    {
        try {
            $result = Transaction::findOrFail($id);
        } catch (\Throwable $th) {
            return false;
        }

        $result->list = ListTransaction::query()
            ->leftJoin('items', function ($join) {
                $join->on('list_transactions.item_id', '=', 'items.id')
                ->where('list_transactions.type', 'item');
            })
            ->leftJoin('services', function ($join) {
                $join->on('list_transactions.service_id', '=', 'services.id')
                ->where('list_transactions.type', 'service');
            })
            ->select(
                DB::raw('MIN(list_transactions.id) as id'), // Use MIN or another aggregate function for id
                'list_transactions.type',
                'list_transactions.item_id',
                'list_transactions.service_id',
                DB::raw('SUM(list_transactions.qty) as qty'), // Sum qty if needed
                'list_transactions.user_id',
                DB::raw('SUM(list_transactions.selling_price) as selling_price'), // Sum selling price
                'list_transactions.capital_price',
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name')
            )
            ->where('list_transactions.transaction_id', $id)
            ->groupBy(
                'list_transactions.service_id',
                'list_transactions.type',
                'list_transactions.item_id',
                'list_transactions.user_id',
                'list_transactions.capital_price',
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END')
            )
            ->get();


        return $result;
    }

   public function editTransaction($id)
{
    try {
        $mechanics = Mechanic::all()->pluck('mechanic_name', 'id')->toArray();
        $id = decryptString($id);
        $transaction = Transaction::with('mechanic')->findOrFail($id); // pastikan relasi dimuat

        if (request()->ajax()) {
    $transaction->mechanic_name = optional($transaction->mechanic)->mechanic_name;
    $transaction->mechanic_id = encryptString($transaction->mechanic_id);
    return response()->json($transaction);
}


        $data = [
            'web' => [
                'title' => $this->title,
                'page' => $this->page
            ],
            'transaction' => $transaction,
            'mechanics' => $mechanics
        ];

        return view($this->folder . 'edit-transaction', $data);
    } catch (\Exception $e) {
        abort(404, 'Transaction not found');
    }
}


    function editCartdatatable($id)
    {
        $mechanics = Mechanic::all()->pluck('mechanic_name', 'id')->toArray();
        $id = decryptString($id);
        $datatable = DataTables::eloquent(
            ListTransaction::query()
                ->leftJoin('items', 'list_transactions.item_id', '=', 'items.id')
                ->leftJoin('services', 'list_transactions.service_id', '=', 'services.id')
                ->leftJoin('transactions', 'list_transactions.transaction_id', '=', 'transactions.id')
                ->leftJoin('mechanic_transactions', 'list_transactions.id', '=', 'mechanic_transactions.list_transaction_id')
                ->leftJoin('mechanics', 'list_transactions.mechanic_id', '=', 'mechanics.id')
                ->select(
                    'list_transactions.id',
                    'list_transactions.item_id',
                    'list_transactions.service_id',
                    'list_transactions.qty',
                    'list_transactions.mechanic_id',
                    'list_transactions.selling_price',
                    DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name'),
                    DB::raw('CASE WHEN list_transactions.type = "item" THEN items.brand ELSE null END as brand'),
                    'mechanics.mechanic_name',
                    'transactions.pay',
                  
                )
                ->where('list_transactions.transaction_id', $id)
        )
            ->editColumn('id', function ($list) {
                return encryptString($list->id);
            })
            ->editColumn('item_id', function ($list) {
                if ($list->type == 'item') {
                    return encryptString($list->item_id);
                }
                return $list->item_id;
            })
            ->editColumn('service_id', function ($list) {
                if ($list->type == 'service') {
                    return encryptString($list->service_id);
                }
                return $list->service_id;
            })
            // ->editColumn('mechanic_id', function ($list) use ($mechanics) {
            //     $options = '<select class="form-select" style="width: 12rem;" name="mechanic_id" onchange="updateMechanic(' . $list->id . ', this.value)">';
            //     if ($list->mechanic_id) {
            //         $options .= '<option value="' . $list->mechanic_id . '" selected>' . e($list->mechanic_name) . '</option>';
            //     } else {
            //         $options .= '<option value="">Belum dipilih</option>';
            //     }
            //     foreach ($mechanics as $id => $name) {
            //         if ($id != $list->mechanic_id) {
            //             $options .= '<option value="' . $id . '">' . e($name) . '</option>';
            //         }
            //     }
            //     $options .= '</select>';

            //     return $options;
            // })
            // ->rawColumns(['mechanic_id'])
            ->make(true);

        return $datatable;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try{
            $data['transaction'] = Transaction::with('mechanic')
            ->select('id','code', 'plate_number','pay','status', 'price_total', 'created_at', 'mechanic_id')
                ->find($id);
            $total = ListTransaction::where('transaction_id', $id)->sum(DB::raw('(selling_price * qty)'));
            $data['transaction']->total = $total;
            $data['remainingPayment'] = $data['transaction']->pay- $total;

            $data['mechanic'] = MechanicTransaction::select('mechanic_id', 'mechanic_name')
                ->join('mechanics', 'mechanic_transactions.mechanic_id', '=', 'mechanics.id')
                ->where('transaction_id', $id)
                ->get();

            foreach ($data['mechanic'] as $row) {
                $row->mechanic_id = encryptString($row->mechanic_id);
            }

            $data['web'] = [
                'title' => 'Detail ' . $this->title,
                'page' => $this->page
            ];
          $data['isOwner'] = Auth::user()->role === 26;
        } catch (\Throwable $th) {
            abort(404);
        }
        return view($this->folder . 'detail', $data);
    }

    function listDatatable(Request $request, $id)
    {
        $id = decryptString($id);
        $list = ListTransaction::query()
            ->leftJoin('items', function ($join) {
                $join->on('list_transactions.item_id', '=', 'items.id')
                    ->where('list_transactions.type', 'item');
            })
            ->leftJoin('services', function ($join) {
                $join->on('list_transactions.service_id', '=', 'services.id')
                    ->where('list_transactions.type', 'service');
            })
            ->leftJoin('transactions', 'list_transactions.transaction_id', '=', 'transactions.id')
            ->leftJoin('mechanic_transactions', 'list_transactions.id', '=', 'mechanic_transactions.list_transaction_id')
            ->leftJoin('mechanics', 'mechanic_transactions.mechanic_id', '=', 'mechanics.id')
            ->select(
                'list_transactions.id',
                'list_transactions.item_id',
                'list_transactions.service_id',
                'list_transactions.qty',
                'list_transactions.capital_price',
                'list_transactions.selling_price',
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name'),
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.brand ELSE null END as brand'),
                'mechanics.mechanic_name',
                'mechanic_transactions.id as mechanic_transaction_id',
            )
            ->where('list_transactions.transaction_id', $id);

        $datatable = DataTables::eloquent($list)
            ->editColumn('id', function ($list) {
                return encryptString($list->id);
            })
            ->editColumn('item_id', function ($list) {
                if ($list->type == 'item') {
                    return encryptString($list->item_id);
                }
                return $list->item_id;
            })
            ->editColumn('service_id', function ($list) {
                if ($list->type == 'service') {
                    return encryptString($list->service_id);
                }
                return $list->service_id;
            })
            ->addColumn('mechanic', function ($list) {
                return $list->mechanic_name;
            })
            ->addColumn('mechanic_transaction_id', function ($list) {
                return $list->mechanic_transaction_id;
            })
          
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function datatable(Request $request)
    {
        
        $list = ListTransaction::query()
            ->leftJoin('items', function ($join) {
                $join->on('list_transactions.item_id', '=', 'items.id')
                    ->where('list_transactions.type', 'item');
            })
            ->leftJoin('services', function ($join) {
                $join->on('list_transactions.service_id', '=', 'services.id')
                    ->where('list_transactions.type', 'service');
            })
            ->leftJoin('transactions', 'list_transactions.transaction_id', '=', 'transactions.id')
            ->leftJoin('mechanics', 'transactions.mechanic_id', '=', 'mechanics.id') // ⬅️ ini aja cukup
            ->select(
                'transactions.id as transaction_id',
                'transactions.code',
                'transactions.plate_number',
                'transactions.created_at',
                'transactions.mechanic_id',
                'transactions.price_total',
                'mechanics.mechanic_name as mechanic_name',
                'list_transactions.id as list_transaction_id',
                'list_transactions.item_id',
                'list_transactions.service_id',
                'list_transactions.qty',
                'list_transactions.capital_price',
                'list_transactions.selling_price',
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name'),
                DB::raw('CASE WHEN list_transactions.type = "item" THEN items.brand ELSE null END as brand'),
               
                //'mechanic_transactions.id as mechanic_transaction_id'
            );
          //  ->where('list_transactions.transaction_id', $id);
           if ($request->has('date_filter') && $request->date_filter != '') {
            $list->whereDate('transactions.created_at', $request->date_filter);
        }

        if (!$request->has('order')) {
            $list->orderBy('transactions.created_at', 'DESC');
        }
        $datatable = DataTables::eloquent($list)
            ->editColumn('transaction_id', function ($list) {
                return encryptString($list->transaction_id);
            })
            ->editColumn('item_id', function ($list) {
                if ($list->type == 'item') {
                    return encryptString($list->item_id);
                }
                return $list->item_id;
            })
            ->editColumn('service_id', function ($list) {
                if ($list->type == 'service') {
                    return encryptString($list->service_id);
                }
                return $list->service_id;
            })
             ->editColumn('created_at', function ($transaction) {
                return dateTimeFormatter($transaction->created_at);
            })
           // ->addColumn('mechanic', function ($list) {
             //   return $list->mechanic_name;
            //})
            ->addColumn('mechanic_transaction_id', function ($list) {
                return $list->mechanic_transaction_id;
            })
          
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    public function updateWage(Request $request)
    {
        try {
            $id = $request->id;
            $wage = $request->wage;

            $mechanicTransaction = MechanicTransaction::findOrFail($id);
            $mechanicTransaction->wage = $wage;
            $mechanicTransaction->save();

            return response()->json(['status' => 1, 'msg' => 'Upah berhasil diupdate']);
        } catch (\Exception $e) {
            return response()->json(['status' => 0, 'msg' => 'Gagal mengupdate upah', 'error' => $e->getMessage()]);
        }
    }

    function updateStatus(Request $request)
    {
        try {
            $transaction = Transaction::findOrFail(decryptString($request->id));
            $previousStatus = $transaction->status;
            $transaction->status = $request->status;
            if ($request->status == 'Sedang Dikerjakan' || $request->status == 'Selesai') {
                if ($previousStatus != 'Sedang Dikerjakan' && $previousStatus != 'Selesai') {
                    $list_transactions = DB::table('list_transactions')
                        ->where('transaction_id', $transaction->id)
                        ->get();

                    foreach ($list_transactions as $list_transaction) {
                        $item = DB::table('items')->where('id', $list_transaction->item_id)->first();
                        DB::table('items')
                            ->where('id', $item->id)
                            ->update(['stock' => $item->stock - $list_transaction->qty]);
                    }
                }
            }
            $transaction->save();
            return response()->json(['status' => 1, 'msg' => 'Status berhasil diupdate']);
        } catch (\Exception $e) {
            return response()->json(['status' => 0, 'msg' => 'Gagal mengupdate status', 'error' => $e->getMessage()]);
        }
    }

    public function addList(Request $request, $transaction_id)
    {
        $transaction_id = decryptString($request->transaction_id);
        $id = decryptString($request->id);
        $type = $request->type;
        $qty = $request->qty;
         // ✅ Ambil transaksi biar bisa pakai mechanic_id default
    $transaction = Transaction::findOrFail($transaction_id);


        try {
            if ($type == 'item') {
                $data = Item::findOrFail($id);
                $price = $data->selling_price;
                $capital = $data->capital_price;

                $currentTransactionQty = ListTransaction::where('transaction_id', $transaction_id)
                    ->where('item_id', $id)
                    ->sum('qty');

                if ($data->stock < ($currentTransactionQty + $qty)) {
                    return response()->json([
                        'status' => 0,
                        'msg' => "Stok tidak cukup !"
                    ]);
                }
            } elseif ($type == 'service') {
                $data = Service::findOrFail($id);
                $price = $data->price;
                $capital = 0;
            } else {
                return response()->json([
                    'status' => 0,
                    'msg' => "Tipe tidak valid !"
                ]);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'msg' => "Data tidak ditemukan !"
            ]);
        }

        try {
            $cek = ListTransaction::where('transaction_id', $transaction_id)
                ->where('selling_price', $price)
                ->when($type == 'item', function ($query) use ($id) {
                    return $query->where('item_id', $id);
                })
                ->when($type == 'service', function ($query) use ($id) {
                    return $query->where('service_id', $id);
                })
                ->first();

            if ($cek) {
                $cek->increment('qty', $qty);
            } else {
                $dataInput = [
                    'transaction_id' => $transaction_id,
                    'qty' => $qty,
                    'type' => $type,
                    'selling_price' => $price,
                    'capital_price' => $capital,
                    'user_id' => Auth::user()->id,
                    'mechanic_id' => $request->mechanic_id ?? $transaction->mechanic_id, // isi default

                ];

                if ($type == 'item') {
                    $dataInput['item_id'] = $id;
                } else {
                    $dataInput['service_id'] = $id;
                }

                $listTransaction = ListTransaction::create($dataInput);

                MechanicTransaction::updateOrCreate(
                    [
                        'transaction_id' => $transaction_id,
                        'item_id' => $type == 'item' ? $id : null,
                        'service_id' => $type == 'service' ? $id : null,
                        'list_transaction_id' => $listTransaction->id,
                    ],
                    [
                        'mechanic_id' => null,
                        'price' => null,
                    ]
                );
            }

            return response()->json([
                'status' => 1,
                'msg' => "Berhasil menambahkan data !"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 0,
                'msg' => "Gagal menambahkan data !",
                'error' => $e->getMessage()
            ]);
        }
    }

    public function updateMechanic(Request $request, $id)
    {
        $id = decryptString($id);
        $mechanic_id = $request->mechanic_id;

        try {
            $data = ListTransaction::findOrFail($id);
            $data->mechanic_id = $mechanic_id;
            $data->save();
            MechanicTransaction::updateOrCreate(
                ['list_transaction_id' => $data->id],
                ['mechanic_id' => $mechanic_id]
            );
            $response['status'] = 1;
            $response['msg'] = "Berhasil perbarui mekanik!";
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan!";
        } catch (\Exception $e) {
            $response['status'] = 0;
            $response['msg'] = "Gagal perbarui mekanik!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }


    function editListQty(Request $request, $id)
    {
        $id = decryptString($id);
        $new_qty = $request->new_qty;
        $old_qty = $request->old_qty;
        $margin_qty = $new_qty - $old_qty;

        try {
            $data = ListTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        if ($margin_qty > 0) {
            $cart_qty = 0;
            if ($data->type == 'item') {
                $stock = Item::find($data->item_id)->stock;

                $cart_qty = ListTransaction::where('type', 'item')
                    ->where('item_id', $data->item_id)
                    ->where('id', '!=', $id)
                    ->sum('qty');

                if ($stock < ($cart_qty + $margin_qty)) {
                    $response['status'] = 0;
                    $response['msg'] = "Stok tidak cukup !!";
                    return response()->json($response);
                }
            }
        }

        try {
            DB::beginTransaction();
            ListTransaction::find($id)->update(['qty' => $new_qty]);
            if ($data->type == 'item') {
                Item::where('id', $data->item_id)->decrement('stock', $margin_qty);
            }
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

    public function deleteDetail(Request $request, $id)
    {
        try {
            $transaction = Transaction::select('transactions.*')
                ->leftJoin('list_transactions', 'transactions.id', '=', 'list_transactions.transaction_id')
                ->leftJoin('items', 'list_transactions.item_id', '=', 'items.id')
                ->where('transactions.id', $id)
                ->firstOrFail();

            $listTransactions = ListTransaction::select(
                'list_transactions.*',
                'items.id as item_id',
                'items.stock as item_stock'
            )
                ->leftJoin('items', 'list_transactions.item_id', '=', 'items.id')
                ->where('list_transactions.transaction_id', $id)
                ->get();
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
       //     $shouldRestoreStock = in_array($transaction->status, ['Sedang Dikerjakan', 'Selesai']);

           
                foreach ($listTransactions as $listTransaction) {
                    if ($listTransaction->type === 'item' && $listTransaction->item_id) {
                        Item::where('id', $listTransaction->item_id)
                            ->increment('stock', $listTransaction->qty);
                    }
                }
            
            $transaction->delete();

            DB::commit();
            $response['status'] = 1;
            $response['msg'] = 'Berhasil menghapus data dan mengembalikan stok !!';
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = 'Gagal menghapus data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function deleteList(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = ListTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            if ($data->type == 'item') {
                Item::where('id', $data->item_id)->increment('stock', $data->qty);
            }
            ListTransaction::find($id)->delete();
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

    public function editData(Request $request, $id)
{
    try {
        $id = decryptString($id);
        $transaction = Transaction::findOrFail($id);

        // Validasi input
        $data = $request->validate([
            'plate_number' => 'nullable|string|max:20',
            'pay'          => 'required|string',
            // mechanic_id di form edit tidak ada, jadi tidak usah divalidasi
        ]);
// kalau request ada mechanic_id, baru proses
if ($request->has('mechanic_id')) {
    foreach ($request->mechanic_id as &$value) {
        $value = decryptString($value);
    }
    $data['mechanic_id'] = json_encode($request->mechanic_id);
}
        DB::beginTransaction();

        // Pastikan mechanic_id tidak ikut terupdate
        unset($data['mechanic_id']);

        // Update transaksi dasar
        $transaction->update($data);

        // Hitung ulang total harga dari list_transactions
        $totalPrice = DB::table('list_transactions')
            ->where('transaction_id', $transaction->id)
            ->select(DB::raw('SUM(qty * selling_price) as total'))
            ->value('total');

        // Simpan total harga ke transaksi
        $transaction->price_total = $totalPrice ?? 0;
        $transaction->save();

        DB::commit();

        return response()->json([
            'status' => 1,
            'msg'    => "Berhasil menyimpan data!",
            'url'    => url('struck/cashier/' . encryptString($transaction->id))
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'status' => 0,
            'msg'    => "Gagal menyimpan data!",
            'error'  => $e->getMessage()
        ]);
    }
}

    // remove transaction
    function deleteData($id)
    {
        try {
            DB::beginTransaction();
            $list = ListTransaction::where('transaction_id', $id)
                ->get();
            foreach ($list as $row) {
                if ($row->type == 'item') {
                    Item::where('id', $row->item_id)->increment('stock', $row->qty);
                }
                ListTransaction::find($row->id)->delete();
            }
            Transaction::find($id)->delete();
            MechanicTransaction::where('transaction_id', $id)->delete();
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

    public function completeTransaction(Request $request, $id)
    {
        // Ambil transaksi berdasarkan ID
        $transaction = Transaction::find($id);

        if ($transaction) {
            DB::beginTransaction();
            try {
                // Logika untuk menyelesaikan transaksi
               // $transaction->status = 'selesai';
               // $transaction->save();

                // Ambil saldo awal atau inisialisasi jika belum ada
                $balance = Balance::first();
                if (!$balance) {
                    $balance = Balance::create(['conversion_balance' => 0]);
                }

                // Update saldo dengan menambahkan total harga dari transaksi yang selesai
                $balance->conversion_balance += $transaction->pay;
                $balance->save();

                DB::commit();

                return response()->json(['status' => 1, 'msg' => 'Transaksi selesai dan saldo diperbarui']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['status' => 0, 'msg' => 'Gagal menyelesaikan transaksi', 'error' => $e->getMessage()]);
            }
        }

        return response()->json(['status' => 0, 'msg' => 'Transaksi tidak ditemukan']);
    }
}
