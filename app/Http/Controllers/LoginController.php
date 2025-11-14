<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Session::has('user')) {
            return redirect()->route('beranda.index');
        }
        return view('login');
    }

    public function actionLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Cek di tabel admins
        $admin = DB::table('admins')->where('username', $username)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            Session::put('user', $admin);
            Session::put('role', 'admin');
            return redirect()->route('beranda.index')->with('success', 'Log in as admin has been succesed!');
        }

        // Cek di tabel sellers
        $seller = DB::table('sellers')->where('username', $username)->first();
        if ($seller && Hash::check($password, $seller->password)) {
            Session::put('user', $seller);
            Session::put('role', 'seller');
            return redirect()->route('beranda.index')->with('success', 'Log in as seller has been succesed!');
        }

        // Cek di tabel buyers
        $buyer = DB::table('buyers')->where('username', $username)->first();
        if ($buyer && Hash::check($password, $buyer->password)) {
            Session::put('user', $buyer);
            Session::put('role', 'buyer');
            return redirect()->route('beranda.index')->with('success', 'Log in as buyer has been succesed!');
        }

        // Jika tidak ada yang cocok
        return back()->with('error', 'Username or password id wrong!');
    }

    public function actionLogout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'Logout succesed');
    }
}
