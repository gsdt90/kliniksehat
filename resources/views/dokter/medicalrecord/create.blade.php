<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Catat diagnosis dan resep untuk pasien yang sedang diperiksa</div>
        </div>
    </div>
    <div class="col-8">
        <div class="card border bg-primary-subtle rounded-4 mb-3">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <span
                    class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                    style="width:44px;height:44px;">FA</span>
                <div class="flex-grow-1">
                    <div class="fw-semibold text-primary-emphasis">{{ $registration->patient->name }}</div>
                    <div class="text-primary-emphasis small"> Poli {{ $registration->poli->poli_name }} ·
                        {{ $registration->registration_time->format('H:i') }} · Keluhan: {{ $registration->complaint }}
                    </div>
                </div>
            </div>
        </div>

        <form action="/pasien/{{ $registration->uuid }}/rekammedis" method="POST">
            @csrf
            <div class="card border shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-medium">Diagnosis</label>
                            <textarea class="form-control" name="diagnose" rows="2" placeholder="Contoh: ISPA ringan (J06.9)"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-medium">Resep Obat</label>
                            <textarea class="form-control" name="prescription" rows="3"
                                placeholder="Contoh: Paracetamol 500mg 3x1, Vitamin C 1x1"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-medium">Catatan Tambahan</label>
                            <textarea class="form-control" name="note" rows="2" placeholder="Anjuran istirahat, kontrol ulang, dsb"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">
                {{-- <button type="button" class="btn btn-outline-secondary rounded-pill px-4">Simpan sebagai Draf</button> --}}
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i
                        class="bi bi-check2-circle me-1"></i>Simpan &amp; Selesaikan Kunjungan</button>
            </div>
        </form>
    </div>
</x-layout.main>
