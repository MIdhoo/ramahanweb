<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body style="background:#0f172a;display:flex;justify-content:center;align-items:center;height:100vh">

    <div style="background:white;padding:30px;border-radius:8px;width:300px">
        <h2>Register</h2>

        <form>
            <div>
                <label>Nama</label><br>
                <input type="text" style="width:100%">
            </div>

            <div>
                <label>Email</label><br>
                <input type="email" style="width:100%">
            </div>

            <div>
                <label>Password</label><br>
                <input type="password" style="width:100%">
            </div>

            <button style="margin-top:10px">Register</button>
        </form>

        <p style="margin-top:10px">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </div>

</body>
</html>
