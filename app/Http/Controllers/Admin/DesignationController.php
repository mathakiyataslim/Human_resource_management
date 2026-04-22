<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(!Auth::user()->can('designation.index'),403);
        $search = $request->search;
        $designations = Designation::where('name', "LIKE", "%{$search}%")->orwhereHas('department', function($q) use ($search){
            $q->where('name',"like", "%{$search}%");
        })->get();



        $departments = Department::where('status','1')->get();
       
        return view('admin.designation.index',compact('designations','departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // abort_if(!Auth::user()->can('designation.create'),403);

        $departments = Department::where('status','1')->get();

        return view('admin.designation.create',compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // abort_if(!Auth::user()->can('designation.store'),403);

        $request->validate([
            'name' => 'required',
            'department_id' => 'required',
            'status' => 'required'
        ]);

       $designation = Designation::create($request->all());
       return redirect()->route('designation.index')->with('success','Designation Created Successfully');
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
        // abort_if(!Auth::user()->can('designation.edit'),403);

        $departments = Department::where('status','1')->get();
        $designation = Designation::find($id);
        return view('admin.designation.edit',compact('designation','departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // abort_if(!Auth::user()->can('designation.update'),403);

        $request->validate([
            'name' => 'required',
            'department_id' => 'required',
            'status' => 'required' 
        ]);
        $departments = Department::where('status','1')->get();
        $designation = Designation::find($id);
        $designation->name = $request->name;
        $designation->department_id = $request->department_id;
        $designation->status = (int)$request->status;
        $designation->update();
        return redirect()->route('designation.index')->with('success','Designation Updated Successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // abort_if(!Auth::user()->can('designation.destroy'),403);
        
        $designation = Designation::find($id);
        $designation->delete();
         return redirect()->back()->with('success',"Designation Deleted Successfully");
        
    }
}
