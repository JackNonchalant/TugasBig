<?php

namespace Tests\Feature;

use App\Mail\ContactMessageConfirmationMail;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_validates_required_fields_and_email_format(): void
    {
        Mail::fake();

        // 1. Uji seluruh field kosong
        $emptyResponse = $this->post(route('contact.store'), []);
        $emptyResponse->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);

        // 2. Uji format email tidak valid & pesan terlalu pendek
        $invalidResponse = $this->post(route('contact.store'), [
            'name' => 'Siti Rahma',
            'email' => 'format-email-salah',
            'subject' => 'Tes',
            'message' => 'Pendek',
        ]);
        $invalidResponse->assertSessionHasErrors(['email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_logged_in_beneficiary_sees_autofilled_name_and_email_on_contact_form(): void
    {
        $beneficiary = User::create([
            'name' => 'Siti Rahma Penerima',
            'email' => 'siti.penerima@pojokberbagi.id',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);

        $response = $this->actingAs($beneficiary)->get(route('faq.index'));

        $response->assertStatus(200);
        $response->assertSee('id="contact-support-form"', false);
        $response->assertSee('value="Siti Rahma Penerima"', false);
        $response->assertSee('value="siti.penerima@pojokberbagi.id"', false);
    }

    public function test_beneficiary_can_submit_contact_message_persists_to_db_and_sends_confirmation_email(): void
    {
        Mail::fake();

        $beneficiary = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@pojokberbagi.id',
            'password' => Hash::make('password123'),
            'role' => 'beneficiary',
        ]);

        $admin = User::create([
            'name' => 'Admin Pengelola',
            'email' => 'admin.kontak@pojokberbagi.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $payload = [
            'name' => 'Siti Rahma',
            'email' => 'siti@pojokberbagi.id',
            'subject' => 'Kendala pengambilan paket buku pelajaran',
            'message' => 'Halo tim pengelola, saya ingin menanyakan jadwal pengambilan paket buku yang sudah dialokasikan ke akun saya.',
        ];

        $response = $this->actingAs($beneficiary)->post(route('contact.store'), $payload);

        $response->assertRedirect(route('faq.index') . '#form-kontak');
        $response->assertSessionHas('success');
        $response->assertSessionHas('contact_submitted');

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $beneficiary->id,
            'name' => 'Siti Rahma',
            'email' => 'siti@pojokberbagi.id',
            'subject' => 'Kendala pengambilan paket buku pelajaran',
            'status' => 'unread',
        ]);

        $saved = ContactMessage::first();
        $this->assertNotNull($saved);
        $this->assertNotNull($saved->confirmation_sent_at);

        Mail::assertSent(ContactMessageConfirmationMail::class, function (ContactMessageConfirmationMail $mail) use ($saved) {
            $rendered = $mail->render();
            return $mail->hasTo('siti@pojokberbagi.id')
                && str_contains($rendered, 'Siti Rahma')
                && str_contains($rendered, $saved->reference_code)
                && str_contains($rendered, 'Kendala pengambilan paket buku pelajaran');
        });

        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'related_type' => 'contact_message',
            'related_id' => $saved->id,
        ]);
    }

    public function test_smtp_failure_is_handled_gracefully_without_losing_saved_message(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \RuntimeException('Connection could not be established with host smtp.invalid'));

        $response = $this->post(route('contact.store'), [
            'name' => 'Dharma Putra',
            'email' => 'dharma@pojokberbagi.id',
            'subject' => 'Pertanyaan status transaksi penyaluran',
            'message' => 'Mohon bantuan informasi mengenai nomor resi penyaluran perlengkapan sekolah kami.',
        ]);

        $response->assertRedirect(route('faq.index') . '#form-kontak');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Dharma Putra',
            'email' => 'dharma@pojokberbagi.id',
            'subject' => 'Pertanyaan status transaksi penyaluran',
            'status' => 'unread',
        ]);

        $saved = ContactMessage::where('email', 'dharma@pojokberbagi.id')->first();
        $this->assertNotNull($saved);
        $this->assertNull($saved->confirmation_sent_at);
    }
}
