@extends('layouts.master')

@section('title', 'Kelola Laporan')

@section('content')
<div class="container mt-5">
    <h2 class="mb-3">Kelola Laporan</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr class="text-center">
                    <th>ID</th>
                    <th>Pelapor</th>
                    <th>Keterangan</th>
                    <th>Prioritas Prediksi</th>
                    <th>Prioritas Final</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Selesai</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporans as $lap)
                    <tr>
                        <td class="text-center">{{ $lap->id }}</td>
                        <td>{{ $lap->user->name ?? '-' }}</td>

                        <td style="max-width: 320px; white-space: normal; word-wrap: break-word;">
                            {{ $lap->keterangan }}
                        </td>

                        <td class="text-center">{{ $lap->prioritas_prediksi ?? '-' }}</td>
                        <td class="text-center">{{ $lap->prioritas_final ?? '-' }}</td>

                        <td class="text-center">
                            <span class="badge
                                @if($lap->status == 'Dilaporkan') bg-success
                                @elseif($lap->status == 'Diproses') bg-warning text-dark
                                @elseif($lap->status == 'Selesai') bg-primary
                                @elseif($lap->status == 'Dibatalkan') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ $lap->status }}
                            </span>
                        </td>

                        <td class="text-center">{{ $lap->created_at?->format('d-m-Y') }}</td>
                        <td class="text-center">
    @if($lap->status === 'Selesai' && $lap->resolved_at)
        <span class="badge bg-primary">
            {{ $lap->resolved_at->format('d-m-Y') }}
        </span>
    @elseif($lap->status === 'Dibatalkan' && $lap->resolved_at)
        <span class="badge bg-danger">
            {{ $lap->resolved_at->format('d-m-Y') }}
        </span>
    @else
        <span class="text-muted">-</span>
    @endif
</td>

                        <td class="text-center">
                            @if($lap->lampiran)
                                <img src="{{ asset('storage/'.$lap->lampiran) }}"
                                     alt="Foto"
                                     width="55" height="55"
                                     style="object-fit: cover; cursor:pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#fotoModal{{ $lap->id }}">

                                <div class="modal fade" id="fotoModal{{ $lap->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('storage/'.$lap->lampiran) }}" class="img-fluid" alt="Foto Besar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('laporan.show', $lap->id) }}" class="btn btn-sm btn-secondary">
                                Detail
                            </a>

                            @if($lap->status != 'Dibatalkan')
                                <button type="button"
                                        class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#statusModal{{ $lap->id }}">
                                    Update
                                </button>

                                <div class="modal fade" id="statusModal{{ $lap->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.laporan.updateStatus', $lap->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Update Status & Verifikasi Prioritas</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select mb-3">
                                                        <option value="Dilaporkan" {{ $lap->status=='Dilaporkan'?'selected':'' }}>Dilaporkan</option>
                                                        <option value="Diproses"   {{ $lap->status=='Diproses'?'selected':'' }}>Diproses</option>
                                                        <option value="Selesai"    {{ $lap->status=='Selesai'?'selected':'' }}>Selesai</option>
                                                        <option value="Dibatalkan" {{ $lap->status=='Dibatalkan'?'selected':'' }}>Dibatalkan</option>
                                                    </select>

                                                    <label class="form-label">Pesan Admin (opsional)</label>
                                                    <textarea name="keterangan_update" class="form-control mb-3" rows="3"
                                                              placeholder="Tulis pesan untuk pelapor...">{{ old('keterangan_update', $lap->keterangan_update) }}</textarea>

                                                    <label class="form-label">Prioritas Final (opsional)</label>
                                                    <select name="prioritas_final" class="form-select">
                                                        <option value="">- Tidak diubah -</option>
                                                        <option value="Sangat Krisis" {{ $lap->prioritas_final=='Sangat Krisis'?'selected':'' }}>Sangat Krisis</option>
                                                        <option value="Tinggi"        {{ $lap->prioritas_final=='Tinggi'?'selected':'' }}>Tinggi</option>
                                                        <option value="Sedang"        {{ $lap->prioritas_final=='Sedang'?'selected':'' }}>Sedang</option>
                                                        <option value="Rendah"        {{ $lap->prioritas_final=='Rendah'?'selected':'' }}>Rendah</option>
                                                    </select>
                                                    <small class="text-muted">Jika diisi, prioritas dianggap sudah diverifikasi admin.</small>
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
                    <tr><td colspan="10" class="text-center">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
