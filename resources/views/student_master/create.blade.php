@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Siswa</h2>

    <form action="{{ route('student_master.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>NIS</label>
            <input type="text" name="nis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="student_class" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('student_master.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
