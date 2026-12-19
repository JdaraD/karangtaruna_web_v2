<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\colorAdmin;
use Illuminate\Http\Request;

class colorAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $validatedData = $request->validate([
            'warna_header' => 'required|string',
            'warna_sidebar' => 'required|string',
            'warna_main' => 'required|string',
        ]);

        try {
            $colorAdmin = colorAdmin::firstOrNew(['id' => 1]);
            $colorAdmin->is_active = true;
            $colorAdmin->warna_header = $request->warna_header;
            $colorAdmin->warna_sidebar = $request->warna_sidebar;
            $colorAdmin->warna_main = $request->warna_main;
            $colorAdmin->save();
    
            return redirect()->route('admin.settings')->with('success', 'Data Berhasil Disimpan!');
        } catch (\Throwable $th) {
            return redirect()->route('admin.settings')->with('gagal', 'Data Gagal Disimpan!' );
        }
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
