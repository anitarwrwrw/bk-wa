<?php

namespace App\Http\Controllers;

use App\Models\StudentMaster;
use Illuminate\Http\Request;

class StudentMasterController extends Controller
{
    public function index()
    {
        $students = StudentMaster::paginate(10);
        return view('student_master.index', compact('students'));
    }

    public function create()
    {
        return view('student_master.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:255|unique:student_master,nis',
            'name' => 'required|string|max:255',
            'student_class' => 'required|string|max:100',
        ]);

        StudentMaster::create($request->all());

        return redirect()->route('student_master.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $student = StudentMaster::findOrFail($id);
        return view('student_master.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = StudentMaster::findOrFail($id);

        $request->validate([
            'nis' => 'required|string|max:255|unique:student_master,nis,' . $id,
            'name' => 'required|string|max:255',
            'student_class' => 'required|string|max:100',
        ]);

        $student->update($request->all());

        return redirect()->route('student_master.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        StudentMaster::findOrFail($id)->delete();
        return redirect()->route('student_master.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
