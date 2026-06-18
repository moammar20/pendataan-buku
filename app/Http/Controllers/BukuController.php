<?php

namespace App\Http\Controllers;

use App\Models\Buku;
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
        $allbuku = Buku::all();
        return view('buku.index',compact('allbuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $Penerbit = Penerbit::all();
        $Kategori = Kategori::all();
        return view('buku.create' , compact('penerbit', 'kategori'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // buat validasi
        $validatedData = $request->validate([
           'judul_buku' => 'required|max:255', 
           'pengarang' => 'required|max:100', 
           'tahun_terbit' => 'required|integer:4',
           'Kategori_id' => 'required|', 
           'Penerbit_id' => 'required|',  
        ]);

        //simpan data
        buku::create($validatedData);

        //redirect ke index buku
        return redirect()->route('buku.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(buku $buku)
    {
        return view('buku.show',compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(buku $buku)
    {
        $Penerbit = Penerbit::all();
        $Kategori = Kategori::all();
        return view('buku.edit',compact('buku','penerbit','kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, buku $buku)
    {
        // buat validasi
        $validatedData = $request->validate([
            'judul_buku' => 'required|max:255', 
           'pengarang' => 'required|max:100', 
           'tahun_terbit' => 'required|integer:4',
           'Kategori_id' => 'required|', 
           'Penerbit_id' => 'required|',
        ]);
        // update data
        buku ::update($validatedData);

        //redirect ke index buku
        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(buku $buku)
    {
        $buku->delete();
        //redirect ke index buku
        return redirect()->route('buku.index');
    }
}

 

   