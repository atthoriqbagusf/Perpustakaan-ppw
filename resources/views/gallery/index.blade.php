@extends('layouts.master')

@section('title', 'Gallery Foto Buku - Perpustakaan')
@section('meta_description', 'Galeri foto koleksi buku Perpustakaan.')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h1 class="h4 mb-4">Gallery</h1>

        @if(count($galleries) > 0)
            <div class="row g-3">
                @foreach($galleries as $gallery)
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="{{ asset('storage/' . $gallery->image_path) }}"
                           data-lightbox="gallery"
                           data-title="{{ $gallery->buku?->judul }}">
                            <img src="{{ asset('storage/' . $gallery->thumbnail_path) }}"
                                 class="img-fluid rounded shadow-sm w-100"
                                 style="aspect-ratio:1/1;object-fit:cover"
                                 alt="Foto buku {{ $gallery->buku?->judul }}" loading="lazy">
                        </a>
                        @if($gallery->buku)
                            <a href="{{ route('galeri.buku', $gallery->buku->buku_seo) }}"
                               class="small d-block mt-1 text-truncate text-decoration-none">
                                {{ $gallery->buku->judul }}
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <h3 class="h5 text-muted">Tidak ada data.</h3>
        @endif

        <div class="d-flex justify-content-center mt-4">
            {{ $galleries->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection