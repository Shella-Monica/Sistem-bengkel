<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    protected $folder = 'area.service.';
    protected $page = 'service';
    protected $title = 'Data Jasa';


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
        $service = Service::select('services.id', 'category_id', 'service_name', 'price', 'category_name')
            ->leftJoin('service_categories', 'services.category_id', '=', 'service_categories.id')
            ->whereNull('service_categories.deleted_at');
        if ($request->has('category_id_filter') && $request->category_id_filter != '') {
            $service->where('category_id', decryptString($request->category_id_filter));
        }
        if (!$request->has('order')) {
            $service->orderBy('services.created_at', 'DESC');
        }
        if ($request->has('service_filter') && $request->service_filter != '') {
            $service->where('service_name', 'like', '%' . $request->service_filter . '%')->orWhere('price', 'like', '%' . $request->service_filter . '%');
        }
        $datatable = DataTables::eloquent($service)
            ->editColumn('id', function ($service) {
                return encryptString($service->id);
            })
            ->editColumn('category_id', function ($service) {
                if ($service->category_id != '') {
                    return encryptString($service->category_id);
                } else {
                    return null;
                }
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try {
            $data = Service::select('service_name', 'category_id',  'price', 'service_categories.category_name')
                ->leftJoin('service_categories', 'services.category_id', '=', 'service_categories.id')
                ->whereNull('service_categories.deleted_at')
                ->findOrFail($id);

            if ($data->category_id != null && $data->category_name != null) {
                $data->category_id = encryptString($data->category_id);
            }
            $response['status'] = 1;
            $response['msg'] = "Data ditemukan";
            $response['service'] = $data;
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
        }

        return response()->json($response);
    }

    function create(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'service_name' => 'required',
            'price' => 'required|numeric',
        ]);

        $data = $request->all();
        if ($request->has('category_id') && $request->category_id != '') {
            $data['category_id'] = decryptString($request->category_id);
        }

        try {
            DB::beginTransaction();
            Service::create($data);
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
            $data = Service::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        $request->validate([
            "category_id"=>'required',
            'service_name' => 'required',
            'price' => 'required|numeric',
        ]);

        $data = $request->except('id');
        if ($request->has('category_id') && $request->category_id != '') {
            $data['category_id'] = decryptString($request->category_id);
        }

        try {
            DB::beginTransaction();
            Service::find($id)->update($data);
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
            $data = service::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            service::find($id)->delete($data);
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
