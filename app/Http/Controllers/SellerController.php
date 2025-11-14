<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Session;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $seller = Seller::all();
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
         if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }

        return view('seller.index', compact('seller'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }
     if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
        
        return view('seller.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'=> 'required|max:20',
            'no_telp' => 'required|max:20',
            'password' => 'required|max:20'

        ]);

        Seller::Create([
            'username' => $request->username,
            'no_telp' => $request->no_telp,
            'password' => bcrypt($request->password)
        ]);

        return redirect()->route('seller.index')->with('success', 'Success adding account!');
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
        $seller = Seller::findOrFail($id);
         if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }
         if (!session()->has('user') || session('role') !== 'admin') {
        return redirect()->route('dashboard.index')
            ->with('error', 'Only admins can use this!.');
    }
    return view('Seller.edit', compact('seller'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'username'=> 'required|max:20',
            'no_telp' => 'required|max:20',
            'password' => 'required|max:20'
        ]);

       $seller = Seller::findOrFail($id);
       $seller->update([
             'username' => $request->username,
            'no_telp' => $request->no_telp,
            'password' => bcrypt($request->password)


        ]);


        return redirect()->route('seller.index')->with('success', 'Success updating account!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $seller = Seller::findOrFail($id);
       $seller->delete();
        return redirect()->route('seller.index')->with('success', 'Success deleting account!');
    }
}
