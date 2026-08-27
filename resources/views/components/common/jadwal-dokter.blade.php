@props(['days'])
<template id="jadwalRowTemplate">
    <div class="row g-2 align-items-center jadwal-row">
        <div class="col-5 col-md-5">
            <select name="schedules[__INDEX__][day_of_week]"
                class="form-select form-select-sm field-day_of_week @error('day_of_week') is-invalid @enderror" required>
                <option value="" selected disabled>Hari</option>
                @foreach ($days as $day)
                    <option value="{{ $day }}">{{ $day }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-3 col-md-3">
            <input type="time" name="schedules[__INDEX__][start_time]"
                class="form-control form-control-sm field-start_time
                                @error('start_time') is-invalid @enderror"
                required>
        </div>
        <div class="col-3 col-md-3">
            <input type="time" name="schedules[__INDEX__][end_time]"
                class="form-control form-control-sm field-end_time @error('end_time') is-invalid @enderror" required>
        </div>
        <div class="col-1 text-end">
            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-jadwal-btn"><i
                    class="bi bi-trash3"></i></button>
        </div>
    </div>
</template>
