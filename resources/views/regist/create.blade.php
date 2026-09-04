<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- <template id="patientCardTemplate"> --}}
    <div class="card border rounded-4 mb-2 patient-hit" data-id="" data-nama="" data-nik="" data-hp="">
        <div class="card-body p-3 d-flex align-items-center gap-3">
            <span
                class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold avatar-text"
                style="width: 42px; height: 42px">--</span>
            <div class="flex-grow-1">
                <div class="fw-semibold nama-text">-</div>
                <div class="text-muted small detail-text">-</div>
            </div>
            <span
                class="badge bg-primary-subtle text-primary-emphasis rounded-pill fw-normal status-badge d-none"></span>
            <i class="bi bi-chevron-right text-muted"></i>
        </div>
    </div>
    {{-- </template> --}}
</x-layout.main>
