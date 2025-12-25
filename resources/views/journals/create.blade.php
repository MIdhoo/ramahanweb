<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurnal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
        }

        header {
            background: #1f2937;
            color: white;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 6px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #1e40af;
        }

        .alert {
            margin-top: 15px;
            padding: 10px;
            display: none;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

<header>
    <div>📘 Jurnal Teknologi</div>
    <a href="/dashboard">⬅ Kembali</a>
</header>

<div class="container">
    <h2>Tambah Jurnal Baru</h2>

    <div id="alert" class="alert"></div>

    <form id="journalForm">
        <label>Judul</label>
        <input type="text" id="judul" required>

        <label>Abstrak</label>
        <textarea id="abstrak" rows="4" required></textarea>

        <label>Penulis</label>
        <input type="text" id="penulis" required>

        <label>Tanggal</label>
        <input type="date" id="tanggal" required>

        <button type="submit">Simpan Jurnal</button>
    </form>
</div>

<script>
const token = localStorage.getItem('token');
const form = document.getElementById('journalForm');
const alertBox = document.getElementById('alert');

form.addEventListener('submit', function (e) {
    e.preventDefault();

    fetch('http://127.0.0.1:8000/api/journals', {
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            judul: document.getElementById('judul').value,
            abstrak: document.getElementById('abstrak').value,
            penulis: document.getElementById('penulis').value,
            tanggal: document.getElementById('tanggal').value
        })
    })
    .then(res => res.json())
    .then(res => {
        alertBox.style.display = 'block';
        alertBox.className = 'alert success';
        alertBox.innerText = '✅ Jurnal berhasil ditambahkan';

        setTimeout(() => {
            window.location.href = '/dashboard';
        }, 1200);
    })
    .catch(() => {
        alertBox.style.display = 'block';
        alertBox.className = 'alert error';
        alertBox.innerText = '❌ Gagal menyimpan jurnal';
    });
});
</script>

</body>
</html>
