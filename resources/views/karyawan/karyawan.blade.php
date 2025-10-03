@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
    @php
        $highlightId = session('highlight');
    @endphp

    <div class="page-header d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" id="btnToggleSidebar">☰</button>
            <h2 class="h5 mb-0">👨‍💼 Data Karyawan</h2>
        </div>

        <div>
            <form action="{{ route('karyawan.index') }}" method="GET" class="d-flex align-items-center">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari NIP, nama, jabatan..."
                    class="form-control form-control-sm me-2" style="min-width:220px;">
                <button class="btn btn-outline-primary btn-sm me-2" type="submit">Cari</button>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal"
                    data-bs-target="#createKaryawanModal">➕ Tambah</button>
            </form>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Table card --}}
    <div class="card-table">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:6%">#</th>
                        <th style="width:18%">NIP</th>
                        <th style="width:30%">Nama User</th>
                        <th style="width:20%">Jabatan</th>
                        <th style="width:16%">Departemen</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($karyawan as $k)
                        @php
                            $isHigh = $highlightId && $highlightId == $k->id;
                            $editOpenId = session('open_edit');
                            $showEditErrors = $editOpenId && $editOpenId == $k->id;
                        @endphp

                        <tr @class(['table-success' => $isHigh, 'align-middle' => true]) data-karyawan-id="{{ $k->id }}">
                            <td>{{ $k->id }}</td>
                            <td><strong>{{ $k->nip }}</strong></td>
                            <td class="text-start">
                                {{ $k->user->name ?? '-' }}
                                <div class="small text-muted">{{ $k->user->email ?? '' }}</div>
                            </td>
                            <td>{{ $k->jabatan }}</td>
                            <td>{{ $k->departemen }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <button title="Edit" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editKaryawanModal-{{ $k->id }}">✏️</button>
                                    <button title="Hapus" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteKaryawanModal-{{ $k->id }}">🗑️</button>
                                </div>
                            </td>
                        </tr>

                        @include('karyawan.edit')
                        @include('karyawan.create')
                        @include('karyawan.delete')

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- pagination --}}
        <div class="d-flex justify-content-end mt-3">
            {{ $karyawan->links() }}
        </div>
    </div>

    {{-- Create Modal --}}

    {{-- highlight animation --}}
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
                    var m = new bootstrap.Modal(document.getElementById('createKaryawanModal'));
                    m.show();
                @endif

                // open specific edit modal if validation failed on update
                @if (session('open_edit'))
                    var id = "{{ session('open_edit') }}";
                    var el = document.getElementById('editKaryawanModal-' + id);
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
