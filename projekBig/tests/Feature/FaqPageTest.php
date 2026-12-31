<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FaqPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_is_accessible_and_renders_accordion_items(): void
    {
        $response = $this->get(route('faq.index'));

        $response->assertStatus(200);
        $response->assertSee('Pertanyaan umum seputar');
        $response->assertSee('aria-expanded="true"', false);
        $response->assertSee('aria-expanded="false"', false);
        $response->assertSee('faq-accordion-list', false);

        foreach (config('faq.items') as $faq) {
            $response->assertSee($faq['pertanyaan']);
            $response->assertSee($faq['jawaban']);
        }
    }

    public function test_faq_page_renders_search_bar_empty_state_and_contact_section(): void
    {
        $response = $this->get('/faq?q=verifikasi');

        $response->assertStatus(200);
        $response->assertSee('id="faq-search"', false);
        $response->assertSee('value="verifikasi"', false);
        $response->assertSee('id="faq-clear-btn"', false);
        $response->assertSee('id="faq-empty-state"', false);
        $response->assertSee('Masih butuh bantuan?');
        $response->assertSee('halo@pojokberbagi.id');
        $response->assertSee('Posko Transit Pusat');
    }

    public function test_donor_can_access_faq_link_from_navigation(): void
    {
        // Landing page publik memuat tautan FAQ & Kontak
        $home = $this->get(route('home'));
        $home->assertStatus(200);
        $home->assertSee(route('faq.index'), false);

        // Layout utama (dashboard donatur) juga memuat tautan FAQ & Kontak
        $donor = User::create([
            'name' => 'Donatur FAQ',
            'email' => 'donatur.faq@pojokberbagi.id',
            'password' => Hash::make('password123'),
            'role' => 'donor',
        ]);

        $response = $this->actingAs($donor)->get(route('donor.dashboard'));

        $response->assertStatus(200);
        $response->assertSee(route('faq.index'), false);
        $response->assertSee('FAQ &amp; Kontak', false);
    }
}
