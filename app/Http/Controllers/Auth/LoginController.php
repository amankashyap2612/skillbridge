<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
     

    use AuthenticatesUsers;

     
    protected $redirectTo = '/admin/dashboard';

    
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function redirectTo()
    { 
        $user = auth()->user(); 
        $role = $user->getRoleNames()->first(); 

        if ($user == null) {
            Auth::logout();
        } else {
            if ($user->hasRole('admin')) { 
                return '/admin/dashboard';
            }
            else if($user->hasRole('user'))
            {
                return '/';
            }
            else if($user->hasRole('teacher'))
            {
                return '/teacher/dashboard';
            }
            else {
                return '/admin/dashboard';
            }
        }
    }
}


?>
