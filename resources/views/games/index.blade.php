@extends('layouts.app')

@section('content')
    <h2>Daftar Games</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('games.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Game" required>
        <input type="text" name="genre" placeholder="Genre" required>
        <input type="text" name="developer" placeholder="Developer" required>
        <button type="submit">Tambah Game</button>
    </form>

    <table border="1" cellpadding="10" style="margin-top:20px; width:100%;">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Genre</th>
            <th>Developer</th>
        </tr>
        @foreach($games as $game)
        <tr>
            <td>{{ $game->id }}</td>
            <td>{{ $game->nama }}</td>
            <td>{{ $game->genre }}</td>
            <td>{{ $game->developer }}</td>
        </tr>
        @endforeach
    </table>
@endsection
