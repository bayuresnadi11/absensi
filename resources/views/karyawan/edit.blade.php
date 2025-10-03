<div class="modal fade" id="editKaryawanModal-{{ $k->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <form action="{{ route('karyawan.update', $k->id) }}" method="POST">
                  @csrf
                  @method('PUT')

                  <div class="modal-header">
                    <h5 class="modal-title">✏️ Edit Karyawan — {{ $k->nip }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>

                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">NIP</label>
                      <input type="text" name="nip" class="form-control"
                        value="{{ $showEditErrors ? old('nip') : old('nip', $k->nip) }}" required>
                      @if($showEditErrors && $errors->has('nip'))
                        <div class="text-danger small mt-1">{{ $errors->first('nip') }}</div>
                      @endif
                    </div>

                    <div class="mb-3">
                      <label class="form-label">User (opsional)</label>
                      <select name="user_id" class="form-select">
                        <option value="">- pilih user -</option>
                        @foreach($users as $u)
                          <option value="{{ $u->id }}"
                            {{ ($showEditErrors ? old('user_id') : old('user_id', $k->user_id)) == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                          </option>
                        @endforeach
                      </select>
                      @if($showEditErrors && $errors->has('user_id'))
                        <div class="text-danger small mt-1">{{ $errors->first('user_id') }}</div>
                      @endif
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Jabatan</label>
                      <input type="text" name="jabatan" class="form-control"
                        value="{{ $showEditErrors ? old('jabatan') : old('jabatan', $k->jabatan) }}" required>
                      @if($showEditErrors && $errors->has('jabatan'))
                        <div class="text-danger small mt-1">{{ $errors->first('jabatan') }}</div>
                      @endif
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Departemen</label>
                      <input type="text" name="departemen" class="form-control"
                        value="{{ $showEditErrors ? old('departemen') : old('departemen', $k->departemen) }}" required>
                      @if($showEditErrors && $errors->has('departemen'))
                        <div class="text-danger small mt-1">{{ $errors->first('departemen') }}</div>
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
