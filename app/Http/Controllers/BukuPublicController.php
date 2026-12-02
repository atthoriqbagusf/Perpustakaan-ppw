<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class BukuPublicController extends Controller
{
    public function list()
    {
        $bukus = Buku::with('images')->orderByDesc('id')->paginate(12);
        return view('buku.list', compact('bukus'));
    }

    public function detail(Buku $buku)
    {
        $galeris = $buku->photos()->paginate(6);
        return view('buku.detail', compact('buku', 'galeris'));
    }
}