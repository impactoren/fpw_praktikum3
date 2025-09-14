@extends('layouts.app')

@section('content')
<div>
    <h1>Kontak Kami</h1>
    <p>Silakan isi form berikut untuk mengirim pesan kepada kami.</p>

    <form onsubmit="handleSubmit(event)">
        <div>
            <label>Nama:</label><br>
            <input type="text" id="name" required>
        </div>
        <div>
            <label>Email:</label><br>
            <input type="email" id="email" required>
        </div>
        <div>
            <label>Pesan:</label><br>
            <textarea id="message" rows="4" required></textarea>
        </div>
        <button type="submit">Kirim Pesan</button>
    </form>
</div>

<script>
function handleSubmit(event) {
    event.preventDefault();
    alert("Terima kasih! Pesan Anda sudah terkirim.");
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('message').value = '';
}
</script>
@endsection
