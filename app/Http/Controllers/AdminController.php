<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Admin::all();
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
        if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }

        return view('admin.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
         if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'=> 'required|max:20',
            'password' => 'required|max:20'
        ]);

        Admin::Create([
            'username' => $request->username,
            'password' => bcrypt($request->password)
        ]);

        return redirect()->route('admin.index')->with('success', 'Success adding account!');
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
         $admin = Admin::findOrFail($id);
          if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
         if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }
         return view('admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'username'=> 'required|max:20',
            'password' => 'required|max:20'
        ]);

        $admin = Admin::findOrFail($id);
        $admin->update([
            'username' => $request->username,
            'password' => bcrypt($request->password)


        ]);


        return redirect()->route('admin.index')->with('success', 'Success updating account!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Success deleting account!');
    }
}
