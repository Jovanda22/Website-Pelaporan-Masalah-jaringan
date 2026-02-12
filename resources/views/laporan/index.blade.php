@extends('layouts.master')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-700">Daftar Laporan Saya</h2>
        <a href="{{ route('laporan.create') }}"
           class="px-3 py-2 bg-orange-500 text-white rounded-lg text-sm hover:bg-orange-600">
            + Tambah Laporan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif

    @if($laporans->isEmpty())
        <p class="text-gray-500 text-center">Belum ada laporan yang tersedia.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table table-sm table-bordered text-center align-middle text-sm w-auto mx-auto">
                <thead class="table-light">
                    <tr>
                        <th class="px-2 py-1">No</th>
                        <th class="px-2 py-1">Keterangan</th>
                        <th class="px-2 py-1">Prioritas (Prediksi)</th>
                        <th class="px-2 py-1">Prioritas (Final)</th>
                        <th class="px-2 py-1">Status</th>
                        <th class="px-2 py-1">Tanggal Lapor</th>
                        <th class="px-2 py-1">Tanggal Selesai</th>
                        <th class="px-2 py-1">Pesan Admin</th>
                        <th class="px-2 py-1">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($laporans as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-2 py-1">{{ $index + 1 }}</td>

                            <td class="px-2 py-1 text-start small"
                                style="max-width: 240px; white-space: normal; word-wrap: break-word;">
                                {{ $item->keterangan }}
                            </td>

                            <td class="px-2 py-1">{{ $item->prioritas_prediksi ?? '-' }}</td>
                            <td class="px-2 py-1">{{ $item->prioritas_final ?? '-' }}</td>

                            <td class="px-2 py-1">
                                <span class="badge
                                    @if($item->status == 'Diproses') bg-warning text-dark
                                    @elseif($item->status == 'Dilaporkan') bg-success
                                    @elseif($item->status == 'Dibatalkan') bg-danger
                                    @elseif($item->status == 'Selesai') bg-primary
                                    @else bg-secondary
                                    @endif">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="px-2 py-1">{{ $item->created_at?->format('d-m-Y') ?? '-' }}</td>
                            <td class="px-2 py-1">{{ $item->resolved_at?->format('d-m-Y') ?? '-' }}</td>

                            {{-- Pesan Admin --}}
                            <td class="px-2 py-1">
                                @if(!empty($item->keterangan_update))
                                    <button class="btn btn-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#pesanModal{{ $item->id_laporans }}">
                                        Pesan
                                    </button>

                                    <div class="modal fade" id="pesanModal{{ $item->id_laporans }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Pesan Admin</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body" style="white-space: pre-line;">
                                                    {{ $item->keterangan_update }}
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                                        Tutup
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-2 py-1">
                                @if($item->status == 'Dilaporkan')
                                    <form action="{{ route('laporan.batalkan', $item->id_laporans) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-warning btn-sm"
                                                onclick="return confirm('Yakin ingin membatalkan laporan ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    @endif
</div>
@endsection
