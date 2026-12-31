<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penyaluran Donasi — PojokBerbagi</title>
    <style>
        @page { margin: 28px 32px; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1C1917;
            line-height: 1.45;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #14362B;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #14362B;
            letter-spacing: -0.3px;
        }
        .brand-accent { color: #D97736; font-style: italic; }
        .subtitle {
            font-size: 10px;
            color: #57534E;
            margin-top: 2px;
        }
        .meta {
            text-align: right;
            font-size: 10px;
            color: #57534E;
        }
        .meta strong { color: #1C1917; }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #D97736;
            margin: 16px 0 8px 0;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 18px -8px;
        }
        .kpi-card {
            background: #FAF9F6;
            border: 1px solid #E7E5E4;
            border-radius: 6px;
            padding: 12px 14px;
            width: 33.33%;
            vertical-align: top;
        }
        .kpi-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #57534E;
        }
        .kpi-value {
            font-size: 22px;
            font-weight: bold;
            color: #14362B;
            margin-top: 4px;
        }
        .kpi-sub {
            font-size: 9.5px;
            color: #78716C;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .data-table th {
            background: #14362B;
            color: #FAF9F6;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            padding: 8px 8px;
            border: 1px solid #14362B;
        }
        .data-table td {
            padding: 7px 8px;
            border: 1px solid #E7E5E4;
            font-size: 10px;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) td {
            background: #FAF9F6;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            background: #ECFDF5;
            color: #14362B;
            font-weight: bold;
            font-size: 9px;
        }
        .empty-box {
            border: 1px dashed #D6D3D1;
            background: #FAF9F6;
            padding: 20px;
            text-align: center;
            color: #57534E;
            font-size: 10.5px;
        }
        .footer {
            margin-top: 24px;
            padding-top: 10px;
            border-top: 1px solid #E7E5E4;
            font-size: 9px;
            color: #78716C;
        }
        .footer-table { width: 100%; border-collapse: collapse; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; font-size: 9.5px; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="brand">Pojok<span class="brand-accent">Berbagi</span></div>
                    <div class="subtitle">Laporan Resmi Penyaluran Barang Donasi Pendidikan — Tim Posko Transit</div>
                </td>
                <td class="meta">
                    <div><strong>Tanggal Terbit:</strong> {{ $issuedAt->format('d M Y, H:i') }} WIB</div>
                    <div><strong>Dicetak oleh:</strong> {{ auth()->user()->name ?? 'Tim Posko Transit' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Rekap Statistik Ringkasan (KPI)</div>
    <table class="kpi-table">
        <tr>
            <td class="kpi-card">
                <div class="kpi-label">Jumlah Barang Tersedia</div>
                <div class="kpi-value">{{ number_format($kpi['barang_tersedia'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['unit_tersedia'], 0, ',', '.') }} unit siap disalurkan</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Jumlah Barang Tersalurkan</div>
                <div class="kpi-value">{{ number_format($kpi['barang_tersalurkan'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['unit_tersalurkan'], 0, ',', '.') }} unit selesai disalurkan</div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">Total Penerima Manfaat</div>
                <div class="kpi-value">{{ number_format($kpi['total_penerima_manfaat'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['penerima_terbantu'], 0, ',', '.') }} penerima terbantu selesai</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Daftar Penyaluran Selesai ({{ $distributions->count() }} Transaksi)</div>
    @if ($distributions->isEmpty())
        <div class="empty-box">
            Belum ada transaksi penyaluran yang berstatus selesai (Disalurkan) hingga tanggal terbit laporan ini.
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 24%;">Barang Donasi</th>
                    <th style="width: 9%;" class="text-center">Jumlah</th>
                    <th style="width: 17%;">Donatur</th>
                    <th style="width: 17%;">Penerima Manfaat</th>
                    <th style="width: 14%;">No. Resi</th>
                    <th style="width: 14%;">Tanggal Selesai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($distributions as $index => $dist)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $dist->donationItem->nama_barang ?? '-' }}</strong><br>
                            <span style="color:#57534E; font-size:9px;">{{ $dist->donationItem->kategori ?? '-' }}</span>
                        </td>
                        <td class="text-center">{{ $dist->donationItem->jumlah ?? 0 }} unit</td>
                        <td>{{ $dist->donationItem->donor->name ?? '-' }}</td>
                        <td>{{ $dist->beneficiary->name ?? 'Belum ditentukan' }}</td>
                        <td class="mono">{{ $dist->nomor_resi ?? '-' }}</td>
                        <td>
                            {{ $dist->distributed_at ? $dist->distributed_at->format('d M Y') : $dist->updated_at->format('d M Y') }}<br>
                            <span class="badge">Disalurkan</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>Dokumen ini diterbitkan secara otomatis oleh sistem PojokBerbagi.</td>
                <td class="text-right">Tanggal Terbit: {{ $issuedAt->format('d/m/Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>
</body>
</html>
