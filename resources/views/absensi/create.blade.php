{{-- Create Modal --}}
<div class="modal fade" id="createAbsensiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('absensi.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">➕ Tambah Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Karyawan</label>
                        <select name="karyawan_id" class="form-select" required>
                            <option value="">- pilih karyawan -</option>
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('karyawan_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nip }} — {{ $k->user->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        @if (old('_modal') === 'create' && $errors->has('karyawan_id'))
                            <div class="text-danger small mt-1">{{ $errors->first('karyawan_id') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal') ?? date('Y-m-d') }}" required>
                        @if (old('_modal') === 'create' && $errors->has('tanggal'))
                            <div class="text-danger small mt-1">{{ $errors->first('tanggal') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach (['Hadir', 'Izin', 'Sakit', 'Alpha'] as $s)
                                <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>
                                    {{ $s }}</option>
                            @endforeach
                        </select>
                        @if (old('_modal') === 'create' && $errors->has('status'))
                            <div class="text-danger small mt-1">{{ $errors->first('status') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk') }}">
                        @if (old('_modal') === 'create' && $errors->has('jam_masuk'))
                            <div class="text-danger small mt-1">{{ $errors->first('jam_masuk') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Pulang</label>
                        <input type="time" name="jam_pulang" class="form-control" value="{{ old('jam_pulang') }}">
                        @if (old('_modal') === 'create' && $errors->has('jam_pulang'))
                            <div class="text-danger small mt-1">{{ $errors->first('jam_pulang') }}</div>
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
