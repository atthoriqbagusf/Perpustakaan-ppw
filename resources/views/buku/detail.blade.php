@extends('layouts.master')
@section('title', $buku->judul . ' - Perpustakaan')
@section('meta_description', 'Detail buku ' . $buku->judul . ' karya ' . $buku->penulis . '.')
@section('canonical', route('galeri.buku', $buku->buku_seo))
@if($buku->foto_url)
    @section('og_image', $buku->foto_url)
@endif

@section('content')
<h1 class="h3">{{ $buku->judul }}</h1>
<p class="text-muted">{{ $buku->penulis }}</p>
<div class="row g-3">
    @forelse($galeris as $data)
        <div class="col-6 col-md-4">
            <a href="{{ asset('storage/' . $data->image_path) }}"
               data-lightbox="buku-{{ $buku->id }}" data-title="{{ $buku->judul }}">
                <img src="{{ asset('storage/' . $data->thumbnail_path) }}"
                     class="img-fluid rounded" alt="Foto {{ $buku->judul }}">
            </a>
        </div>
    @empty
        <p class="text-muted">Belum ada foto.</p>
    @endforelse
</div>
{{ $galeris->links('pagination::bootstrap-5') }}
@endsection