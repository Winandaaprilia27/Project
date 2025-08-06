<?php

namespace App\Http\Controllers;

use App\Models\Pembina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PembinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembinas = Pembina::all();
        return view('pembina.index', compact('pembinas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pembina.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pembina,email',
            'password' => 'required|string|min:6',
        ]);

        Pembina::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pembina = Pembina::findOrFail($id);
        return view('pembina.edit', compact('pembina'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pembina = Pembina::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pembina,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $pembina->nama = $request->nama;
        $pembina->email = $request->email;

        if ($request->filled('password')) {
            $pembina->password = Hash::make($request->password);
        }

        $pembina->save();

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pembina = Pembina::findOrFail($id);
        $pembina->delete();

        return redirect()->route('pembina.index')->with('success', 'Data pembina berhasil dihapus.');
    }
}
