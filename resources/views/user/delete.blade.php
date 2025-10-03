          <div class="modal fade" id="deleteUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-sm modal-dialog-centered">
                  <div class="modal-content">
                      <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                          @csrf
                          @method('DELETE')

                          <div class="modal-header">
                              <h5 class="modal-title text-danger">🗑️ Hapus User</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                              <p class="mb-0">Yakin ingin menghapus <strong>{{ $user->name }}</strong> ?</p>
                          </div>
                          <div class="modal-footer">
                              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                              <button type="submit" class="btn btn-danger">Hapus</button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
