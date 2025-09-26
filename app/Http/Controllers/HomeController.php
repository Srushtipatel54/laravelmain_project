<?php

namespace App\Http\Controllers;

use App\Repositories\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user =  Auth::user()->id;

        $temp = User::with('roles')->find($user);
//        dd($temp->roles[0]->name);
        if($temp->roles[0]->name == 'super_admin')
        {
            return redirect('admin/users');
        }
        if($temp->roles[0]->name == 'manager')
        {
            return redirect('admin/users');
        }
        return view('home');
    }
}
