<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MechanicController extends Controller
{
    protected $folder = 'area.mechanic.';
    protected $page = 'mechanic';
    protected $title = 'Mekanik';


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
        $mechanic = Mechanic::select('id', 'mechanic_name', 'salary');
        if (!$request->has('order')) {
            $mechanic->orderBy('created_at', 'DESC');
        }
        $datatable = DataTables::eloquent($mechanic)
            ->editColumn('id', function ($mechanic) {
                return encryptString($mechanic->id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function list(Request $request)
    {
        $searchTerm = $request->input('term');
        $mechanic = Mechanic::select('id', 'mechanic_name as text')
            ->where('mechanic_name', 'like', '%' . $searchTerm . '%')
            ->latest()
            ->get();
        $mechanic->transform(function ($mechanic) {
            $mechanic->id = encryptString($mechanic->id);
            return $mechanic;
        });
        $response['mechanic'] = $mechanic;

        return $response;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try {
            $data = Mechanic::select('mechanic_name', 'salary')->findOrFail($id);
            $response['status'] = 1;
            $response['msg'] = "Data ditemukan";
            $response['mechanic'] = $data;
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
        }

        return response()->json($response);
    }

    function create(Request $request)
    {
        $request->validate([
            'mechanic_name' => 'required',
            'salary' => 'required|numeric',
        ]);

        $data = $request->all();
       

        try {
            DB::beginTransaction();
            Mechanic::create($data);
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
            $data = Mechanic::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        $request->validate([
            'mechanic_name' => 'required',
            'salary'=>'required',
        ]);

        $data = $request->except('id');
        try {
            DB::beginTransaction();
            Mechanic::find($id)->update($data);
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
            $data = Mechanic::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            Mechanic::find($id)->delete($data);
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
