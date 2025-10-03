{{-- Edit Modal --}}
<div class="modal fade" id="editAbsensiModal-{{ $absen->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('absensi.update', $absen->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">✏️ Edit Absensi — {{ $absen->id }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Karyawan</label>
                        <select name="karyawan_id" class="form-select" required>
                            <option value="">- pilih karyawan -</option>
                            @foreach ($karyawan as $k)
                                <option value="{{ $k->id }}"
                                    {{ ($showEditErrors ? old('karyawan_id') : old('karyawan_id', $absen->karyawan_id)) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nip }} — {{ $k->user->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        @if ($showEditErrors && $errors->has('karyawan_id'))
                            <div class="text-danger small mt-1">{{ $errors->first('karyawan_id') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ $showEditErrors ? old('tanggal') : old('tanggal', $absen->tanggal) }}" required>
                        @if ($showEditErrors && $errors->has('tanggal'))
                            <div class="text-danger small mt-1">{{ $errors->first('tanggal') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @php $statusList = ['Hadir','Izin','Sakit','Alpha']; @endphp
                            @foreach ($statusList as $s)
                                <option value="{{ $s }}"
                                    {{ ($showEditErrors ? old('status') : old('status', $absen->status)) == $s ? 'selected' : '' }}>
                                    {{ $s }}</option>
                            @endforeach
                        </select>
                        @if ($showEditErrors && $errors->has('status'))
                            <div class="text-danger small mt-1">{{ $errors->first('status') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Masuk (HH:MM)</label>
                        <input type="time" name="jam_masuk" class="form-control"
                            value="{{ $showEditErrors ? old('jam_masuk') : old('jam_masuk', $absen->jam_masuk) }}">
                        @if ($showEditErrors && $errors->has('jam_masuk'))
                            <div class="text-danger small mt-1">{{ $errors->first('jam_masuk') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jam Pulang (HH:MM)</label>
                        <input type="time" name="jam_pulang" class="form-control"
                            value="{{ $showEditErrors ? old('jam_pulang') : old('jam_pulang', $absen->jam_pulang) }}">
                        @if ($showEditErrors && $errors->has('jam_pulang'))
                            <div class="text-danger small mt-1">{{ $errors->first('jam_pulang') }}</div>
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
