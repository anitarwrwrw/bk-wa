@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Data Siswa</h2>

    <form action="{{ route('student_master.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="nis" class="form-control" value="{{ $student->nis }}" required>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="student_class" class="form-control" value="{{ $student->student_class }}" required>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('student_master.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
