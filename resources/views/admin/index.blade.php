
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Garuda Hub</title>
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

        header {
            background: #7a1020;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }

        button {
            cursor: pointer;
        }

        header button {
            background: none;
            border: none;
            color: white;
            margin-left: 15px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h2 {
            color: #7a1020;
            margin-bottom: 20px;
        }

        h3 {
            margin: 25px 0 12px;
        }

        .message {
            background: #e6f4ea;
            color: #207443;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f8f8;
        }

        select {
            padding: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .button {
            padding: 7px 11px;
            border: none;
            border-radius: 5px;
            background: #7a1020;
            color: white;
        }

        .delete {
            background: #b42318;
        }

        form {
            display: inline-block;
        }

        .empty {
            padding: 20px;
            background: white;
            border-radius: 8px;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <strong>Garuda Hub - Admin</strong>

        <div>
            <span>{{ auth()->user()->nama }}</span>
            <a href="{{ route('projects.index') }}">Beranda</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2>Panel Administrator</h2>

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <h3>Pengelolaan Pengguna</h3>

        @if ($users->isEmpty())
            <div class="empty">Belum ada pengguna.</div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->nama }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->id === auth()->id())
                                        {{ ucfirst($user->role) }}
                                    @else
                                        <form action="{{ route('admin.users.role', $user) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <select name="role">
                                                <option value="klien" {{ $user->role === 'klien' ? 'selected' : '' }}>Klien</option>
                                                <option value="developer" {{ $user->role === 'developer' ? 'selected' : '' }}>Developer</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>

                                            <button type="submit" class="button">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="button delete">Hapus</button>
                                        </form>
                                    @else
                                        Akun sendiri
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h3>Pengelolaan Proyek</h3>

        @if ($projects->isEmpty())
            <div class="empty">Belum ada proyek.</div>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul Proyek</th>
                            <th>Klien</th>
                            <th>Penawaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>{{ $project->id }}</td>
                                <td>{{ $project->judul }}</td>
                                <td>{{ $project->client->nama }}</td>
                                <td>{{ $project->bids_count }}</td>
                                <td>{{ ucfirst($project->status) }}</td>
                                <td>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="button delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>
</html>
