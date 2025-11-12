@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 fw-bold">Data Karyawan</h2>

    {{-- Tombol Tambah --}}
    <a href="{{ route('employees.create') }}" class="btn btn-success mb-3">+ Tambah Karyawan</a>

    {{-- Form Pencarian & Filter --}}
    <form method="GET" action="{{ route('employees.index') }}" class="row mb-3 g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                placeholder="Cari nama / email..." value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="departemen_id" class="form-select">
                <option value="">Semua Departemen</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}"
                        {{ request('departemen_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->nama_departemen }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="position_id" class="form-select">
                <option value="">Semua Jabatan</option>
                @foreach ($positions as $pos)
                    <option value="{{ $pos->id }}"
                        {{ request('position_id') == $pos->id ? 'selected' : '' }}>
                        {{ $pos->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($employees->count())
        <div class="alert alert-info">Jumlah karyawan: {{ $employees->count() }}</div>
    @endif

    {{-- Tabel Data --}}
    <div class="card p-3">
        <table class="table table-bordered table-dark-pink text-center align-middle" style="border: 2px solid red;">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th width="140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td style="border: 1px solid blue;">{{ $emp->nama }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->department->nama_departemen ?? '-' }}</td>
                        <td>{{ $emp->position->nama ?? '-' }}</td>
                        <td>{{ ucfirst($emp->status) }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus karyawan ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-pink btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>

                    </tr>
                @empty
                    <tr>
                        <td style="border: 1px solid blue;">Tes</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $employees->withQueryString()->links() }}
    </div>

</div>
@endsection