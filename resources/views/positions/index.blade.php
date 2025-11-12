@extends('layouts.app')

@section('title', 'Daftar Jabatan')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Jabatan</h2>

    <a href="{{ route('positions.create') }}" class="btn btn-primary mb-3">Tambah Jabatan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($positions as $pos)
                <tr>
                    <td>{{ $pos->nama }}</td>
                    <td>
                        <a href="{{ route('positions.edit', $pos->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('positions.destroy', $pos->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
