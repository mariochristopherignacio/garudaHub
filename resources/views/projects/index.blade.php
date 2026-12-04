
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - Garuda Hub</title>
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
            line-height: 1.6;
        }

        header {
            background: #7a1020;
            color: white;
            padding: 18px 8%;
        }

        header h2 {
            margin-bottom: 8px;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
        }

        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .search {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        .search input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button, .button {
            background: #7a1020;
            color: white;
            border: none;
            padding: 11px 16px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .project {
            background: white;
            padding: 20px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        .project h3 {
            color: #7a1020;
            margin-bottom: 8px;
        }

        .project p {
            margin: 5px 0;
        }

        .status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: #e2f5e9;
            color: #207443;
            font-size: 13px;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
        }

        .message {
            background: #e2f5e9;
            color: #207443;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <header>
        <h2>Garuda Hub</h2>
        <nav>
            <a href="{{ route('projects.index') }}">Beranda</a>
            @auth
                @if (auth()->user()->role === 'klien')
                    <a href="{{ route('projects.create') }}">Pasang Proyek</a>
                @endif
            @endauth
        </nav>
    </header>

    <main>
        <h1>Daftar Proyek</h1>
        <p>Temukan proyek yang sesuai dengan kemampuanmu.</p>

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        <form action="{{ route('projects.index') }}" method="GET" class="search">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari judul atau kategori proyek..."
            >
            <button type="submit">Cari</button>
        </form>

        <p>Ditemukan {{ $projects->count() }} proyek.</p>

        <br>

        @forelse ($projects as $project)
            <div class="project">
                <h3>
                    <a href="{{ route('projects.show', $project) }}">
                        {{ $project->judul }}
                    </a>
                </h3>

                <span class="status">{{ ucfirst($project->status) }}</span>

                <p>Kategori: {{ $project->kategori }}</p>
                <p>Klien: {{ $project->client->nama }}</p>
                <p>
                    Budget:
                    Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                    -
                    Rp{{ number_format($project->budget_max, 0, ',', '.') }}
                </p>
                <p>Batas lelang: {{ $project->batas_lelang->format('d-m-Y') }}</p>
                <p>Jumlah penawaran: {{ $project->bids_count }}</p>
                <p>{{ Str::limit($project->deskripsi, 180) }}</p>
            </div>
        @empty
            <div class="empty">
                <p>Belum ada proyek yang ditemukan.</p>
            </div>
        @endforelse
    </main>
</body>
</html>
