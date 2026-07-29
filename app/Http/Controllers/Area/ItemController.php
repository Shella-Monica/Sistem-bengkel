<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Tag;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    protected $folder = 'area.item.';
    protected $page = 'area.cashier';
    protected $title = 'Data Barang';

    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page,
        ];

        return view($this->folder . 'index', $data);
    }

     function statistics()
    {
        $response['all'] = Item::count();
        $response['empty_stock'] = Item::where('stock', '<=', 0)->count();
        return $response;
    }
   

    function datatable(Request $request)
    {
        $item = Item::select('items.id', 'category_id', 'item_categories.category_name', 'item_name', 'brand', 'stock', 'capital_price', 'selling_price',  'image')->leftJoin('item_categories', function ($join) {
            $join->on('item_categories.id', '=', 'items.category_id')->whereNull('item_categories.deleted_at');
        });

       if ($request->has('category_id_filter') && $request->category_id_filter != '') {
           $item->where('category_id', decryptString($request->category_id_filter));
        }
            //if ($request->has('stock_filter') && $request->stock_filter != '') {
              //  if ($request->stock_filter == 'empty') {
                //    $item->where('stock', '<=', 0);
                //} elseif ($request->stock_filter == 'low') {
                  //  $item->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
                //} elseif ($request->stock_filter == 'lots') {
                  //  $item->whereColumn('stock', '>', 'min_stock');
                //}
            //}
        if (!$request->has('order')) {
            $item->orderBy('items.created_at', 'DESC');
        }
        if ($request->has('item_name_filter') && $request->item_name_filter != '') {
            $item->where('item_name', 'like', '%' . $request->item_name_filter . '%');
        }
     
        $datatable = DataTables::eloquent($item)
            ->editColumn('id', function ($item) {
                return encryptString($item->id);
            })
            ->editColumn('category_id', function ($item) {
                if ($item->category_id != '') {
                    return encryptString($item->category_id);
                } else {
                    return null;
                }
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function datatablePaginateCashier(Request $request)
    {
        $item = Item::select('items.id', 'category_id', 'item_categories.category_name', 'item_name', 'brand', 'stock', 'capital_price', 'selling_price', 'image')->leftJoin('item_categories', function ($join) {
            $join->on('item_categories.id', '=', 'items.category_id')->whereNull('item_categories.deleted_at');
        });

        if ($request->has('category_id_filter') && $request->category_id_filter != '') {
            $item->where('category_id', decryptString($request->category_id_filter));
        }
        if ($request->has('stock_filter') && $request->stock_filter != '') {
            if ($request->stock_filter == 'empty') {
                $item->where('stock', 0);
            } elseif ($request->stock_filter == 'low') {
                $item->whereColumn('stock', '<=', 'min_stock');
            } elseif ($request->stock_filter == 'lots') {
                $item->whereColumn('stock', '>', 'min_stock');
            }
        }
        if (!$request->has('order')) {
            $item->orderBy('items.created_at', 'DESC');
        }
        if ($request->has('item_name_filter') && $request->item_name_filter != '') {
            $item->where('item_name', 'like', '%' . $request->item_name_filter . '%');
        }
     

        $page = $request->page ?? 1;
        $item->simplePaginate(15, ['*'], 'page', $page);

        $datatable = DataTables::eloquent($item)
            ->editColumn('id', function ($item) {
                return encryptString($item->id);
            })
            ->editColumn('category_id', function ($item) {
                if ($item->category_id != '') {
                    return encryptString($item->category_id);
                } else {
                    return null;
                }
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }


    function list(Request $request)
    {
        $searchTerm = $request->input('term');
        $item = Item::select('id', 'item_name as text')
            ->where('item_name', 'like', '%' . $searchTerm . '%')
            ->latest()
            ->get();
        $item->transform(function ($item) {
            $item->id = encryptString($item->id);
            return $item;
        });
        $response['item'] = $item;

        return $response;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try {
            $data = Item::select('category_id',  'item_categories.category_name', 'item_name', 'brand', 'stock', 'capital_price', 'selling_price')
                ->leftJoin('item_categories', function ($join) {
                    $join->on('item_categories.id', '=', 'items.category_id')->whereNull('item_categories.deleted_at');
                })
                ->where('items.id', $id)
                ->firstOrFail();


            if ($data->category_id != null && $data->category_name != null) {
                $data->category_id = encryptString($data->category_id);
            }
           
            $response['status'] = 1;
            $response['msg'] = 'Data ditemukan';
            $response['item'] = $data;
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
        }

        return response()->json($response);
    }

    function create(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'item_name' => 'required',
            'brand' => 'required',
            'stock' => 'required',
            'capital_price' => 'required',
            'selling_price' => 'required',
            'plate_number' => 'required',
            'image' => 'image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->all();
        $data['capital_price'] = str_replace(['.', ','], '', $data['capital_price']);
        $data['selling_price'] = str_replace(['.', ','], '', $data['selling_price']);

        if ($request->has('category_id') && !empty($request->category_id)) {
            $data['category_id'] = decryptString($request->category_id);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = 'img_' . date('YmdHis') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            try {
                $file->storeAs('item', $file_name, 'public');
                $data['image'] = 'storage/item/' . $file_name;
            } catch (\Exception $e) {
                $result['status'] = '0';
                $result['msg'] = 'Gagal mengupload gambar';
                return response()->json($result);
            }
        } else {
            $data['image'] = 'img/no-image.png';
        }
        

        try {
            DB::beginTransaction();
            Item::create($data);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menambahkan data';
        } catch (Exception $e) {
            DB::rollBack();

            $response['status'] = 0;
            $response['msg'] = 'Gagal menambahkan data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
        Log::info('Data untuk disimpan:', $data);

    }

    function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required',
            'item_name' => 'required',
            'brand' => 'required',
            'stock' => 'required',
            'capital_price' => 'required',
            'selling_price' => 'required',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $id = decryptString($id);
        try {
            $data = Item::findOrFail($id);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'msg' => 'Data tidak ditemukan !!',
            ]);
        }

        $data = $request->except('id');
        $data['capital_price'] = str_replace(['.', ','], '', $request->input('capital_price', 0));
        $data['selling_price'] = str_replace(['.', ','], '', $request->input('selling_price', 0));
     
        if ($request->has('category_id') && !empty($request->input('category_id'))) {
            $data['category_id'] = decryptString($request->input('category_id'));
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file_name = 'img_' . date('YmdHis') . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            try {
                $file->storeAs('item', $file_name, 'public');
                $data['image'] = 'storage/item/' . $file_name;
            } catch (\Exception $e) {
                return response()->json([
                    'status' => '0',
                    'msg' => 'Gagal mengupload gambar',
                ]);
            }
        }

        try {
            DB::beginTransaction();
            Item::find($id)->update($data);
            DB::commit();

            return response()->json([
                'status' => 1,
                'msg' => 'Berhasil perbarui data',
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg' => 'Gagal perbarui data !!',
                'error' => $e->getMessage(),
            ]);
        }
    }

    function delete($id)
    {
        $id = decryptString($id);
        try {
            $data = Item::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = 'Data tidak ditemukan !!';
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            Item::find($id)->delete($data);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menghapus data';
        } catch (Exception $e) {
            DB::rollBack();

            $response['status'] = 0;
            $response['msg'] = 'Gagal menghapus data !!';
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function convertTagsInput($input)
    {
        if (!empty($input)) {
            $tagsArray = json_decode($input, true);
            $tagValues = array_map(function ($tag) {
                return $tag['value'];
            }, $tagsArray);

            foreach ($tagValues as $tagValue) {
                $lowerTagValue = Str::lower($tagValue);
                $existingTag = Tag::whereRaw('LOWER(tag) = ?', [$lowerTagValue])->first();
                if (!$existingTag) {
                    Tag::create(['tag' => $tagValue]);
                }
            }

            $tagsString = implode(', ', $tagValues);
            return $tagsString;
        } else {
            return '';
        }
    }
}
