<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #273444; }
        h1 { font-size: 16px; margin: 0; color: #142b45; }
        .header { border-bottom: 2px solid #142b45; padding-bottom: 8px; margin-bottom: 12px; }
        .meta { color: #718096; font-size: 10px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #dce3ea; padding: 5px 7px; text-align: left; }
        th { background: #eaf1f7; }
        .ringkasan { margin-top: 10px; }
        .ringkasan td { border: none; padding: 2px 10px 2px 0; }
        .footer { margin-top: 16px; font-size: 10px; color: #718096; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $namaYayasan }}</h1>
        <div class="meta">
            {{ $judul }} · Dicetak {{ $dibuatPada }} · Disusun oleh {{ $penyusun }}
        </div>
    </div>

    {{ $slot }}

    <div class="footer">Laporan ini dihasilkan otomatis dari data tersimpan di Narwastu MIS.</div>
</body>
</html>