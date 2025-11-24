@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Master Data Siswa</h2>

    <a href="{{ route('student_master.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->student_class }}</td>
                <td>
                    <a href="{{ route('student_master.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('student_master.destroy', $s->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus siswa ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $students->links() }}
</div>
@endsection
