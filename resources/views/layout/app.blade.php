<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Jurnal Teknologi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
        }
        header {
            background: #1f2937;
            color: white;
            padding: 15px 30px;
        }
        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .container {
            padding: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f1f5f9;
            text-align: left;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-edit { background: #2563eb; }
        .btn-delete { background: #dc2626; }
        .btn-primary { background: #16a34a; }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
        }
    </style>
</head>
<body>

<header>
    <strong>📘 Jurnal Teknologi</strong>
    <span style="float:right">
        <a href="/dashboard">Dashboard</a>
        <a href="#" onclick="logout()">Logout</a>
    </span>
</header>

<div class="container">
    @yield('content')
</div>

<script>
function logout() {
    localStorage.removeItem('token');
    window.location.href = '/login';
}
</script>

</body>
</html>
