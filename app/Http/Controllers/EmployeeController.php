<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;

class EmployeeController extends Controller
{
    // Menampilkan semua karyawan
    public function index(Request $request)
    {
        $departments = Department::all();
        $positions = Position::all();

        $search = $request->search;
        $dept = $request->departemen_id;
        $pos = $request->position_id;

        $employees = Employee::with(['department', 'position'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            })
            ->when($dept, function ($query) use ($dept) {
                $query->where('departemen_id', $dept);
            })
            ->when($pos, function ($query) use ($pos) {
                $query->where('position_id', $pos);
            })
            ->paginate(5); // tampil 5 per halaman

        return view('employees.index', compact('employees', 'departments', 'positions'));
    }


    // Menampilkan form tambah karyawan
    public function create()
    {
        $departments = Department::all();
        $positions = Position::all();
        return view('employees.create', compact('departments', 'positions'));
    }

    // Menyimpan data karyawan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email',
            'nomor_telepon' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'departemen_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
                        ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $departments = Department::all();
        $positions = Position::all();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    // Menyimpan perubahan data karyawan
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email,' . $id,
            'nomor_telepon' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'departemen_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($validated);

        return redirect()->route('employees.index')
                        ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')
                        ->with('success', 'Data karyawan berhasil dihapus.');
    }

}
