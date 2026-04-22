<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(!Auth::user()->can('department.index'),403);
        $search = $request->search;
        $departments = Department::when($search, function($query) use ($search){
          return  $query->where('name' , "Like" , "%{$search}%");
        })->get();
        return view('admin.department.index',compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!Auth::user()->can('department.create'),403);
        return view('admin.department.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // abort_if(!Auth::user()->can('department.store'),403);
        $request->validate([
            'name' => "required|unique:departments,name",
            'status' => "required",
        ]);

        $department  = new Department();
        $department->name = $request->name;
        $department->status = $request->status;
        $department->save();
        return redirect()->route('department.index')->with('success',"Department Created Successfully");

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
        abort_if(!Auth::user()->can('department.edit'),403);
        $department = Department::find($id);
        return view('admin.department.edit',compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort_if(!Auth::user()->can('department.update'),403);
        $department = Department::find($id);
        $request->validate([
            'name' => "required|unique:departments,name,{$department->id}",
            'status' => "required",
        ]);

        $department->name = $request->name;
        $department->status = $request->status;
        $department->save();
        return redirect()->route('department.index')->with('success',"Department Updated Succcessfully ");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort_if(!Auth::user()->can('user.destroy'),403);
        $department = Department::find($id);
        $department->delete();
        return redirect()->back()->with('success',"Department Deleted Successfully");
    }
}
