<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        return view('auth.user_login');
    }



   public function user_register(Request $request)
    { 
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|digits_between:10,12',
            'password' => 'required|min:8',
        ]);

        DB::beginTransaction();

        try {
            $user = new User();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->password = Hash::make($request->password);
            $user->temp_password = $request->password;
            $user->save();
            $user->assignRole('user');
            DB::commit();
           return redirect('/')->with('success', 'Registration successful! Please login.');
        } catch (\Exception $e) {

            DB::rollBack();
            \Log::error($e->getMessage());

            return redirect()->back()
                ->with('error', 'Something went wrong.')
                ->withInput();
        }
    }

}
