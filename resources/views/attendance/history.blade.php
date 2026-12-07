@extends('layouts.app')
@section('title', 'Riwayat Absensi')

@section('content')
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.history') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Site</label>
                <select name="site_id" class="form-select">
                    <option value="">Semua site</option>
                    @foreach ($sites as $site)
                        <option value="{{ $site->id }}" @selected(request('site_id') == $site->id)>
                            {{ $site->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('attendance.history') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Site</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $a)
                    <tr>
                        <td>{{ $a->employee->full_name }}</td>
                        <td>{{ $a->employee->site->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->date)->format('d/m/Y') }}</td>
                        <td>{{ $a->check_in_at->format('H:i') }}</td>
                        <td>{{ $a->check_out_at?->format('H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $attendances->links() }}
</div>
@endsection