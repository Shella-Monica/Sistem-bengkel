<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserManagementController extends Controller
{

    protected $folder = 'area.user-management.';
    protected $page = 'user_management';
    protected $title = 'Data User';


    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        $data['role'] = Role::where('id', '!=', '23')->get();
        return view($this->folder . 'index', $data);
    }

    function datatable(Request $request)
    {
        $user = User::select('users.id', 'users.name', 'username',  'image', 'roles.name as role_name')
            ->join('roles', 'users.role', '=', 'roles.id')
            ->where('username', '!=', 'Root');
        if (!$request->has('order')) {
            $user->orderBy('users.created_at', 'DESC');
        }
        $datatable = DataTables::eloquent($user)
            ->editColumn('id', function ($user) {
                return encryptString($user->id);
            })
            ->addIndexColumn()
            ->make(true);

        return $datatable;
    }

    function detail($id)
    {
        $id = decryptString($id);
        try {
            $data = User::select('name', 'username', 'role')->findOrFail($id);
            $data->role = encryptString($data->role);
            $response['status'] = 1;
            $response['msg'] = "Data ditemukan";
            $response['user'] = $data;
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
        }

        return response()->json($response);
    }

    function create(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'role' => 'required',
            'password' => 'required|min:5'
        ]);

        $data = $request->all();
        $data['role'] = decryptString($data['role']);
        $data['image'] = 'img/user-default.png';

        try {
            DB::beginTransaction();
            User::create($data);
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
            $data = User::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $id . ',id',
            'role' => 'required',
        ]);

        $data = $request->except('id');
        $data['role'] = decryptString($data['role']);
        if ($request->has('password')) {
            if ($request->password) {
                $data['password'] = Hash::make(md5($request->password));
            } else {
                unset($data['password']);
            }
        }
        try {
            DB::beginTransaction();
            User::find($id)->update($data);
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
            $data = User::findOrFail($id);
        } catch (\Throwable $th) {
            $response['status'] = 0;
            $response['msg'] = "Data tidak ditemukan !!";
            return response()->json($response);
        }

        try {
            DB::beginTransaction();
            User::find($id)->delete($data);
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
