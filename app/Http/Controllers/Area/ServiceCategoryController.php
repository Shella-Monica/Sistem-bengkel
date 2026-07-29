<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ServiceCategoryController extends Controller
{
    protected $folder = 'area.service-category.';
    protected $page = 'service_category';
    protected $title = 'Kategori Jasa';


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
        $category = ServiceCategory::select('id', 'category_name');
        if (!$request->has('order')) {
            $category->orderBy('created_at', 'DESC');
        }
        $datatable = DataTables::eloquent($category)
            ->editColumn('id', function ($category) {
                return encryptString($category->id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function list(Request $request)
    {
        $searchTerm = $request->input('term');
        $category = ServiceCategory::select('id', 'category_name as text')
            ->where('category_name', 'like', '%' . $searchTerm . '%')
            ->latest()
            ->get();
        $category->transform(function ($category) {
            $category->id = encryptString($category->id);
            return $category;
        });
        $response['category'] = $category;

        return $response;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try {
            $data = ServiceCategory::select('category_name')->findOrFail($id);
            $response['status'] = 1;
            $response['msg'] = "Data ditemukan";
            $response['service_category'] = $data;
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
        }

        return response()->json($response);
    }

    function create(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
        ]);

        $data = $request->all();

        try {
            DB::beginTransaction();
            ServiceCategory::create($data);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menambahkan data';
        } catch (Exception $e) {
            DB::rollBack();

            $response['status'] = 0;
            $response['msg'] = "Gagal menambahkan data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function update(Request $request, $id)
    {
        $id = decryptString($id);
        try {
            $data = ServiceCategory::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        $request->validate([
            'category_name' => 'required',
        ]);

        $data = $request->except('id');
        try {
            DB::beginTransaction();
            ServiceCategory::find($id)->update($data);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil perbarui data';
        } catch (Exception $e) {
            DB::rollBack();

            $response['status'] = 0;
            $response['msg'] = "Gagal perbarui data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    function delete($id)
    {
        $id = decryptString($id);
        try {
            $data = ServiceCategory::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            ServiceCategory::find($id)->delete($data);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menghapus data';
        } catch (Exception $e) {
            DB::rollBack();

            $response['status'] = 0;
            $response['msg'] = "Gagal menghapus data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }
}
