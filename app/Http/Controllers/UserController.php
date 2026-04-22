<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginregisterRequest;
use App\Models\Department;
use App\Models\Designation;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use App\Models\Attendance;

use function Symfony\Component\Clock\now;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function dashbord()
    {   
        $user = Auth::user();

        $startMonth = now()->StartOfMonth();
        $endMonth = now()->endOfMonth();

        $moth_attendace = Attendance::where('user_id',auth()->id()->whereBetween('date',[$startMonth,$endMonth]));

        $monthAttendance = Attendance::where('usre_id',auth()->id())
        ->where
        ;
        
        $todayAttendance = Attendance::where('user_id',Auth::id())->where('date',date('Y-m-d'))->first();

        return view('user.dashbord',compact('user','todayAttendance','moth_attendace'));
    }
    public function index(Request $request)
    {
        // abort_if(!Auth::user()->can('user.index'), 403);

        //search 
        $search = $request->search;

        //Total Employee Count
        $totalemploy = User::where('status','1')->get();



        //Total Department 
        $totalDepartment = Department::count();

        //Total User
        $totaluser = User::count();

        //Relation with Roles And Employees Table
        $users = User::with('roles')
            ->where('first_name', 'Like', "%{$search}%")
            ->orWhere('last_name', 'Like', "%{$search}%")->get();


        return view('user.index', compact('users', 'totaluser','totalemploy','totalDepartment'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!Auth::user()->can('user.create'), 403);
        //departments
        $departments = Department::where('status', '1')->get();

        //designation
        $designations =  Designation::where('status', '1')->get();

        $roles = Role::all();
        return view('user.create', compact('departments', 'designations', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(loginregisterRequest $request)
    {
        abort_if(!Auth::user()->can('user.store'),403);
       
       
        $profile = null;
        if ($request->hasFile('profile')) {
            $profile = $request->file('profile')->store('/image', 'public');
        }

       $users =  User::Create([   
            'profile' => $profile,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => $request->password,
        
            'dob' => $request->dob,
            'marital_status' => $request->marital_status,
            'phone' => $request->phone,
            'address' => $request->address,
            'joining_date' => $request->joining_date,
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'status' => $request->status,
        ]);
        $role = Role::findById($request->role_id);
        $users->assignRole($role);


        return redirect()->route('user.index')->with('success', 'User Create successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort_if(!Auth::user()->can('user.show'), 403); 

        if(!Auth::user()->HasRole('admin')){
            $user = Auth::user();
        }else{
            $user = User::find($id);
        }
        return view('user.profile', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // abort_if(!auth::user()->can('user.edit'), 403);

        $user = User::with('roles')->find($id);

        $departments = Department::where('status', '1')->get();
        $designations = Designation::where('status', '1')->get();
        $roles = Role::all();
        return view('user.edit', compact('user', 'departments', 'designations', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request  $request, string $id)
    {
        //validation
        // abort_if(!Auth::user()->can('user.update'),403);
        $request->validate([
            "first_name" => "required",
            "last_name" => "required",
            "email" => "required|email|unique:users,email," . $id,
            'password' => "nullable|min:8|confirmed",
        ]);

          $user = User::with('roles')->find($id);
            $role = Role::findById($request->role_id);

          
            if ($request->hasFile('profile')) {
                $profile = $request->file('profile')->store('/image', 'public');
            } else{
                $profile = $user->profile;
            }

           $user->update([   
            'profile' => $profile,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
           
            'dob' => $request->dob,
            'marital_status' => $request->marital_status,
            'phone' => $request->phone,
            'address' => $request->address,
            'joining_date' => $request->joining_date,
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'status' => $request->status,
        ]);
    
        $user->syncRoles($role);
        return redirect()->route('user.index')->with('success', 'Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort_if(!Auth::user()->can('user.destroy'),403);
        $user = User::find($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', "Deleted Successfully");
    }

    public function sendMail(Request $request)
    {
        // abort_if(!Auth::user()->can('email.send'),403);
        $user = User::find($request->user_id);

        Mail::send(
            'Email.sendmail',
            [
                'mailmessage' => $request->mailmessage,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
            ],
            function ($message) use ($user, $request) {
                $message->to($user->email)
                    ->subject($request->subject);
            }
        );
        return redirect()->back()->with('success', 'Send Mail to ' . $user->first_name . $user->last_name);
    }
}
