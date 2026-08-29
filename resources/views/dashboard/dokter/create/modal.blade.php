{{-- Modal Untuk Tambah Dokter --}}
<div class="modal fade" id="doctorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Dokter</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('dokter.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Dokter</label>
                        <input type="text" name="name" id="name" class="form-control"
                            placeholder="dr. Nama Lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesialisasi / Poli</label>
                        <select id="poli" name="poli" class="form-select">
                            @foreach ($polis as $poli)
                                <option>{{ $poli->poli_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. STR</label>
                        <input type="text" class="form-control" placeholder="Nomor Surat Tanda Registrasi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jadwal Praktik</label>
                        <input type="text" class="form-control" placeholder="Contoh: Senin, Rabu, Jumat 08.00-12.00">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-klinik-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
