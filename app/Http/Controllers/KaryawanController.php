<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    
public function index(Request $request)
{
    $query = User::query();

    // Search
    if ($request->has('search') && $request->search != '') {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    // Filter by role
    if ($request->has('role') && $request->role != '') {
        $query->where('role', $request->role);
    }

    $user = $query->latest();

    return view('karyawan.dashboard', compact('user'));
}

public function create()
{
    return view('karyawan.create');
}
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:karyawan',
            'role' => 'required',
            'password'=> 'required|min:6',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric',
            'alamat' => 'nullable',
        ]);

        User::create($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Data karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:karyawan,email,' . $id,
            'password'=> 'required|min:6',
            'role' => 'required',
            'tanggal_masuk' => 'required|date',
            'gaji' => 'required|numeric',
            'alamat' => 'nullable',
        ]);

        $karyawan->update($request->all());
        return redirect()->route('admin.dashboard')->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy($id)
    {
       $karyawan = User::where('id', $id);
        $karyawan->delete();

        return redirect('/admin/dashboard')->with('success', 'Data karyawan berhasil dihapus');

    }
}