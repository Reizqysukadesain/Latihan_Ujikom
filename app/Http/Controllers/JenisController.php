<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Jenis;

class JenisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }

        $role = session('role');
        $userId = session('user')->id;

        if (!in_array($role, ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can access this!');
        }

        // Gunakan nama tabel dinamis
       $jenis = Jenis::all();
        return view('jenis.index', compact('jenis'));
    }

    public function create()
    {
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Please log in first');
        }

        $role = session('role');
        if (!in_array($role, ['admin', 'seller'])) {
            return redirect()->route('beranda.index')->with('error', 'Only admins and sellers can access this!');
        }

        return view('jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255'
        ]);

        $userId = session('user')->id;
        $tableName = "jenis_{$userId}";

        DB::table($tableName)->insert([
            'nama_jenis' => $request->nama_jenis,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('jenis.index')->with('success', 'Type has been added!');
    }

    public function edit($id)
    {
        $userId = session('user')->id;
        $tableName = "jenis_{$userId}";
        $jenis = DB::table($tableName)->where('id', $id)->first();

        if (!$jenis) {
            return redirect()->route('jenis.index')->with('error', 'Type not found!');
        }

        return view('jenis.edit', compact('jenis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255'
        ]);

        $userId = session('user')->id;
        $tableName = "jenis_{$userId}";

        DB::table($tableName)->where('id', $id)->update([
            'nama_jenis' => $request->nama_jenis,
            'updated_at' => now()
        ]);

        return redirect()->route('jenis.index')->with('success', 'Type has been updated!');
    }

    public function destroy($id)
    {
        $userId = session('user')->id;
        $tableName = "jenis_{$userId}";

        DB::table($tableName)->where('id', $id)->delete();
        return redirect()->route('jenis.index')->with('success', 'Type has been deleted!');
    }
}
