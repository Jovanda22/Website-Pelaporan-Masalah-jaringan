@extends('layouts.master')

@section('title','Kelola Laporan')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Kelola Laporan</h2>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Form Filter --}}
    <form method="GET" action="{{ route('admin.laporan') }}" class="row g-3 mb-4">
        <div class="col-md-2">
            <select name="tahun" class="form-select">
                <option value="all">Semua Tahun</option>
                @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ request('tahun')==$t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="bulan" class="form-select">
                <option value="all">Semua Bulan</option>
                @for($i=1;$i<=12;$i++)
                    <option value="{{ $i }}" {{ request('bulan')==$i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-3">
            <select name="pelapor" class="form-select">
                <option value="all">Semua Pelapor</option>
                @foreach($pelaporList as $p)
                    <option value="{{ $p }}" {{ request('pelapor')==$p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="prioritas" class="form-select">
                <option value="all">Semua Prioritas</option>
                @foreach($prioritasList as $pr)
                    <option value="{{ $pr }}" {{ request('prioritas')==$pr ? 'selected' : '' }}>{{ $pr }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Filter</button>
        </div>

        <div class="col-md-12">
            <a href="{{ route('admin.laporan.pdf', request()->all()) }}" class="btn btn-danger">
                Cetak PDF
            </a>
        </div>
    </form>

    {{-- Analisis --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Analisis Laporan</div>
        <div class="card-body">
            <p class="mb-1"><strong>Pelapor terbanyak:</strong>
                {{ $analisis['top_pelapor']->keys()->first() ?? '-' }}
                ({{ $analisis['top_pelapor']->values()->first() ?? 0 }} laporan)
            </p>

            <p class="mb-1"><strong>Prioritas terbanyak:</strong>
                {{ $analisis['top_prioritas']->keys()->first() ?? '-' }}
                ({{ $analisis['top_prioritas']->values()->first() ?? 0 }} laporan)
            </p>

            <p class="mb-0"><strong>Rata-rata waktu penyelesaian:</strong>
                {{ $analisis['rata_waktu_selesai'] !== null ? number_format($analisis['rata_waktu_selesai'], 2) : '-' }}
                hari
            </p>
        </div>
    </div>

    @php
        $badgePrioritas = function ($p) {
            $p = strtolower(trim((string) $p));
            return match ($p) {
                'sangat krisis' => 'bg-danger',
                'tinggi'        => 'bg-warning text-dark',
                'sedang'        => 'bg-orange text-white',
                'rendah'        => 'bg-success',
                default         => 'bg-secondary',
            };
        };
    @endphp

    <style>
      .bg-orange { background-color: #fd7e14 !important; }
    </style>

    {{-- Tabel Data --}}
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light text-center">
            <tr>
                <th>No</th>
                <th>Pelapor</th>
                <th>Keterangan</th>
                <th>Prioritas (Prediksi)</th>
                <th>Prioritas (Final)</th>
                <th>Tanggal</th>
                <th>Foto</th>
                <th>Status</th>
                <th style="width:120px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($laporans as $i => $laporan)
            @php
                $pPred  = $laporan->prioritas_prediksi ?? null;
                $pFinal = $laporan->prioritas_final ?? null;
            @endphp
            <tr>
                <td class="text-center">{{ $i+1 }}</td>
                <td>{{ $laporan->user->name ?? '-' }}</td>

                <td style="max-width: 320px; white-space: normal; word-wrap: break-word;">
                    {{ $laporan->keterangan }}
                </td>

                <td class="text-center">
                    @if($pPred)
                        <span class="badge {{ $badgePrioritas($pPred) }}">{{ $pPred }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>

                <td class="text-center">
                    @if($pFinal)
                        <span class="badge {{ $badgePrioritas($pFinal) }}">{{ $pFinal }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>

                <td class="text-center">{{ $laporan->created_at?->format('d-m-Y') }}</td>

                <td class="text-center">
                    @if($laporan->lampiran)
                        <img src="{{ asset('storage/'.$laporan->lampiran) }}"
                             alt="Foto"
                             width="60"
                             height="60"
                             style="object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#fotoModal{{ $laporan->id_laporans }}">

                        <div class="modal fade" id="fotoModal{{ $laporan->id_laporans }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/'.$laporan->lampiran) }}"
                                             alt="Foto Besar"
                                             class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>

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

                <td class="text-center">
                    @if($laporan->status == 'Dibatalkan')
                        <em>Tidak dapat diubah</em>
                    @else
                        <button type="button"
                                class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#statusModal{{ $laporan->id_laporans }}">
                            Update
                        </button>

                        <div class="modal fade" id="statusModal{{ $laporan->id_laporans }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.laporan.updateStatus', $laporan->id_laporans) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Status & Respon</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <label class="form-label">Pilih Status</label>
                                            <select name="status" class="form-select mb-3">
                                                <option value="Dilaporkan" {{ $laporan->status=='Dilaporkan'?'selected':'' }}>Dilaporkan</option>
                                                <option value="Diproses"   {{ $laporan->status=='Diproses'?'selected':'' }}>Diproses</option>
                                                <option value="Selesai"    {{ $laporan->status=='Selesai'?'selected':'' }}>Selesai</option>
                                                <option value="Dibatalkan" {{ $laporan->status=='Dibatalkan'?'selected':'' }}>Dibatalkan</option>
                                            </select>

                                            <label class="form-label">Pesan / Respon ke User</label>
                                            <textarea name="keterangan_update"
                                                      class="form-control"
                                                      rows="3"
                                                      placeholder="Tulis pesan Anda...">{{ old('keterangan_update', $laporan->keterangan_update) }}</textarea>

                                            <hr>

                                            <label class="form-label">Prioritas Final (opsional verifikasi)</label>
                                            <select name="prioritas_final" class="form-select">
                                                <option value="">- Tidak diubah -</option>
                                                @foreach($prioritasList as $pr)
                                                    <option value="{{ $pr }}" {{ ($laporan->prioritas_final==$pr)?'selected':'' }}>
                                                        {{ $pr }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted">Jika diisi, berarti prioritas sudah diverifikasi admin.</small>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
