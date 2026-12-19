<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between mb-3 d-print-none">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="card border shadow-sm" id="print_area">
        <div class="card-body p-4 p-md-5 px-2">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center">
                    <img src="/images/logo/logo-kivasya-medika-icon.svg" alt="kivasya-medika"
                        style="width: 30px; height: 30px; font-size:1.1rem">
                </div>
                <div>
                    <div class="fw-bold font-heading text-primary-emphasis lh-1">
                        Klinik Sehat
                    </div>
                    <div class="fw-normal text-primary-emphasis lh-1">
                        Medika
                    </div>
                </div>
            </div>
            <div class="text-center border-bottom pb-3 mb-4">
                <h4 class="fw-bold mb-0">Klinik Sehat Medika</h4>
                <div class="text-muted small">Alamat Klinik, Nomor telepon, email</div>
            </div>
            <div class="text-center pb-2 mb-3">
                <h6 class="mb-0">Rekam Medis Pasien</h6>
                <div class="small">No. {{ $record->record_number }}</div>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-6 col-md-3 text-muted">Nama Pasien</div>
                <div class="col-6 col-md-9 fw-semibold">: {{ $record->patient->name }}</div>

                <div class="col-6 col-md-3 text-muted">Tanggal Periksa</div>
                <div class="col-6 col-md-9">: {{ $record->created_at->translatedFormat('d M Y, H:i') }}</div>

                <div class="col-6 col-md-3 text-muted">Dokter</div>
                <div class="col-6 col-md-9">: {{ $record->dokter->user->name }}</div>
                <div class="col-6 col-md-3 text-muted">Poli</div>
                <div class="col-6 col-md-9">: {{ $record->registration->poli->poli_name }}</div>
            </div>

            {{-- Isi rekam medis --}}
            <div class="mb-3">
                <div class="fw-bold">Diagnosa</div>
                <div class="border rounded p-2" style="white-space: pre-line">{{ $record->diagnose }}</div>
            </div>
            <div class="mb-3">
                <div class="fw-bold">Resep / Tindakan</div>
                <div class="border rounded p-2" style="white-space: pre-line">{{ $record->prescription }}</div>
            </div>
            <div class="mb-5">
                <div class="fw-bold">Catatan</div>
                <div class="border rounded p-2" style="white-space: pre-line">{{ $record->note ?? '-' }}</div>
            </div>

            <div class="row">
                <div class="col-6 offset-6 text-center">
                    <div>{{ now()->translatedFormat('d M Y') }}</div>
                    <div class="mb-5">Dokter Pemeriksa,</div>
                    <div class="fw-bold text-decoration-underline">{{ $record->dokter->user->name }}</div>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
