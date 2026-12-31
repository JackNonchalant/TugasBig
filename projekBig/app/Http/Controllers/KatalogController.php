<?php

namespace App\Http\Controllers;

use App\Models\DonationItem;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class KatalogController extends Controller
{
    /**
     * F-02 & F-03: Katalog & Pencarian Barang Edukasi (PBI-004 s/d PBI-009).
     * Hanya menampilkan barang aktif/tersedia (status = 'tersedia' & jumlah > 0).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', $request->query('q', '')));
        if (mb_strlen($search) > 100) {
            $search = mb_substr($search, 0, 100);
        }

        $page = max(1, (int) $request->query('page', 1));
        $loadError = null;

        try {
            if ($search === '') {
                $latestStamp = DonationItem::available()->max('updated_at');
                $totalActive = DonationItem::available()->count();
                $cacheKey = 'katalog_edukasi_p' . $page . '_' . md5($totalActive . '_' . $latestStamp);

                $items = Cache::remember($cacheKey, now()->addMinutes(10), function () {
                    return DonationItem::with('donor')
                        ->available()
                        ->latest()
                        ->paginate(12);
                });
            } else {
                $items = DonationItem::with('donor')
                    ->available()
                    ->search($search)
                    ->latest()
                    ->paginate(12)
                    ->withQueryString();
            }
        } catch (Throwable $e) {
            Log::error('Gagal memuat katalog barang donasi: ' . $e->getMessage());
            $loadError = 'Maaf, terjadi gangguan saat memuat data katalog. Silakan coba beberapa saat lagi.';
            $items = new LengthAwarePaginator([], 0, 12, $page, [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]);
        }

        return view('katalog.index', compact('items', 'search', 'loadError'));
    }
}
