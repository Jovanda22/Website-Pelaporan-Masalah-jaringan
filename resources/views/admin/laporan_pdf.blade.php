<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 0; }
        .subtitle { text-align: center; font-size: 12px; margin-top: 0; }
    </style>
</head>
<body>
    <h2>Laporan Data Laporan</h2>
    <p class="subtitle">
        @if(request('tahun') && request('tahun')!='all') Tahun: {{ request('tahun') }} @endif
        @if(request('bulan') && request('bulan')!='all') | Bulan: {{ \Carbon\Carbon::create()->month(request('bulan'))->translatedFormat('F') }} @endif
        @if(request('pelapor') && request('pelapor')!='all') | Pelapor: {{ request('pelapor') }} @endif
        @if(request('prioritas') && request('prioritas')!='all') | Prioritas: {{ request('prioritas') }} @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Keterangan</th>
                <th>Prioritas Prediksi</th>
                <th>Prioritas Final</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $i=>$laporan)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $laporan->user->name ?? '-' }}</td>
                    <td>{{ $laporan->keterangan }}</td>
                    <td>{{ $laporan->prioritas_prediksi ?? '-' }}</td>
                    <td>{{ $laporan->prioritas_final ?? '-' }}</td>
                    <td>{{ $laporan->status }}</td>
                    <td>{{ $laporan->created_at?->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
