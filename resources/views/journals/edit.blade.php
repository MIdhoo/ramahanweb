@extends('layout.app')

@section('title','Edit Jurnal')

@section('content')
<h2>Edit Jurnal</h2>

<form id="editForm">
    <label>Judul</label>
    <input type="text" id="judul">

    <label>Abstrak</label>
    <textarea id="abstrak"></textarea>

    <label>Penulis</label>
    <input type="text" id="penulis">

    <label>Tanggal</label>
    <input type="date" id="tanggal">

    <button class="btn btn-primary">Simpan</button>
</form>

<script>
const uuid = window.location.pathname.split('/')[2];

async function loadDetail() {
    const res = await fetch('/api/journals/' + uuid);
    const j = (await res.json()).data;

    judul.value = j.judul;
    abstrak.value = j.abstrak;
    penulis.value = j.penulis;
    tanggal.value = j.tanggal;
}

document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    await fetch('/api/journals/' + uuid, {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + localStorage.getItem('token'),
            'Accept': 'application/json'
        },
        body: new URLSearchParams({
            _method: 'PUT',
            judul: judul.value,
            abstrak: abstrak.value,
            penulis: penulis.value,
            tanggal: tanggal.value
        })
    });

    window.location.href = '/dashboard';
});

loadDetail();
</script>
@endsection
