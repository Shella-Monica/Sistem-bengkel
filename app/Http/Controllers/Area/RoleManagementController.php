<?php

namespace App\Http\Controllers\Area;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\Menu;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleManagementController extends Controller
{

    protected $folder = 'area.role-management.';
    protected $page = 'role_management';
    protected $title = 'Role Management';

    function index()
    {
        $data['web'] = [
            'title' => $this->title,
            'page' => $this->page
        ];

        $data['role'] = Role::with('permissions')->where('id', '!=', '23')->get();
        $data['permissions'] = Permission::orderBy('group', 'ASC')->get();

        return view($this->folder . 'index', $data);
    }

    public function create(Request $request)
    {
        Log::info('Request data:', $request->all());

        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        try {
            DB::beginTransaction();
            $role = Role::create(['name' => $request->name]);
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil menambahkan data';
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error syncing permissions:', ['error' => $e->getMessage()]);

            $response['status'] = 0;
            $response['msg'] = "Gagal menambahkan data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }

    public function update(Request $request, $id)
    {
        Log::info('Request data:', $request->all());

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        try {
            DB::beginTransaction();
            $role = Role::findOrFail($id);
            $role->name = $request->name;
            $role->save();
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);

            DB::commit();

            $response['status'] = 1;
            $response['msg'] = 'Berhasil mengupdate data';
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error updating role:', ['error' => $e->getMessage()]);

            $response['status'] = 0;
            $response['msg'] = "Gagal mengupdate data !!";
            $response['error'] = $e->getMessage();
        }

        return response()->json($response);
    }
}
