<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginregisterRequest;
use App\Mail\ForgetpasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Testing\Fluent\Concerns\Has;
use PDO;



class authController extends Controller
{
    public function register(){
        return view('auth.register');
    }

    public function registersave(loginregisterRequest $request){
       $user = new User();
       $user->first_name = $request->first_name;
       $user->last_name = $request->last_name;
       $user->email = $request->email;
       $user->password = Hash::make($request->password);
       $user->save();
       $user->assignRole('user');
       return redirect()->route('login')->with('success' , "Regter successfully");
    }
    public function login(){
        return view('auth.login');
    }
    public function loginsave(loginregisterRequest $request){

        $rememberme = $request->has('rememberMe');
       
        if(Auth::attempt($request->only('email','password'),$rememberme)){
    
            $user = Auth::user();
            if($user->hasRole('admin')){
                return redirect()->route('admin.dashbord')->with('success','Login Successfully');
            }
            else{
                return redirect()->route('user.dashbord')->with('success',"Login Successfully");
            }
        }
        else{
            return back()->withErrors('error',"Invalid Login credentials");
        }
        
    }
    public function logout(){
        $user = Auth::logout();
        return redirect()->route('login');

    }

    public function forget_password(){
        return view('auth.forget_password');
    }
    public function forget_password_save(Request $request){
            $user = User::where('email',$request->email)->first();

            if($user){
                  $token = Str::random(40);

                  DB::table('password_reset_tokens')->insert([
                    'email' => $request->email,
                    'token' => $token,
                    'created_at' => now(),
                  ]);
                  
                Mail::to($user->email)->send(new ForgetpasswordMail($token,$user->email));
                return redirect()->route('login')->with('success', "Mail Send Successfully");
            }
          return redirect()->back()->withErrors(['error' , "mail faild"]);
            
    }
    public function update_password($email , $token){
        return view('auth.update_password',compact('email' ,'token'));
    }



    public function update_password_save(Request $request){
        
    $resetpass = DB::table('password_reset_tokens')->where('token' , $request->token)->where('email',$request->email)->first();
    // dd($resetpass);
        if($resetpass){
            $user = User::where('email',$request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();
            Db::table('password_reset_tokens')->where('token' , $request->token )->where('email',$request->email);
            return redirect()->route('user.dashbord')->with('success','Password Change');
            
        }
        
    }
};