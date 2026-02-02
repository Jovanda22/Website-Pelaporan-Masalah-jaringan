<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { margin:0; padding:0; background:#f3f4f6; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; color:#333; }
        .container { max-width:650px; margin:40px auto; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 8px 25px rgba(0,0,0,0.12); }
        .header { background:linear-gradient(135deg,#6a11cb,#2575fc); padding:30px 20px; text-align:center; color:#fff; }
        .header h2 { margin:0; font-size:24px; letter-spacing:1px; }
        .content { padding:30px 40px; line-height:1.7; }
        .content p { margin:12px 0; }
        .label { font-weight:bold; color:#444; }
        .lampiran { margin:20px 0; text-align:center; }
        .lampiran img { border-radius:8px; max-width:100%; border:1px solid #eaeaea; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        .btn { display:inline-block; background:linear-gradient(135deg,#ff6a00,#ee0979); color:#fff !important; padding:12px 24px; border-radius:30px; text-decoration:none; font-weight:bold; letter-spacing:.5px; margin-top:25px; transition:all .3s ease-in-out; }
        .btn:hover { opacity:.9; transform:translateY(-2px); }
        .footer { background:#f9fafb; padding:15px 20px; font-size:13px; text-align:center; color:#888; border-top:1px solid #eee; }
        .badge { display:inline-block; padding:3px 10px; border-radius:999px; font-size:12px; background:#eef2ff; color:#3730a3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📢 Laporan Baru Masuk</h2>
        </div>

        <div class="content">
            <p><span class="label">Pelapor:</span> {{ $laporan->user->name ?? '-' }}</p>
            <p><span class="label">Status saat ini:</span> <span class="badge">{{ $laporan->status }}</span></p>

            @if(!empty($laporan->prioritas_prediksi))
                <p><span class="label">Prioritas (prediksi):</span> {{ $laporan->prioritas_prediksi }}</p>
            @endif

            <p><span class="label">Keterangan:</span><br>{{ $laporan->keterangan }}</p>

            @if($laporan->lampiran)
                <div class="lampiran">
                    <span class="label">Lampiran:</span><br>
                    <img src="{{ $message->embed(storage_path('app/public/'.$laporan->lampiran)) }}" alt="Lampiran">
                </div>
            @endif

            <div style="text-align:center;">
                <a class="btn" href="{{ url('/admin/laporan') }}">🔎 Buka Halaman Kelola Laporan</a>
            </div>
        </div>

        <div class="footer">
            Email ini dikirim otomatis oleh sistem <b>LaporCepat</b>.  
            Mohon jangan balas email ini.
        </div>
    </div>
</body>
</html>
