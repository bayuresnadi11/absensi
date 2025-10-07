 <!-- Modal Riwayat -->
 <div class="modal fade" id="riwayatModal" tabindex="-1">
     <div class="modal-dialog modal-xl">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title"><i class="fas fa-history me-2 text-primary"></i>Riwayat Absensi</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>
             <div class="modal-body">
                 @php
                     $riwayat = \App\Models\Absensi::where('karyawan_id', auth()->user()->karyawan->id)
                         ->orderBy('tanggal', 'desc')
                         ->limit(20)
                         ->get();
                 @endphp

                 @if ($riwayat->count() > 0)
                     <div class="table-responsive">
                         <table class="table table-sm table-striped table-hover">
                             <thead class="table-light">
                                 <tr>
                                     <th>Tanggal</th>
                                     <th>Status</th>
                                     <th>Jam Masuk</th>
                                     <th>Jam Pulang</th>
                                     <th>Keterangan</th>
                                     <th>Tanda Tangan</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @foreach ($riwayat as $absen)
                                     <tr>
                                         <td>
                                             <strong>{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d/m/Y') }}</strong>
                                             <br>
                                             <small
                                                 class="text-muted">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('l') }}</small>
                                         </td>
                                         <td>
                                             @if ($absen->status == 'hadir')
                                                 <span class="badge bg-success">Hadir</span>
                                             @elseif($absen->status == 'terlambat')
                                                 <span class="badge bg-warning">Terlambat</span>
                                             @else
                                                 <span class="badge bg-secondary">{{ ucfirst($absen->status) }}</span>
                                             @endif
                                         </td>
                                         <td>
                                             <span
                                                 class="fw-bold {{ $absen->status == 'terlambat' ? 'text-danger' : 'text-success' }}">
                                                 {{ $absen->jam_masuk ?? '-' }}
                                             </span>
                                         </td>
                                         <td>
                                             <span class="fw-bold text-primary">
                                                 {{ $absen->jam_pulang ?? '-' }}
                                             </span>
                                         </td>
                                         <td>
                                             <small class="text-muted">
                                                 {{ $absen->keterangan ?: '-' }}
                                             </small>
                                         </td>
                                         <td>
                                             @if ($absen->tanda_tangan)
                                                 <div class="text-center">
                                                     <img src="{{ $absen->tanda_tangan }}" alt="Tanda Tangan"
                                                         class="signature-thumbnail"
                                                         style="max-width: 80px; max-height: 40px; border: 1px solid #ddd; border-radius: 4px; padding: 2px; background: white;">
                                                     <br>
                                                     <small class="text-muted mt-1">Tersimpan</small>
                                                 </div>
                                             @else
                                                 <span class="badge bg-secondary">Tidak ada</span>
                                             @endif
                                         </td>
                                     </tr>
                                 @endforeach
                             </tbody>
                         </table>
                     </div>
                 @else
                     <div class="text-center py-5">
                         <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                         <h5 class="text-muted">Belum ada riwayat absensi</h5>
                         <p class="text-muted">Mulai lakukan absensi untuk melihat riwayat di sini</p>
                     </div>
                 @endif
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                     <i class="fas fa-times me-1"></i> Tutup
                 </button>
             </div>
         </div>
     </div>
 </div>
 <!-- Info Summary -->
 <div class="row mt-3">
     <div class="col-md-12">
         <div class="alert alert-info">
             <i class="fas fa-info-circle me-2"></i>
             Menampilkan <strong>{{ $riwayat->count() }}</strong> riwayat absensi terbaru
         </div>
     </div>
 </div>
