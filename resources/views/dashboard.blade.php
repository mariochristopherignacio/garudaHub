
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Garuda Hub</title>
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

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h2 {
            margin-bottom: 8px;
            color: #7a1020;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            margin-top: 7px;
            color: #555;
        }

        .button {
            display: inline-block;
            margin-top: 12px;
            padding: 9px 14px;
            background: #7a1020;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
            color: #666;
        }

        button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <header>
        <strong>Garuda Hub</strong>

        <div>
            <span>{{ auth()->user()->nama }}</span>
            <a href="{{ route('projects.index') }}">Beranda</a>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main class="container">
        <h2>Dashboard</h2>
        <p class="subtitle">
            Selamat datang, {{ auth()->user()->nama }}!
        </p>

        @if (auth()->user()->role === 'klien')
            <h3>Proyek Saya</h3>

            @forelse ($projects as $project)
                <div class="card">
                    <h3>{{ $project->judul }}</h3>
                    <p>Kategori: {{ $project->kategori }}</p>
                    <p>Budget: Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                        - Rp{{ number_format($project->budget_max, 0, ',', '.') }}</p>
                    <p>Jumlah Penawaran: {{ $project->bids_count }}</p>
                    <p>Status: {{ ucfirst($project->status) }}</p>

                    <a href="{{ route('projects.show', $project) }}" class="button">
                        Lihat Proyek
                    </a>
                </div>
            @empty
                <div class="empty">
                    Kamu belum memiliki proyek.
                </div>
            @endforelse

            <a href="{{ route('projects.create') }}" class="button">
                Buat Proyek
            </a>

        @elseif (auth()->user()->role === 'developer')
            <h3>Penawaran Saya</h3>

            @forelse ($bids as $bid)
                <div class="card">
                    <h3>{{ $bid->project->judul }}</h3>
                    <p>Klien: {{ $bid->project->client->nama }}</p>
                    <p>Harga Penawaran: Rp{{ number_format($bid->harga, 0, ',', '.') }}</p>
                    <p>Durasi: {{ $bid->durasi }} hari</p>
                    <p>Status:
                        {{ $bid->is_winner ? 'Terpilih sebagai pemenang' : 'Belum terpilih' }}
                    </p>

                    <a href="{{ route('projects.show', $bid->project) }}" class="button">
                        Lihat Proyek
                    </a>
                </div>
            @empty
                <div class="empty">
                    Kamu belum mengirim penawaran.
                </div>
            @endforelse
        @endif
    </main>
</body>
</html>
