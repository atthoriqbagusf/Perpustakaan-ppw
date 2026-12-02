@extends('layouts.master')
@section('title', 'Katalog Buku - Perpustakaan')
@section('meta_description', 'Daftar koleksi buku Perpustakaan lengkap dengan foto dan judul buku.')

@section('content')
<h1 class="h4 mb-4">Katalog Buku</h1>
<div class="row g-4">
    @forelse($bukus as $buku)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    @if($buku->foto_url)
                        <img src="{{ $buku->foto_url }}" class="card-img-top"
                             style="aspect-ratio:4/3;object-fit:cover" alt="Cover {{ $buku->judul }}">
                    @endif
                    <div class="card-body">
                        <h2 class="h6">{{ $buku->judul }}</h2>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <p class="text-muted">Belum ada buku.</p>
    @endforelse
</div>
{{ $bukus->links('pagination::bootstrap-5') }}
@endsection
