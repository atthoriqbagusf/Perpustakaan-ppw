<?php

namespace App\Http\Controllers;

use App\Models\BukuImage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = BukuImage::with('buku')
            ->whereNotNull('image_path')
            ->where('image_path', '!=', '')
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('gallery.index', compact('galleries'));
    }
}