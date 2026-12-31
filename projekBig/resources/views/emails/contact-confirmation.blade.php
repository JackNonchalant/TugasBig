<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Penerimaan Pesan Bantuan — PojokBerbagi</title>
</head>
<body style="margin:0; padding:0; background-color:#FAF9F6; font-family:'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color:#1C1917;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAF9F6; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px; background-color:#FFFFFF; border:1px solid #E7E5E4; border-radius:16px; overflow:hidden;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#14362B; padding:24px 28px;">
                            <div style="font-family:Georgia, 'Times New Roman', serif; font-size:24px; color:#FAF9F6; letter-spacing:-0.01em;">
                                Pojok<em style="color:#F0A974; font-style:italic;">Berbagi</em>
                            </div>
                            <div style="font-size:12px; color:#D6E2DD; margin-top:4px;">
                                Layanan Bantuan &amp; Pengelola Ekosistem Donasi Pendidikan
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px; font-size:15px; line-height:1.6; color:#1C1917;">
                                Halo <strong>{{ $contactMessage->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.65; color:#57534E;">
                                Terima kasih telah menghubungi kami. Pesan keluhan atau pertanyaan Anda telah tercatat di sistem <strong>PojokBerbagi</strong> dan akan segera ditindaklanjuti oleh tim pengelola kami.
                            </p>

                            <!-- Ringkasan Pesan -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#FAF9F6; border:1px solid #E7E5E4; border-radius:12px; padding:18px; margin-bottom:22px;">
                                <tr>
                                    <td style="padding-bottom:10px; border-bottom:1px solid #E7E5E4;">
                                        <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:#D97736;">
                                            Nomor Referensi: {{ $contactMessage->reference_code }}
                                        </span>
                                        <div style="font-size:15px; font-weight:700; color:#1C1917; margin-top:4px;">
                                            {{ $contactMessage->subject }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:12px;">
                                        <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.06em; color:#57534E; margin-bottom:6px;">
                                            Isi Pesan Anda:
                                        </div>
                                        <div style="font-size:13.5px; line-height:1.6; color:#1C1917; white-space:pre-line;">{{ $contactMessage->message }}</div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px; font-size:13px; line-height:1.6; color:#57534E;">
                                Tim pengelola kami meninjau setiap pesan pada jam layanan operasional (<strong>{{ $kontakInfo['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 17.00 WIB' }}</strong>) dan akan membalas langsung ke alamat email ini (<strong>{{ $contactMessage->email }}</strong>).
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F3EFE6; border-top:1px solid #E7E5E4; padding:16px 28px; font-size:12px; color:#57534E;">
                            Email ini dikirim secara otomatis sebagai bukti penerimaan pesan bantuan di PojokBerbagi.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
