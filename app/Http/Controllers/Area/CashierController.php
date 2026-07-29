<?php

namespace App\Http\Controllers\Area;

use Log;
use App\Models\Item;
use App\Models\Service;
use App\Models\Mechanic;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\CartTransaction;
use App\Models\ListTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\MechanicTransaction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CashierController extends Controller
{
    protected $folder = 'area.cashier.';
    protected $page = 'cashier';
    protected $title = 'Kasir';

    public function index(Request $request)
    {
        $data = [
           
            'plate_number' => $request->query('plate_number', '-'),
            'mechanic_id' =>$request->query('mechanic_id', '-'),
            'pay' => $request->query('pay', '-')
        ];

        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page,
        ];

        $viewData = array_merge($data, $data['web']);

        return view(
            $this->folder . 'index',
            $viewData
        );
    }


    function cartDatatable()
    {
        $mechanics = Mechanic::all()->pluck('mechanic_name', 'id')->toArray();
       

        $cart = CartTransaction::query()
            ->leftJoin('items', function ($join) {
                $join->on('cart_transactions.item_id', '=', 'items.id')
                    ->where('cart_transactions.type', 'item');
            })
            ->leftJoin('services', function ($join) {
                $join->on('cart_transactions.service_id', '=', 'services.id')
                    ->where('cart_transactions.type', 'service');
            })
            ->leftJoin('mechanics', function ($join) {
                $join->on('cart_transactions.mechanic_id', '=', 'mechanics.id');
            })
            ->select(
                'cart_transactions.id',
                'cart_transactions.item_id',
                'cart_transactions.service_id',
                'cart_transactions.mechanic_id',
                'cart_transactions.qty',
                'cart_transactions.price',
                'cart_transactions.type',
                DB::raw('CASE WHEN cart_transactions.type = "item" THEN items.item_name ELSE services.service_name END as name'),
                DB::raw('CASE WHEN cart_transactions.type = "item" THEN items.brand ELSE null END as brand'),
                DB::raw('CASE WHEN cart_transactions.type = "item" THEN items.selling_price ELSE services.price END as selling_price'),
            )
            ->where('cart_transactions.user_id', Auth::user()->id);

        return DataTables::eloquent($cart)
            ->addIndexColumn()
            ->editColumn('id', function ($cart) {
                return encryptString($cart->id);
            })
            ->editColumn('item_id', function ($cart) {
                return $cart->type == 'item' ? encryptString($cart->item_id) : null;
            })
            ->editColumn('service_id', function ($cart) {
                return $cart->type == 'service' ? encryptString($cart->service_id) : null;
            })
            ->editColumn('mechanic_id', function ($cart) {
                return $cart->mechanic_id ? encryptString($cart->mechanic_id) : null;
            })
             
            ->addColumn('mechanic_select', function ($cart) use ($mechanics) {
                $select = '<select class="form-select mechanic-select" style="width: 10rem;" data-cart-id="' . encryptString($cart->id) . '">';
                $select .= '<option value="">Pilih Mekanik</option>';
                foreach ($mechanics as $id => $name) {
                    $selected = ($cart->mechanic_id == $id) ? 'selected' : '';
                    $select .= '<option value="' . encryptString($id) . '" ' . $selected . '>' . e($name) . '</option>';
                }
                $select .= '</select>';
                return $select;
            })
            ->rawColumns(['mechanic_select'])
            ->make(true);
    }

    function addCart(Request $request)
    {
        $id = decryptString($request->id);
        $type = $request->type;
        $qty = $request->qty;

        try {
            if ($type == 'item') {
                $data = Item::findOrFail($id);
            }
            if ($type == 'service') {
                $data = Service::findOrFail($id);
            }
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
            return response()->json($response);
        }

        $cart_qty = 0;
        if ($type == 'item') {
            $cart_qty = CartTransaction::where('type', 'item')->where('item_id', $id)->sum('qty');

            if ($data->stock < $cart_qty + $qty) {
                $response['status'] = 0;
                $response['msg'] = 'Stok tidak cukup !!';
                return response()->json($response);
            }
        }

        try {
            $cek = CartTransaction::where('user_id', Auth::user()->id)
                ->where('price', $data->selling_price)
                ->when($type == 'item', function ($query) use ($id) {
                    return $query->where('item_id', $id);
                })
                ->when($type == 'service', function ($query) use ($id) {
                    return $query->where('service_id', $id);
                })
                ->first();

            if ($cek) {
                CartTransaction::where('user_id', Auth::user()->id)
                    ->where('price', $data->selling_price)
                    ->when($type == 'item', function ($query) use ($id) {
                        return $query->where('item_id', $id);
                    })
                    ->when($type == 'service', function ($query) use ($id) {
                        return $query->where('service_id', $id);
                    })
                    ->increment('qty', $qty);
            } else {
                $dataInput = [];
                if ($type == 'item') {
                    $dataInput['item_id'] = $id;
                    $dataInput['price'] = $data->selling_price;
                } else {
                    $dataInput['service_id'] = $id;
                    $dataInput['price'] = $data->price;
                }
                $dataInput['qty'] = $qty;
                $dataInput['type'] = $type;
                $dataInput['user_id'] = Auth::user()->id;
                CartTransaction::create($dataInput);
            }

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menambahkan data !!';
        } catch (\Exception $e) {
            $response['status'] = 0;
            $response['msg'] = 'Gagal menambahkan data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }


    function updateMechanic(Request $request)
    {
        $cartId = decryptString($request->cart_id);
        $mechanicId = decryptString($request->mechanic_id);

        try {
            $cart = CartTransaction::findOrFail($cartId);
            $cart->mechanic_id = $mechanicId;
            $cart->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    function editCartQty(Request $request, $id)
    {
        $id = decryptString($id);
        $qty = $request->qty;

        try {
            $data = CartTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
            return response()->json($response);
        }

        $cart_qty = 0;
        if ($data->type == 'item') {
            $stock = Item::find($data->item_id)->stock;

            $cart_qty = CartTransaction::where('type', 'item')
                ->where('item_id', $data->item_id)
                ->where('id', '!=', $id)
                ->sum('qty');

            if ($stock < $cart_qty + $qty) {
                $response['status'] = 0;
                $response['msg'] = 'Stok tidak cukup !!';
                return response()->json($response);
            }
        }

        try {
            DB::beginTransaction();
            CartTransaction::find($id)->update(['qty' => $qty]);
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = 'Berhasil perbarui data !!';
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = 'Gagal perbarui data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function deleteCart(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = CartTransaction::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            CartTransaction::find($id)->delete();
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = 'Berhasil menghapus data !!';
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = 'Gagal menghapus data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function resetCart()
    {
        try {
            DB::beginTransaction();
            CartTransaction::where('user_id', Auth::user()->id)->delete();
            Transaction::where('user_id', Auth::user()->id)
                ->where('draft_status', '1')
                ->delete();
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = 'Berhasil reset data !!';
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = 'Gagal reset data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function draft()
    {
        $draft = Transaction::select('plate_number',  'mechanic_id', 'pay','price_total')
            ->where('draft_status', '1')
            ->where('user_id', Auth::user()->id)
            ->first();
            
        if ($draft) {
            $response['status'] = 1;

            if ($draft->mechanic_id) {
            $mechanic = Mechanic::find($draft->mechanic_id);
            if ($mechanic) {
                $draft->mechanic_id = [
                    'mechanic_id' => encryptString($mechanic->id),
                    'mechanic_name' => $mechanic->mechanic_name
                ];
            }
        }

        $response['draft'] = $draft;
    } else {
        $response['status'] = 0;
    }

        return response()->json($response);
    }

    function saveDraft(Request $request)
    {

        $data = $request->all();
        $data['draft_status'] = '1';
        
       if (isset($data['mechanic_id']) && !empty($data['mechanic_id'])) {
            foreach ($data['mechanic_id'] as &$value) {
                $value = decryptString($value);
            }
            $data['mechanic_id'] = json_encode($data['mechanic_id']);
        }

        try {
            Transaction::updateOrCreate(['user_id' => Auth::user()->id, 'draft_status' => '1'], $data);

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menyimpan data !!';
        } catch (\Exception $e) {
            $response['status'] = 0;
            $response['msg'] = 'Gagal menyimpan data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    public function submitTransaction(Request $request)
    {
        $data = $request->all();
        // Validasi mekanik wajib diisi
   // if (empty($data['mechanic_id'])) {
     //   return response()->json([
       //     'status' => 0,
         //   'msg' => 'Mekanik wajib dipilih!',
       // ]);
    //}
     //if (empty($data['plate_number'])) {
      //  return response()->json([
       //     'status' => 0,
        //    'msg' => 'Plat nomor wajib dipilih!',
        //]);
    //}

    // Dekripsi mekanik_id
    try {
        $data['mechanic_id'] = decryptString($data['mechanic_id']);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 0,
            'msg' => 'Mekanik tidak valid!',
            'error' => $e->getMessage()
        ]);
    }

    $data['draft_status'] = '0';

        $code_search = Transaction::whereDate('created_at', date('Y-m-d'))->withTrashed()->count();
        $code = 'TR-' . date('Ymd') . sprintf('%04d', $code_search + 1);
        $data['code'] = $code;

        try {
            DB::beginTransaction();

            $transaction = Transaction::updateOrCreate(
                ['user_id' => Auth::user()->id, 'draft_status' => '1'],
                $data
            );

            $cart = CartTransaction::query()
                ->leftJoin('items', function ($join) {
                    $join->on('cart_transactions.item_id', '=', 'items.id')->where('cart_transactions.type', 'item');
                })
                ->leftJoin('services', function ($join) {
                    $join->on('cart_transactions.service_id', '=', 'services.id')->where('cart_transactions.type', 'service');
                })
                ->select(
                    'cart_transactions.id',
                    'cart_transactions.type',
                    'cart_transactions.item_id',
                    'cart_transactions.service_id',
                    'cart_transactions.mechanic_id',
                    'cart_transactions.qty',
                    'cart_transactions.user_id',
                    'cart_transactions.price',
                    DB::raw('CASE WHEN cart_transactions.type = "item" THEN items.capital_price ELSE 0 END as capital_price'),
                    DB::raw('cart_transactions.qty * cart_transactions.price as price_total')
                )
                ->where('cart_transactions.user_id', Auth::user()->id)
                ->get();
                $totalPrice = $cart->sum('price_total');
                $transaction->price_total= $totalPrice;
                $transaction->save();

            if (count($cart) == 0) {
                throw new \Exception('Anda belum menambahkan barang !!');
            }

            foreach ($cart as $row) {
                $to_list_transaction = [
                    'transaction_id' => $transaction->id,
                    'type' => $row->type,
                    'item_id' => $row->item_id,
                    'service_id' => $row->service_id,
                    'qty' => $row->qty,
                    'selling_price' => $row->price,
                    'capital_price' => $row->capital_price,
                    'user_id' => $row->user_id,
                    'mechanic_id'=>$transaction->mechanic_id,
                  
                ];
                $list_transaction = ListTransaction::create($to_list_transaction);

                if ($row->type === 'item' ) {
                    Item::where('id', $row->item_id)->decrement('stock', $row->qty);
                }

                CartTransaction::find($row->id)->delete();

            }

            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil submit transaksi !!';
            $response['url'] = url('struck/cashier/' . encryptString($transaction->id));
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = 'Gagal submit transaksi !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }



    function successTransaction($id)
    {
        $id = decryptString($id);

        $transaction_controller = new TransactionController();
        $transaction = $transaction_controller->transactionById($id);
        if ($transaction == false) {
            abort(404);
        }
        $data['transaction'] = $transaction;
        $data['web'] = [
            'title' => 'Transaksi berhasil',
            'page' => $this->page,
        ];

        return view($this->folder . 'index', $data);
    }
}
