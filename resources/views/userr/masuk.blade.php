
    <!-- Modal Absen Masuk -->
    <div class="modal fade" id="absenModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-sign-in-alt me-2 text-success"></i>Absen Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="absenForm" action="{{ route('absen.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            <h6>Waktu Absensi</h6>
                            <div class="fw-bold text-primary" id="modalTime">{{ now()->format('H:i') }}</div>
                            <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</div>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Meeting pagi, tugas lapangan, dll."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Tanda Tangan 
                                <span class="signature-required">*</span>
                                <small class="text-muted">(Wajib)</small>
                            </label>
                            <div class="signature-container mb-2" id="signatureContainer">
                                <canvas id="signaturePad"></canvas>
                                <div class="signature-placeholder" id="signaturePlaceholder">
                                    Gambar tanda tangan Anda di sini...
                                </div>
                            </div>
                            <input type="hidden" name="tanda_tangan" id="tandaTangan" required>
                            <div class="form-text text-danger d-none" id="signatureError">
                                <i class="fas fa-exclamation-circle me-1"></i> Tanda tangan wajib diisi
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSignature()">
                                <i class="fas fa-eraser me-1"></i>Hapus Tanda Tangan
                            </button>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success" id="submitAbsenBtn" disabled>
                            <i class="fas fa-check me-1"></i>Simpan Absensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>