<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User1;

class UserController extends Controller
{
    public function showregisterform()
    {
        return View('user.register');
    }

    public function register(Request $request)
    {
       $validateddata=$request->validate([
        'name'=>'required|string|max:20|min:3',
        'email'=>'required|email|unique:users1,email',
        'password'=>'required|min:6'
       ]);

       $validateddata['password']=Hash::make($validateddata['password']);

       User1::Create($validateddata);
       return redirect()->route('showlogin')->with('success',"User Registered");
    }

    public function showloginform()
    {
        return View('user.login');
    }



    
   

    public function login(Request $request)
{
    $request->validate([
        'email'=>'required',
        'password'=>'required'
    ]);

    $user = User1::where('email',$request->email)->first();

    if ($user) {
        $ok = false;

        if ($user->role === 'Student') {
            $ok = Hash::check($request->password, $user->password);
        } else {
            $ok = $request->password === $user->password;
        }

        if ($ok) {
            Session::put('user_id',$user->id);
            Session::put('role',$user->role);
            Session::put('name',$user->name);

            if ($user->role === "Teacher") {
                return redirect('/teacher/dashboard')->with('success',"Login Successfully");
            }

            return redirect('/student/dashboard')->with('success',"Login Successfully");
        }
    }

    return redirect()->back()->withErrors(['email'=>'Invalid Email or Password']);
}


    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login')->with('success',"Logout Successfully");
    }
}
