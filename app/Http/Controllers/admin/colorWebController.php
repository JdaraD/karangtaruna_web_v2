<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\colorWeb;
use Illuminate\Http\Request;

class colorWebController extends Controller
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
        $request->validate([
            'warna_header' => 'required|string',
            'warna_runningText' => 'required|string',
            'warna_footer' => 'required|string',
        ]);

        try {
            $colorWeb = colorWeb::firstOrNew(['id' => 1]);
            $colorWeb->is_active = true;
            $colorWeb->warna_header = $request->warna_header;
            $colorWeb->warna_runningText = $request->warna_runningText;
            $colorWeb->warna_footer = $request->warna_footer;
            $colorWeb->save();

            return redirect()->back()->with('success', 'Tema Frontend Berhasil Diupdate!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('gagal', 'Tema Frontend Gagal Diupdate!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
