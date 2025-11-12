@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Karyawan</h2>
    <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ $employee->nama }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" value="{{ $employee->nomor_telepon }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ $employee->tanggal_lahir }}" class="form-control" required>
        </div>

        <div class="col-12">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $employee->alamat }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ $employee->tanggal_masuk }}" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Departemen</label>
            <select name="departemen_id" class="form-select" required>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" {{ $employee->departemen_id == $dept->id ? 'selected' : '' }}>
                        {{ $dept->nama_departemen }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Jabatan</label>
            <select name="position_id" class="form-select" required>
                @foreach ($positions as $pos)
                    <option value="{{ $pos->id }}" 
                        {{ $employee->position_id == $pos->id ? 'selected' : '' }}>
                        {{ $pos->nama }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="aktif" {{ $employee->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $employee->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection