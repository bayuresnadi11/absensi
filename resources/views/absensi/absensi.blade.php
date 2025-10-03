@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
    @php $highlightId = session('highlight'); @endphp

    <div class="page-header d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" id="btnToggleSidebar">☰</button>
            <h2 class="h5 mb-0">🕒 Data Absensi</h2>
        </div>

        <div>
            <form action="{{ route('absensi.index') }}" method="GET" class="d-flex align-items-center">
                <input type="search" name="q" value="{{ request('q') }}"
                    placeholder="Cari karyawan, tanggal, status..." class="form-control form-control-sm me-2"
                    style="min-width:220px;">
                <button class="btn btn-outline-primary btn-sm me-2" type="submit">Cari</button>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal"
                    data-bs-target="#createAbsensiModal">➕ Tambah</button>
            </form>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table card --}}
    <div class="card-table">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:6%">#</th>
                        <th style="width:22%">Karyawan</th>
                        <th style="width:16%">Tanggal</th>
                        <th style="width:14%">Status</th>
                        <th style="width:14%">Jam Masuk</th>
                        <th style="width:14%">Jam Pulang</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $absen)
                        @php
                            $isHigh = $highlightId && $highlightId == $absen->id;
                            $editOpenId = session('open_edit');
                            $showEditErrors = $editOpenId && $editOpenId == $absen->id;
                        @endphp

                        <tr @class(['table-success' => $isHigh, 'align-middle' => true]) data-absen-id="{{ $absen->id }}">
                            <td>{{ $absen->id }}</td>
                            <td class="text-start">
                                <strong>{{ $absen->karyawan->user->name ?? ($absen->karyawan->nip ?? '-') }}</strong>
                                <div class="small text-muted">{{ $absen->karyawan->nip ?? '' }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</td>
                            <td>{{ $absen->status }}</td>
                            <td>{{ $absen->jam_masuk ?? '-' }}</td>
                            <td>{{ $absen->jam_pulang ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editAbsensiModal-{{ $absen->id }}">✏️</button>
                                    <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteAbsensiModal-{{ $absen->id }}">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        @include('absensi.edit')
                        @include('absensi.create')
                        @include('absensi.delet')

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- pagination --}}
        <div class="d-flex justify-content-end mt-3">
            {{ $absensis->links() }}
        </div>
    </div>
    @push('styles')
        <style>
            @keyframes flash-highlight {
                0% {
                    background-color: #fffbe6;
                }

                50% {
                    background-color: #fff3c4;
                }

                100% {
                    background-color: transparent;
                }
            }

            tr.table-success {
                animation: flash-highlight 1.6s ease-in-out;
                transition: background-color 0.4s;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // open create modal if validation failed on create
                @if (old('_modal') === 'create')
                    var m = new bootstrap.Modal(document.getElementById('createAbsensiModal'));
                    m.show();
                @endif

                // open specific edit modal if validation failed on update
                @if (session('open_edit'))
                    var id = "{{ session('open_edit') }}";
                    var el = document.getElementById('editAbsensiModal-' + id);
                    if (el) {
                        var mm = new bootstrap.Modal(el);
                        mm.show();
                    }
                @endif

                // scroll to highlighted row
                (function() {
                    const highlight = document.querySelector('tr.table-success');
                    if (highlight) {
                        highlight.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                })();

                // sidebar toggle
                const btn = document.getElementById('btnToggleSidebar');
                if (btn) {
                    btn.addEventListener('click', function() {
                        document.querySelector('.sidebar').classList.toggle('show');
                    });
                }
            });
        </script>
    @endpush

@endsection
