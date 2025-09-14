@extends('layouts.app')

@section('content')
    <h2>Daftar Buku</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <input type="text" name="judul" placeholder="Judul" required>
        <input type="text" name="pengarang" placeholder="Pengarang" required>
        <input type="text" name="penerbit" placeholder="Penerbit" required>
        <button type="submit">Tambah Buku</button>
    </form>

    <table border="1" cellpadding="10" style="margin-top:20px; width:100%;">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
        </tr>
        @foreach($bukus as $buku)
        <tr>
            <td>{{ $buku->id }}</td>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->pengarang }}</td>
            <td>{{ $buku->penerbit }}</td>
        </tr>
        @endforeach
    </table>
@endsection
