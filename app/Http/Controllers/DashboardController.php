<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $notifikasi = $user->notifications()->latest()->take(10)->get();

        $query = Buku::with('images')->orderBy('id', 'desc');

        if ($request->filled('penulis')) {
            $query->where('penulis', $request->penulis);
        }

        if ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }

        $data_buku    = $query->paginate(5)->withQueryString();
        $penulis_list = Buku::select('penulis')->distinct()->orderBy('penulis')->pluck('penulis');
        $total_buku   = Buku::count();
        $total_harga  = Buku::sum('harga');
        $harga_max    = Buku::max('harga') ?? 0;
        $harga_min    = Buku::min('harga') ?? 0;

        return view('dashboard', compact(
            'user',
            'notifikasi',
            'data_buku',
            'penulis_list',
            'total_buku',
            'total_harga',
            'harga_max',
            'harga_min'
        ));
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}