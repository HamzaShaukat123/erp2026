<?php

namespace App\Http\Controllers;

use App\Models\modules;
use App\Models\roles;
use App\Models\role_access;
use App\Models\user_roles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserRoleController extends Controller
{
    // form field => database column
    private const PERMISSIONS = [
        'create' => 'add',
        'view' => 'view',
        'update' => 'edit',
        'delete' => 'delete',
        'att_add' => 'att_add',
        'att_delete' => 'att_delete',
        'print' => 'print',
        'report' => 'report',
    ];

    public function index(){

        $roles = roles::leftJoin('user_roles', 'user_roles.role_id', '=', 'roles.id')
        ->select('roles.id','roles.name','roles.shortcode', DB::raw('COUNT(user_roles.user_id) as user_count'))
        ->groupBy('roles.id','roles.name','roles.shortcode')
        ->get();

        return view('users.roles',compact('roles'));
    }

    public function create(){
        $modules = modules::get();
        $modulesCount = count($modules); // Count the length of the array

        return view('users.create-role',compact('modules','modulesCount'));
    }

    public function store(Request $request)
    {
        $this->validateRole($request);

        // Role aur permissions ek saath save hon, warna kuch bhi na ho
        DB::transaction(function () use ($request) {
            $role = new roles();
            $role->name = $request->role_name;
            $role->shortcode = $request->shortcode;
            $role->created_by = session('user_id');
            $role->save();

            $this->saveAccess($request, $role->id);
        });

        return redirect()->route('all-roles');
    }

    public function edit($id){

        $role = roles::findOrFail($id);

        // modules se start karo taake naye modules bhi edit page par nazar aayen
        $role_access = modules::leftJoin('role_access', function ($join) use ($role) {
                $join->on('role_access.module_id', '=', 'modules.id')
                    ->where('role_access.role_id', '=', $role->id);
            })
            ->select('role_access.*', 'modules.id as module_id', 'modules.name as module_name')
            ->orderBy('modules.id')
            ->get();

        $count = count($role_access);

        return view('users.edit-role',compact('role','role_access','count'));
    }

    public function update(Request $request)
    {
        $request->validate(['role_id' => 'required|exists:roles,id']);
        $this->validateRole($request);

        // Error aaye to purani permissions delete na hon
        DB::transaction(function () use ($request) {
            roles::where('id', $request->role_id)->update([
                'name' => $request->role_name,
                'shortcode' => $request->shortcode,
                'updated_by' => session('user_id'),
            ]);

            role_access::where('role_id', $request->role_id)->delete();

            $this->saveAccess($request, $request->role_id);
        });

        return redirect()->route('all-roles');
    }

    private function validateRole(Request $request)
    {
        $request->validate([
            'role_name' => 'required|string|max:255',
            'shortcode' => 'nullable|string|max:255',
            'module' => 'required|array',
            'module.*' => 'required|exists:modules,id',
        ]);
    }

    private function saveAccess(Request $request, $roleId)
    {
        // Form jo modules bheje un par loop, IDs mein gap ho to bhi chalega
        foreach ($request->module as $key => $moduleId) {
            $role_access = new role_access();
            $role_access->created_by = session('user_id');
            $role_access->role_id = $roleId;
            $role_access->module_id = $moduleId;

            foreach (self::PERMISSIONS as $field => $column) {
                $role_access->$column = $request->input("$field.$key") === 'on' ? 1 : 0;
            }

            $role_access->save();
        }
    }
}