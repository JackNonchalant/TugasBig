<?php

namespace Tests\Feature;

use App\Models\TransitPost;
use App\Models\User;
use Database\Seeders\TransitPostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransitPostMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_transit_post_seeder_populates_active_locations_with_valid_coordinates(): void
    {
        $this->seed(TransitPostSeeder::class);

        $posts = TransitPost::active()->get();
        $this->assertGreaterThanOrEqual(4, $posts->count());

        foreach ($posts as $post) {
            $this->assertNotEmpty($post->name);
            $this->assertNotEmpty($post->address);
            $this->assertNotEmpty($post->operating_hours);
            $this->assertNotEmpty($post->officer_name);
            $this->assertNotEmpty($post->officer_phone);
            $this->assertGreaterThanOrEqual(-90, $post->latitude);
            $this->assertLessThanOrEqual(90, $post->latitude);
            $this->assertGreaterThanOrEqual(-180, $post->longitude);
            $this->assertLessThanOrEqual(180, $post->longitude);
            $this->assertStringStartsWith('https://www.google.com/maps/search/?api=1&query=', $post->google_maps_url);
            $this->assertStringStartsWith('https://wa.me/', $post->whatsapp_url);
        }
    }

    public function test_beneficiary_can_view_transit_post_addresses_operating_hours_contacts_and_interactive_map(): void
    {
        $this->seed(TransitPostSeeder::class);

        $beneficiary = User::create([
            'name' => 'Penerima Lokasi',
            'email' => 'penerima.lokasi@pojokberbagi.id',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);

        // Pintasan /posko-transit mengarah ke seksi #lokasi-posko
        $this->actingAs($beneficiary)
            ->get(route('transit-posts.index'))
            ->assertRedirect(route('faq.index') . '#lokasi-posko');

        // Dashboard penerima manfaat memuat tautan ke lokasi & peta posko
        $this->actingAs($beneficiary)
            ->get(route('beneficiary.dashboard'))
            ->assertStatus(200)
            ->assertSee('#lokasi-posko', false);

        // Halaman F-11 merender seluruh alamat lengkap, jam operasional, kontak petugas, dan container peta Leaflet
        $response = $this->actingAs($beneficiary)->get(route('faq.index'));
        $response->assertStatus(200);
        $response->assertSee('id="posko-map"', false);
        $response->assertSee('id="posko-transit-data"', false);
        $response->assertSee('id="posko-locate-btn"', false);

        foreach (TransitPost::active()->get() as $post) {
            $response->assertSee($post->name);
            $response->assertSee($post->address);
            $response->assertSee($post->operating_hours);
            $response->assertSee($post->officer_name);
            $response->assertSee($post->officer_phone);
        }
    }
}
