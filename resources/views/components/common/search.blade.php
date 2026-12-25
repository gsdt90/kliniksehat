 <div class="card-body p-4">
     {{-- Tombol tampilkan User berdasarkan role dan pencarian --}}
     <form id="filterForm">
         @if (request('search'))
             <input type="hidden" name="search" value="{{ request('search') }}" />
         @endif
         <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
             <div class="d-flex flex-wrap gap-2">
                 <button type="submit" name="role" value=""
                     class="btn btn-sm rounded-pill me-1 {{ !request('role') ? 'btn-primary' : 'btn-outline-primary' }}">Semua
                     ({{ $totalAll }})
                 </button>
                 @foreach ($roles as $role)
                     <button type="submit" name="role" value="{{ $role->name }}"
                         class="btn btn-sm rounded-pill me-1 {{ request('role') === $role->name ? 'btn-primary' : 'btn-outline-primary' }}">{{ $role->name }}
                         ({{ $role->user_count }})
                     </button>
                 @endforeach
             </div>

             <div class="position-relative w-100" style="max-width:500px;">
                 <i class="bi bi-search text-muted position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                 <input type="search" id="search" name="search" class="form-control ps-5"
                     placeholder="Cari user..." autocomplete="off" />
             </div>
     </form>
 </div>
