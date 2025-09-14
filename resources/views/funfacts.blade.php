@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Fun Facts Aplikasi Books & Games</h1>
    <p>Aplikasi ini dibuat untuk mempermudah pengguna menemukan info buku dan game favorit mereka. Selain itu, kami ingin memberikan hiburan berupa fakta menarik terkait buku dan game.</p>

    <h3>Fun Fact Hari Ini:</h3>
    <div id="funFact" style="font-size:1.2em; margin:20px 0; padding:15px; border:1px solid #ccc; border-radius:10px;">
        Klik tombol di bawah untuk melihat fakta unik!
    </div>
    <button class="btn btn-primary" onclick="showFunFact()">Tampilkan Fun Fact Baru</button>
</div>

<script>
const funFacts = [
    "Buku 'Harry Potter' diterjemahkan ke dalam lebih dari 80 bahasa.",
    "Game 'Minecraft' awalnya dibuat oleh satu orang programmer saja.",
    "Novel 'The Hobbit' awalnya dianggap terlalu rumit oleh penerbit pertama.",
    "Super Mario pertama kali muncul di game Donkey Kong tahun 1981.",
    "Buku 'Game of Thrones' memiliki peta dunia yang sangat detail untuk membangun ceritanya."
];

function showFunFact() {
    const randomIndex = Math.floor(Math.random() * funFacts.length);
    document.getElementById('funFact').innerText = funFacts[randomIndex];
}
</script>
@endsection
