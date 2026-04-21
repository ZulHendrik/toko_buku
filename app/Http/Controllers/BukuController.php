<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // tampil data
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    // form tambah
    public function create()
    {
        return view('buku.create');
    }

    // simpan data
    public function store(Request $request)
    {
        Buku::create($request->all());
        return redirect('/buku');
    }

    // form edit
    public function edit($id)
    {
        $buku = Buku::find($id);
        return view('buku.edit', compact('buku'));
    }

    // update data
    public function update(Request $request, $id)
    {
        Buku::find($id)->update($request->all());
        return redirect('/buku');
    }

    // hapus data
    public function destroy($id)
    {
        Buku::find($id)->delete();
        return redirect('/buku');
    }
}