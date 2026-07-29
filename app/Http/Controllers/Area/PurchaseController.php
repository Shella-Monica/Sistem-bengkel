<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\CartPurchase;
use App\Models\Item;
use App\Models\ItemPurchase;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PurchaseController extends Controller
{
    protected $folder = 'area.purchase.';
    protected $page = 'purchase';
    protected $title = 'Pembelian Barang';


    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        return view($this->folder . 'index', $data);
    }

  function datatable(Request $request)
    {
        $purchase = ItemPurchase::select(
            'purchases.id',
            'purchases.date',
            'item_purchases.price',
            'item_purchases.qty',
            'items.item_name',
            'items.brand'
        )
            ->join('purchases', 'item_purchases.purchase_id', '=', 'purchases.id')
            ->join('items', 'item_purchases.item_id', '=', 'items.id');
           // ->where('status', 'submit')
        if ($request->has('date_filter') && $request->date_filter != '') {
            $purchase->where('date', $request->date_filter);
        }
        if (!$request->has('order')) {
            $purchase->orderBy('item_purchases.created_at', 'DESC');
        }

        $datatable = DataTables::eloquent($purchase)
            ->editColumn('id', function ($purchase) {
                return encryptString($purchase->id);
            })
            ->editColumn('date', function ($purchase) {
                return dateFormatter($purchase->date);
            })
            ->editColumn('created_at', function ($purchase) {
                return dateFormatter($purchase->created_at);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function datatable1(Request $request)
    {
       $purchase = ItemPurchase::select(
        'purchases.id',
        'purchases.date',
        DB::raw("GROUP_CONCAT(CONCAT(items.item_name, ' (', items.brand, ')') SEPARATOR ', ') as item_list"),
        DB::raw("SUM(item_purchases.price * item_purchases.qty) as total_harga")
    )
    ->join('purchases', 'item_purchases.purchase_id', '=', 'purchases.id')
    ->join('items', 'item_purchases.item_id', '=', 'items.id')
    ->groupBy('purchases.id', 'purchases.date');

           // ->where('status', 'submit')
        if ($request->has('date_filter') && $request->date_filter != '') {
            $purchase->where('date', $request->date_filter);
        }
        if (!$request->has('order')) {
            $purchase->orderBy('purchases.date', 'DESC');
        }

        $datatable = DataTables::eloquent($purchase)
    ->editColumn('id', function ($purchase) {
        return encryptString($purchase->id);
    })
    ->editColumn('date', function ($purchase) {
        return dateFormatter($purchase->date);
    })
    ->addColumn('item_list', function ($purchase) {
        return $purchase->item_list;
    })
    ->addColumn('total_harga', function ($purchase) {
        return number_format($purchase->total_harga, 0, ',', '.');
    })
    ->addIndexColumn()
    ->make(true);
        return $datatable;
    }

    function listDatatable(Request $request, $id){
        $id = decryptString($id);
        $purchase = Purchase::select(
            'purchases.id',
            'items.item_name',
            'item_purchases.qty',
            'item_purchases.price',
        )
            ->join('item_purchases', 'purchases.id', '=', 'item_purchases.purchase_id')
            ->join('items', 'item_purchases.item_id', '=', 'items.id')
            ->where('purchases.id', $id)
            ->groupBy('purchases.id','items.id', 'item_purchases.id');

        $datatable = DataTables::eloquent($purchase)
            ->editColumn('id', function ($purchase) {
                return encryptString($purchase->id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function form()
    {
        $data['web'] = [
            'title' => 'Form ' . $this->title,
            'page' => $this->page
        ];

        return view($this->folder . 'form', $data);
    }

   function draft()
    {
    $draft = Purchase::select('date', 'status')
        ->where('status', 'draft')
        ->where('user_id', Auth::user()->id)
        ->first();

    if ($draft) {
        $response['status'] = 1;
        $response['draft'] = $draft;
    } else {
        $response['status'] = 0;
    }

    return response()->json($response);
    }

    function saveDraft(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $data = $request->all();
        $data['status'] = 'draft';
       

        try {
            Purchase::updateOrCreate(
                ['user_id' => Auth::user()->id, 'status' => 'draft'], // Kondisi pencarian
                $data
            );

            $response['status'] = 1;
            $response['msg'] = "Berhasil menyimpan data !!";
        } catch (\Exception $e) {
            $response['status'] = 0;
            $response['msg'] = "Gagal menyimpan data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function cartDatatable()
    {
        $cart = CartPurchase::select('cart_purchases.id', 'cart_purchases.item_id', 'qty', 'price', 'item_name', 'image', 'brand', 'category_name')
            ->join('items', 'cart_purchases.item_id', '=', 'items.id')
            ->leftJoin('item_categories', function ($join) {
                $join->on('item_categories.id', '=', 'items.category_id')
                    ->whereNull('item_categories.deleted_at');
            })
            ->where('user_id', Auth::user()->id)
            ->latest('cart_purchases.created_at');

        $datatable = DataTables::eloquent($cart)
            ->editColumn('id', function ($cart) {
                return encryptString($cart->id);
            })
            ->editColumn('item_id', function ($cart) {
                return encryptString($cart->item_id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function addCart(Request $request)
    {
        $item_id = decryptString($request->item_id);
        try {
            $data = Item::findOrFail($item_id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            $cek = CartPurchase::where('user_id', Auth::user()->id)
          
                ->where('item_id', $item_id)
                ->first();

            if ($cek) {
                CartPurchase::where('user_id', Auth::user()->id)
                    ->where('item_id', $item_id)
                    ->increment('qty', 1);
            } else {
                $dataInput['item_id'] = $item_id;
                $dataInput['qty'] = 1;
                $dataInput['price'] = $data->capital_price;
                $dataInput['user_id'] = Auth::user()->id;
                CartPurchase::create($dataInput);
            }

            $response['status'] = 1;
            $response['msg'] = "Berhasil menambahkan data !!";
        } catch (\Exception $e) {
            $response['status'] = 0;
            $response['msg'] = "Gagal menambahkan data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function editCartQty(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = CartPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            CartPurchase::find($id)->update(['qty' => $request->qty]);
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

    function editCartPrice(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = CartPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            CartPurchase::find($id)->update(['price' => $request->price]);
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

    function deleteCart(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = CartPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            CartPurchase::find($id)->delete();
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


    function submitPurchase(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $data = $request->all();
       // $data['status'] = 'submit';
        try {
            DB::beginTransaction();
          //  $purchase = Purchase::updateOrCreate(
            //    ['user_id' => Auth::user()->id, 'status' => 'draft'],
              //  $data
            //);
            $purchase = Purchase::create($data + [
                'user_id' => Auth::user()->id
            ]);

            $cart = CartPurchase::where('user_id', Auth::user()->id)
                ->get();
           // if (count($cart) == 0) {
             //   $response['status'] = 0;
               // $response['msg'] = "Anda belum menambahkan barang !!";
               // return response()->json($response);
            //}
            if($cart->isEmpty()) {
                return response()->json([
                    'status' =>0,
                    'msg' =>"Anda belum menambahkan barang !!"
                ]);
            }
           // foreach ($cart as $row) {
             //   $to_item_purchase['purchase_id'] = $purchase->id;
               // $to_item_purchase['item_id'] = $row->item_id;
                //$to_item_purchase['qty'] = $row->qty;
                //$to_item_purchase['price'] = $row->price;
                //$to_item_purchase['user_id'] = $row->user_id;

             //   ItemPurchase::create($to_item_purchase);
               // Item::where('id', $row->item_id)->increment('stock', $row->qty);
                //CartPurchase::find($row->id)->delete();
            //}

            foreach ($cart as $row) {
                ItemPurchase::create([
                    'purchase_id' => $purchase->id,
                    'item_id'     => $row->item_id,
                    'qty'         =>$row->qty,
                    'price'       =>$row->price,
                    'user_id'     =>$row->user_id,
                ]);
            

            //Tambah Stok
            Item::where('id', $row->item_id)->increment('stock', $row->qty);

            //hapus data keranjang
            $row->delete();
            }
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = "Berhasil submit pembelian !!";
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = "Gagal submit pembelian !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    public function edit($id)
    {
        $id = decryptString($id);
        try {
            $data['purchase'] = Purchase::select('purchases.id', 'date', 'status')->findOrFail($id);
        } catch (\Throwable $th) {
            abort(404);
        }

        $data['web'] = [
            'title' => 'Edit ' . $this->title,
            'page' => $this->page
        ];

        return view($this->folder . 'edit', $data);
    }

    public function detail($id)
    {
        $id = decryptString($id);
        try {
            $data['purchase'] = Purchase::select('purchases.id',  'date')->findOrFail($id);
        } catch (\Throwable $th) {
            abort(404);
        }

        $data['web'] = [
            'title' => 'Edit ' . $this->title,
            'page' => $this->page
        ];
        return view($this->folder . 'detail', $data);
    }

    public function itemDatatable(Request $request, $id)
    {
        $item = ItemPurchase::select('item_purchases.id', 'item_id', 'qty', 'price', 'items.item_name', 'items.brand')
            ->join('items', 'item_purchases.item_id', '=', 'items.id')
            ->where('purchase_id', decryptString($id));
        $datatable = DataTables::eloquent($item)
            ->editColumn('id', function ($item) {
                return encryptString($item->id);
            })
            ->editColumn('item_id', function ($item) {
                return encryptString($item->item_id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function addItem(Request $request, $id)
    {
        $id = decryptString($id);
        $item_id = decryptString($request->item_id);
        try {
            $data = Item::findOrFail($item_id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            $cek = ItemPurchase::where('purchase_id', $id)
                ->where('item_id', $item_id)
                ->first();

            if ($cek) {
                ItemPurchase::where('user_id', Auth::user()->id)
                    ->where('item_id', $item_id)
                    ->increment('qty', 1);
            } else {
                $dataInput['purchase_id'] = $id;
                $dataInput['item_id'] = $item_id;
                $dataInput['qty'] = 1;
                $dataInput['price'] = $data->capital_price;
                $dataInput['user_id'] = Auth::user()->id;
                ItemPurchase::create($dataInput);
            }

            Item::where('id', $item_id)->increment('stock', 1);
            DB::commit();
            $response['status'] = 1;
            $response['msg'] = "Berhasil menambahkan data !!";
        } catch (\Exception $e) {
            DB::rollBack();
            $response['status'] = 0;
            $response['msg'] = "Gagal menambahkan data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    public function editItemQty(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = ItemPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            ItemPurchase::find($id)->update(['qty' => $request->new_qty]);
            $margin = $request->new_qty - $request->old_qty;
            Item::where('id', $data['item_id'])->increment('stock', $margin);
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

    public function editItemPrice(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = ItemPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            ItemPurchase::find($id)->update(['price' => $request->price]);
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

    public function deleteItem($id)
    {
        $id = decryptString($id);
        try {
            $data = ItemPurchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            Item::where('id', $data->item_id)->decrement('stock', $data->qty);
            ItemPurchase::find($id)->delete();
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

    function editData(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = Purchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }
        $request->validate([
            'date' => 'required|date',
        ]);

        $data = $request->all();
       

        try {
            DB::beginTransaction();
            Purchase::find($id)->update($data);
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

    // remove purchase
    function deleteData($id)
    {
        $id = decryptString($id);
        try {
            $data = Purchase::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }


        try {
            DB::beginTransaction();
            $cart = ItemPurchase::where('purchase_id', $id)
                ->get();
            foreach ($cart as $row) {
                Item::where('id', $row->item_id)->decrement('stock', $row->qty);
                ItemPurchase::find($row->id)->delete();
            }
            Purchase::find($id)->delete();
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
