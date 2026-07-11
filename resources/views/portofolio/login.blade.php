<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <style>
        body { background-color: #0b0f1a; color: #ffffff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background-color: #111827; border: 2px solid #22c55e; padding: 30px; width: 320px; border-radius: 8px; }
        .login-box h2 { text-align: center; color: #22c55e; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; color: #a1a1aa; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; background-color: #1f2937; border: 1px solid #4b5563; color: white; border-radius: 4px; }
        .form-group input:focus { border-color: #22c55e; outline: none; }
        .btn-submit { width: 100%; padding: 10px; background-color: #22c55e; border: none; color: #000000; font-weight: bold; border-radius: 4px; cursor: pointer; }
        .btn-submit:hover { background-color: #16a34a; }
        .error-msg { color: #f87171; font-size: 13px; margin-bottom: 10px; text-align: center; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>LOGIN ADMIN</h2>

        @if($errors->any())
            <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Pengguna</label>
                <input type="text" name="name" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">MASUK</button>
        </form>
    </div>

</body>
</html>