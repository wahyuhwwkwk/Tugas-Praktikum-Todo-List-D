@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Jadwal Servis</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Ada kesalahan input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_kendaraan" class="form-label">Nama Kendaraan</label>
            <input type="text" name="nama_kendaraan" class="form-control" placeholder="Contoh: Honda Brio" required>
        </div>

        <div class="mb-3">
            <label for="jenis_servis" class="form-label">Jenis Servis</label>
            <textarea name="jenis_servis" class="form-control" rows="3" placeholder="Contoh: Ganti oli, cek rem, dsb"></textarea>
        </div>

        <div class="mb-3">
            <label for="tanggal_servis" class="form-label">Tanggal Servis</label>
            <input type="date" name="tanggal_servis" class="form-control">
        </div>

        <div class="mb-3">
            <label for="status_servis" class="form-label">Status Servis</label>
            <select name="status_servis" class="form-control" required>
                <option value="Belum Servis">Belum Servis</option>
                <option value="Sudah Servis">Sudah Servis</option>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="selesai" class="form-check-input" id="selesai">
            <label class="form-check-label" for="selesai">Tandai sebagai selesai</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
