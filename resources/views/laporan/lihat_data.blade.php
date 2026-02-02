@extends('layouts.master')

@section('title', 'Daftar Laporan Saya')

@section('content')
<div class="container">
    <h3>Daftar Laporan Saya</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($laporans->isEmpty())
        <div class="alert alert-info">Belum ada laporan yang dikirim.</div>
    @else
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>Keterangan</th>
                    <th>Lampiran</th>
                    <th>Prioritas Prediksi</th>
                    <th>Prioritas Final</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Selesai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporans as $index => $laporan)
                    <tr>
                        <td class="text-center">{{ $index+1 }}</td>

                        <td style="max-width: 280px; white-space: normal; word-wrap: break-word;">
                            {{ $laporan->keterangan }}
                        </td>

                        <td class="text-center">
                            @if($laporan->lampiran)
                                <a href="{{ asset('storage/'.$laporan->lampiran) }}" target="_blank">Lihat</a>
                            @else
                                -
                            @endif
                        </td>

                        <td class="text-center">{{ $laporan->prioritas_prediksi ?? '-' }}</td>
                        <td class="text-center">{{ $laporan->prioritas_final ?? '-' }}</td>

                        <td class="text-center">
                            <span class="badge
                                @if($laporan->status == 'Dilaporkan') bg-success
                                @elseif($laporan->status == 'Diproses') bg-warning text-dark
                                @elseif($laporan->status == 'Selesai') bg-primary
                                @elseif($laporan->status == 'Dibatalkan') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ $laporan->status }}
                            </span>
                        </td>

                        <td class="text-center">{{ $laporan->created_at?->format('d-m-Y H:i') }}</td>
                        <td class="text-center">{{ $laporan->resolved_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
