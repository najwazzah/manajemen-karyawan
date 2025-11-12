<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    // Menampilkan semua departemen
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    // Form tambah departemen
    public function create()
    {
        return view('departments.create');
    }

    // Simpan departemen baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_departemen' => 'required|max:100'
        ]);

        Department::create([
            'nama_departemen' => $request->nama_departemen
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Departemen berhasil ditambahkan!');
    }

    // Form edit departemen
    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    // Proses update departemen
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_departemen' => 'required|max:100'
        ]);

        $department = Department::findOrFail($id);
        $department->update([
            'nama_departemen' => $request->nama_departemen
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Departemen berhasil diperbarui!');
    }

    // Hapus departemen
    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        // Cek jika masih dipakai di employees
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')
                ->with('error', 'Tidak bisa dihapus karena masih digunakan oleh karyawan!');
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Departemen berhasil dihapus!');
    }
}
