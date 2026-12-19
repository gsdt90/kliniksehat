 <div class="card-body p-4">
     {{-- Tombol tampilkan User berdasarkan role dan pencarian --}}
     <form id="filterForm">
         @if (request('search'))
             <input type="hidden" name="search" value="{{ request('search') }}" />
         @endif
         <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
             <div class="btn-group" role="group">
                 <button type="submit" name="role" value=""
                     class="btn btn-sm rounded-pill me-1 {{ !request('role') ? 'btn-primary' : 'btn-outline-primary' }}">Semua
                     ({{ $totalAll }})
                 </button>
                 <button type="submit" name="role" value="administrator"
                     class="btn btn-sm rounded-pill me-1 {{ request('role') === 'administrator' ? 'btn-primary' : 'btn-outline-primary' }}">Admin
                     ({{ $totalAdmin }})
                 </button>
                 <button type="submit" name="role" value="staff admin"
                     class="btn btn-sm rounded-pill me-1 {{ request('role') === 'staff admin' ? 'btn-primary' : 'btn-outline-primary' }}">Staff
                     Admin
                     ({{ $totalStaff }})
                 </button>
                 <button type="submit" name="role" value="dokter"
                     class="btn btn-sm rounded-pill me-1 {{ request('role') === 'dokter' ? 'btn-primary' : 'btn-outline-primary' }}">Dokter
                     ({{ $totalDokter }})
                 </button>
             </div>

             <div class="position-relative" style="max-width:500px;">
                 <i class="bi bi-search text-muted position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                 <input type="search" id="search" name="search" class="form-control ps-5"
                     placeholder="Cari user..." autocomplete="off" />
             </div>
     </form>
 </div>
