<?php

namespace App\Http\Controllers;

use App\Models\buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allBuku = Buku::all();
        return view('buku.index', compact('allBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.create', compact('penerbit', 'kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
       $validatedData = $request->validate([
        'judul' => 'required|max:255',
        'pengarang' => 'required|max:200',
        'tahun_terbit' => 'required|integer:4',
        'kategori_id' => 'required',
        'penerbit_id' => 'required',
        ]);
        //
        Buku::create($validatedData);
        //
        return redirect()->route('buku.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        //
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        //
        $penerbit = Penerbit::all();
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'penerbit', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        //
        $validatedData = $request->validate([
            'judul' => 'required|max:255',
            'pengarang' => 'required|max:200',
            'tahun_terbit' => 'required|integer:4',
            'kategori_id' => 'required',
            'penerbit_id' => 'required',
        ]);
        //
        $buku->update($validatedData);
        //
        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        //
        $buku->delete();
        //
        return redirect()->route('buku.index');
    }
}
