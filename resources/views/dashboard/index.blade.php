<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Jurnal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .nav-links a {
            padding: 10px 20px;
            color: #555;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: #f3f4f6;
            color: #667eea;
        }

        .btn-logout {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .container {
            padding: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .welcome-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInDown 0.6s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-section h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .welcome-section p {
            color: #666;
            font-size: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        .stat-info h3 {
            font-size: 28px;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
            font-size: 14px;
        }

        .top-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            animation: fadeIn 0.6s ease 0.4s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .top-action h2 {
            color: white;
            font-size: 24px;
        }

        .btn-add {
            padding: 14px 28px;
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: white;
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.6s ease 0.6s both;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            color: #555;
            font-weight: 600;
            padding: 16px;
            text-align: left;
            border-bottom: 2px solid #e5e7eb;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 18px 16px;
            border-bottom: 1px solid #f3f4f6;
            color: #333;
        }

        tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: #f9fafb;
            transform: scale(1.01);
        }

        .btn-edit {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .top-action {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <div class="logo-icon">📚</div>
        <span>Jurnal Teknologi</span>
    </div>
    <div class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/login" onclick="logout()" class="btn-logout">Logout</a>
    </div>
</header>

<div class="container">
    <div class="welcome-section">
        <h1>Selamat Datang! 👋</h1>
        <p>Kelola dan pantau jurnal teknologi Anda dengan mudah</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon purple">📖</div>
            <div class="stat-info">
                <h3 id="totalJournals">0</h3>
                <p>Total Jurnal</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✍️</div>
            <div class="stat-info">
                <h3 id="totalAuthors">0</h3>
                <p>Total Penulis</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">📅</div>
            <div class="stat-info">
                <h3 id="latestDate">-</h3>
                <p>Jurnal Terbaru</p>
            </div>
        </div>
    </div>

    <div class="top-action">
        <h2>Daftar Jurnal</h2>
        <a href="/journals/create" class="btn-add">
            <span>➕</span> Tambah Jurnal Baru
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="journalBody">
                <tr>
                    <td colspan="4">
                        <div class="loading">
                            <div class="spinner"></div>
                            <p>Memuat data jurnal...</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    const token = localStorage.getItem('token');
    const tbody = document.getElementById('journalBody');

    // Kalau tidak ada token → login
    if (!token) {
    window.location.href = '/login';
}

    function logout() {
        localStorage.removeItem('token');
        sessionStorage.removeItem('token');
        window.location.href = '/login';
    }

    function renderEmpty(message) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align:center;padding:30px">
                    ${message}
                </td>
            </tr>
        `;
    }

    fetch('/api/journals', {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Accept': 'application/json'
        }
    })
    .then(res => {
        if (res.status === 401) {
            logout();
            throw new Error('Unauthorized');
        }
        return res.json();
    })
    .then(res => {
        console.log('API RESPONSE:', res);

        if (!res.data || !Array.isArray(res.data)) {
            renderEmpty('Data jurnal tidak valid');
            return;
        }

        if (res.data.length === 0) {
            renderEmpty('Belum ada jurnal');
            return;
        }

        tbody.innerHTML = '';

        // Update statistik
        document.getElementById('totalJournals').textContent = res.data.length;
        document.getElementById('totalAuthors').textContent =
            new Set(res.data.map(j => j.penulis)).size;

        const latest = new Date(
            Math.max(...res.data.map(j => new Date(j.tanggal)))
        );
        document.getElementById('latestDate').textContent =
            latest.toLocaleDateString('id-ID');

        // Render tabel
        res.data.forEach(journal => {
            tbody.innerHTML += `
                <tr>
                    <td><strong>${journal.judul}</strong></td>
                    <td>${journal.penulis}</td>
                    <td>${journal.tanggal}</td>
                    <td>
                        <a class="btn-edit" href="/journals/${journal.uuid}/edit">
                            ✏️ Edit
                        </a>
                    </td>
                </tr>
            `;
        });
    })
    .catch(err => {
        console.error(err);
        renderEmpty('Gagal memuat jurnal');
    });
</script>


</body>
</html>