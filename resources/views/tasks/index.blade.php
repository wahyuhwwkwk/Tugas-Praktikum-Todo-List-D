@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Jadwal Servis Kendaraan</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-success mb-4">+ Tambah Jadwal</a>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('tasks.index') }}" class="row mb-4">
        <div class="col-md-4">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">-- Semua --</option>
                <option value="Belum Servis" {{ request('status') == 'Belum Servis' ? 'selected' : '' }}>Belum Servis</option>
                <option value="Sudah Servis" {{ request('status') == 'Sudah Servis' ? 'selected' : '' }}>Sudah Servis</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>Tanggal Servis</label>
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Tasks Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Kendaraan</th>
                <th>Jenis Servis</th>
                <th>Tanggal Servis</th>
                <th>Status</th>
                <th>Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->nama_kendaraan }}</td>
                    <td>{{ $task->jenis_servis }}</td>
                    <td>{{ $task->tanggal_servis ? \Carbon\Carbon::parse($task->tanggal_servis)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $task->status_servis }}
                        </span>
                    </td>
                    <td>
                        <input type="checkbox" disabled {{ $task->selesai ? 'checked' : '' }}>
                    </td>
                    <td>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data servis ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada jadwal servis.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
