<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageConfirmationMail;
use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    /**
     * PBI-032 • F-11: Simpan pesan keluhan / pertanyaan dari formulir kontak bantuan
     * ke database dan kirimkan email konfirmasi penerimaan ke pengirim.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'subject' => ['required', 'string', 'min:4', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'subject.required' => 'Subjek kendala atau pertanyaan wajib diisi.',
            'subject.min' => 'Subjek minimal terdiri dari 4 karakter.',
            'subject.max' => 'Subjek maksimal 200 karakter.',
            'message.required' => 'Pesan kendala wajib diisi.',
            'message.min' => 'Pesan kendala minimal terdiri dari 10 karakter agar tim kami dapat memahami masalah Anda.',
            'message.max' => 'Pesan kendala maksimal 2.000 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('faq.index') . '#form-kontak')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $cleanName = trim(strip_tags($validated['name']));
        $cleanEmail = strtolower(trim($validated['email']));
        $cleanSubject = trim(strip_tags($validated['subject']));
        $cleanMessage = trim($validated['message']);

        // 1. Simpan pesan ke database terlebih dahulu agar tidak pernah hilang
        $contactMessage = ContactMessage::create([
            'user_id' => Auth::id(),
            'name' => $cleanName,
            'email' => $cleanEmail,
            'subject' => $cleanSubject,
            'message' => $cleanMessage,
            'status' => ContactMessage::STATUS_UNREAD,
        ]);

        // 2. Beri notifikasi internal ke akun Admin / Tim Pengelola (opsional & aman)
        try {
            $adminIds = User::where('role', 'admin')->pluck('id');
            foreach ($adminIds as $adminId) {
                Notification::create([
                    'user_id' => $adminId,
                    'title' => 'Pesan Bantuan Baru (' . $contactMessage->reference_code . ')',
                    'message' => $contactMessage->name . ' mengirim pesan: "' . $contactMessage->subject . '".',
                    'type' => 'info',
                    'related_type' => 'contact_message',
                    'related_id' => $contactMessage->id,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat notifikasi internal pesan kontak: ' . $e->getMessage());
        }

        // 3. Kirim email konfirmasi penerimaan ke pengirim dengan graceful SMTP handling
        $mailSent = false;
        try {
            Mail::to($contactMessage->email)->send(new ContactMessageConfirmationMail($contactMessage));
            $contactMessage->update(['confirmation_sent_at' => now()]);
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email konfirmasi pesan bantuan: ' . $e->getMessage(), [
                'contact_message_id' => $contactMessage->id,
                'email' => $contactMessage->email,
            ]);
        }

        if ($mailSent) {
            return redirect()
                ->to(route('faq.index') . '#form-kontak')
                ->with('contact_submitted', [
                    'reference_code' => $contactMessage->reference_code,
                    'email' => $contactMessage->email,
                    'mail_sent' => true,
                ])
                ->with('success', 'Pesan bantuan Anda (' . $contactMessage->reference_code . ') berhasil dikirim dan email konfirmasi telah dikirimkan ke ' . $contactMessage->email . '.');
        }

        return redirect()
            ->to(route('faq.index') . '#form-kontak')
            ->with('contact_submitted', [
                'reference_code' => $contactMessage->reference_code,
                'email' => $contactMessage->email,
                'mail_sent' => false,
            ])
            ->with('success', 'Pesan bantuan Anda (' . $contactMessage->reference_code . ') telah tersimpan di sistem kami. Email konfirmasi otomatis sedang mengalami kendala pengiriman, namun tim pengelola tetap akan menindaklanjuti pesan Anda.');
    }
}
