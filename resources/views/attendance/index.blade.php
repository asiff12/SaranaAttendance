@extends('layouts.app')
@section('title', 'Absen')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</div>
                    <div class="display-5 fw-bold" id="clock">{{ now()->format('H:i:s') }}</div>
                </div>

                <form method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Karyawan</label>
                        <select name="employee_id" id="employee_id" class="form-select form-select-lg" required>
                            <option value="">-- Pilih karyawan --</option>
                            @foreach ($employees->groupBy('site.name') as $siteName => $items)
                                <optgroup label="{{ $siteName }}">
                                    @foreach ($items as $e)
                                        <option value="{{ $e->id }}" @selected(old('employee_id') == $e->id)>
                                            {{ $e->employee_code }} - {{ $e->full_name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-sm-6">
                            <button type="submit" formaction="{{ route('attendance.checkin') }}"
                                    class="btn btn-success btn-lg w-100">Absen Masuk</button>
                        </div>
                        <div class="col-12 col-sm-6">
                            <button type="submit" formaction="{{ route('attendance.checkout') }}"
                                    class="btn btn-danger btn-lg w-100">Absen Pulang</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilan saja; waktu resmi tetap dicatat server
    setInterval(() => {
        document.getElementById('clock').textContent =
            new Date().toLocaleTimeString('id-ID', { hour12: false, timeZone: 'Asia/Jakarta' });
    }, 1000);
</script>
@endpush