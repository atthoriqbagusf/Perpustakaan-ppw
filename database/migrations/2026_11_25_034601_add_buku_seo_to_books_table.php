<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('buku_seo')->nullable()->unique()->after('judul');
        });

        // Isi slug untuk data lama
        $used = [];
        DB::table('books')->orderBy('id')->get()->each(function ($row) use (&$used) {
            $base = Str::slug($row->judul) ?: 'buku';
            $slug = $base;
            $i = 2;
            while (isset($used[$slug])) {
                $slug = $base . '-' . $i++;
            }
            $used[$slug] = true;

            DB::table('books')->where('id', $row->id)->update(['buku_seo' => $slug]);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['buku_seo']);
            $table->dropColumn('buku_seo');
        });
    }
};