<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort_if(!Auth::user()->can('role.index'),403);
        $roles = Role::withCount('users')->get();
        $permissions = Permission::all();
        return view('admin.role.index',compact('roles','permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!Auth::user()->can('role.create'),403);
        $permissions = Permission::all();
        return view('admin.role.create',compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_if(!Auth::user()->can('role.store'),403);
        $request->validate([
            
            'name' => 'required|string|max:225|unique:roles,name',
        ]);
        $role = new Role();
        $role->name = $request->name;
        $role->guard_name = 'web';
        $role->save();
        $permissions = $request->permissions;     
        $role->syncPermissions($permissions);

        return redirect()->route('role.index')->with('success','Roles Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort_if(!Auth::user()->can('role.edit'),403);
        $role = Role::findById($id);
        $permissions = Permission::all();
        $rolepermissions = $role->permissions->pluck('name')->toArray();
        return view('admin.role.edit',compact('role','permissions','rolepermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort_if(!Auth::user()->can('role.update'),403);
       $request->validate([
        'name' => 'required|unique:roles,name,' . $id
        
       ]);
        $role =  Role::findById($id);
        $role->name = $request->name;
        $role->save();

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('role.index')->with('success','Role Update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort_if(!Auth::user()->can('role.destroy'),403);
        $role = Role::findById($id);
        $role->delete();
        return redirect()->route('role.index')->with('success' , "Role Deleted successfully");
    }
}
