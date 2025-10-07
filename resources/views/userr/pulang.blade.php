<!-- Modal Absen Pulang -->
    <div class="modal fade" id="checkoutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-sign-out-alt me-2 text-warning"></i>Absen Pulang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('absen.checkout') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            <h6>Waktu Pulang</h6>
                            <div class="fw-bold text-warning" id="checkoutTime">{{ now()->format('H:i') }}</div>
                            <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</div>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan_pulang" class="form-label">Keterangan Pulang (Opsional)</label>
                            <textarea class="form-control" id="keterangan_pulang" name="keterangan_pulang" rows="2" placeholder="Contoh: Menyelesaikan laporan, rapat, dll."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white">Simpan Absen Pulang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
