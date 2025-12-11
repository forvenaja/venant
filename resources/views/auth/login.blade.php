<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; text-align: center; margin-top: 100px; }
        .box { width: 300px; margin: auto; padding: 20px; background: white; border-radius: 8px; }
        input { width: 90%; padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; width: 100%; background: blue; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="box">
    <h2>Login Admin</h2>

    <form method="POST" action="/login">
        @csrf
       <input type="email" name="email" required placeholder="Masukkan email">
<input type="password" name="password" required placeholder="Password">

        @error('username')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
