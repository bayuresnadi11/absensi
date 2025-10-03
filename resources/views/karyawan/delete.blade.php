<div class="modal fade" id="deleteKaryawanModal-{{ $k->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
              <div class="modal-content">
                <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST">
                  @csrf
                  @method('DELETE')

                  <div class="modal-header">
                    <h5 class="modal-title text-danger">🗑️ Hapus Karyawan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p class="mb-0">Yakin ingin menghapus karyawan <strong>{{ $k->nip }} - {{ $k->user->name ?? '-' }}</strong> ?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
