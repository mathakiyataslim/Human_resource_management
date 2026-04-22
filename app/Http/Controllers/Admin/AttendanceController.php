<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

use function Symfony\Component\Clock\now;

class AttendanceController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.attendance.index', compact('users'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.attendance.create', compact('users'));
    }

    public function store(Request $request) {}

    public function Check_in(Request $request)
    {

        $today = date('Y-m-d');
        $attandance = Attendance::where('user_id', auth()->id())->where('date', $today)->first();

        if ($attandance) {
            return back()->with('error', 'Already Clocked In');
        }
        Attendance::create([
            'user_id' => auth()->id(),
            'date' => $today,
            'check_in' => now(),
            'status' => 'Present',
        ]);
        return redirect()->back()->with('success', "Clock In Successfully");
    }

    public function Check_out(Request $request)
    {

        $today = date('Y-m-d');
        $attandance = Attendance::where('user_id', Auth()->id())->where('date', $today)->first();

        if ($attandance && !$attandance->check_out) {

            $check_in = Carbon::parse($attandance->check_in);
            $check_out = Carbon::now();

            $total_minutes = $check_in->diffInMinutes($check_out);

            $status = 'present';

            if($check_in -> gt(Carbon::parse('09:30'))){
                $status = 'late';
            }
            elseif($total_minutes < 300){
                $status = "half_day";
            }
            elseif($total_minutes >= 430){
               
                $status = "present";
            }
            else{
                $status = "leave";
            }

                $attandance->update([
                    'check_out' => $check_out,
                    'total_minutes' => $total_minutes,
                    'status' =>$status, 
                ]);

    
        }

        return back()->with('success', 'Clock Out Successfully');
    }
}
