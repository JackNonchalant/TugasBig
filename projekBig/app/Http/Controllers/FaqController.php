<?php

namespace App\Http\Controllers;

use App\Models\TransitPost;
use Database\Seeders\TransitPostSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * PBI-031, PBI-032, PBI-033 • F-11:
     * Halaman Pertanyaan Umum (FAQ), Daftar Alamat & Peta Lokasi Posko Transit,
     * serta Formulir Kontak Bantuan.
     */
    public function index(Request $request): View
    {
        $faqs = config('faq.items', []);
        $kontak = config('faq.kontak', []);
        $kategoriList = array_values(array_unique(array_column($faqs, 'kategori')));
        $initialQuery = trim((string) $request->query('q', ''));

        $transitPosts = collect();
        if (Schema::hasTable('transit_posts')) {
            $transitPosts = TransitPost::active()->orderBy('id')->get();
        }

        // Fallback aman bila tabel belum di-seed (misal pada test terisolasi)
        if ($transitPosts->isEmpty()) {
            $transitPosts = collect(TransitPostSeeder::defaultPosts())->map(function (array $data, int $idx) {
                $post = new TransitPost($data);
                $post->id = $idx + 1;
                return $post;
            });
        }

        $transitPostsJson = $transitPosts->map(fn (TransitPost $post) => $post->toMapPayload())->values();

        return view('faq.index', compact(
            'faqs',
            'kontak',
            'kategoriList',
            'initialQuery',
            'transitPosts',
            'transitPostsJson'
        ));
    }
}
