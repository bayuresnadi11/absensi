@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
    @php
        $highlightId = session('highlight');
    @endphp

    <div class="page-header d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" id="btnToggleSidebar">☰</button>
            <h2 class="h5 mb-0">📋 Daftar User</h2>
        </div>

        <div>
            <form action="{{ route('users.index') }}" method="GET" class="d-flex align-items-center">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                    class="form-control form-control-sm me-2" style="min-width:180px;">
                <button class="btn btn-outline-primary btn-sm me-2" type="submit">Cari</button>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal"
                    data-bs-target="#createUserModal">➕ Tambah User</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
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
                        <th style="width:22%">Nama</th>
                        <th style="width:22%">Email</th>
                        <th style="width:18%">Dibuat</th>
                        <th style="width:12%">Role</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $isHigh = $highlightId && $highlightId == $user->id;
                            $editOpenId = session('open_edit');
                            $showEditErrors = $editOpenId && $editOpenId == $user->id;
                        @endphp

                        <tr @class(['table-success' => $isHigh, 'align-middle' => true]) data-user-id="{{ $user->id }}">
                            <td>{{ $user->id }}</td>
                            <td class="text-start"><strong>{{ $user->name }}</strong></td>
                            <td class="text-start">
                                <div class="text-truncate" style="max-width:240px;">{{ $user->email }}</div>
                            </td>
                            <td>
                                <div class="small text-muted">
                                    {{ $user->created_at->format('d M Y') }}
                                </div>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ ucfirst($user->role) }}</span></td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <button title="Edit" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editUserModal-{{ $user->id }}">✏️</button>
                                    <button title="Hapus" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteUserModal-{{ $user->id }}">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        @include('user.edit')
                        @include('user.delete')
                        {{-- Create Modal --}}
                        @include('user.create')

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-end mt-3">
            {{ $users->links() }}
        </div>
    </div>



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
                // open create modal if validation failed
                @if (old('_modal') === 'create')
                    var m = new bootstrap.Modal(document.getElementById('createUserModal'));
                    m.show();
                @endif

                // open specific edit modal if validation failed
                @if (session('open_edit'))
                    var id = "{{ session('open_edit') }}";
                    var modalEl = document.getElementById('editUserModal-' + id);
                    if (modalEl) {
                        var m2 = new bootstrap.Modal(modalEl);
                        m2.show();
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

                // toggle sidebar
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
