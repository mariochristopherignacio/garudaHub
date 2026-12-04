
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Garuda Hub</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 450px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        h2 {
            color: #7a1020;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #7a1020;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .link {
            text-align: center;
            margin-top: 18px;
        }

        a {
            color: #7a1020;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Daftar Akun Garuda Hub</h2>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama"
                    maxlength="100" value="{{ old('nama') }}" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email"
                    maxlength="100" value="{{ old('email') }}" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password"
                    minlength="6" maxlength="72" required>

                <label for="role">Daftar Sebagai</label>
                <select name="role" id="role" required>
                    <option value="klien" {{ old('role') === 'klien' ? 'selected' : '' }}>Klien</option>
                    <option value="developer" {{ old('role') === 'developer' ? 'selected' : '' }}>Developer</option>
                </select>

                <button type="submit">Daftar</button>
            </form>

            <div class="link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </div>
</body>
</html>
