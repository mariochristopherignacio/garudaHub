
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->judul }} - Garuda Hub</title>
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

        header a {
            color: white;
            text-decoration: none;
        }

        main {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 24px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        h2, h3 {
            color: #7a1020;
            margin-bottom: 12px;
        }

        p {
            margin: 8px 0;
        }

        .bid {
            border-top: 1px solid #eee;
            padding: 16px 0;
        }

        .winner {
            color: #207443;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            background: #e2f5e9;
            color: #207443;
            font-size: 13px;
        }

        .button {
            display: inline-block;
            background: #7a1020;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('projects.index') }}">← Kembali ke Garuda Hub</a>
    </header>

    <main>
        <div class="card">
            <h2>{{ $project->judul }}</h2>

            <span class="status">{{ ucfirst($project->status) }}</span>

            <p><strong>Kategori:</strong> {{ $project->kategori }}</p>
            <p><strong>Klien:</strong> {{ $project->client->nama }}</p>
            <p>
                <strong>Budget:</strong>
                Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                -
                Rp{{ number_format($project->budget_max, 0, ',', '.') }}
            </p>
            <p><strong>Batas lelang:</strong> {{ $project->batas_lelang->format('d-m-Y') }}</p>

            <hr style="margin: 18px 0; border: 0; border-top: 1px solid #eee;">

            <h3>Deskripsi Proyek</h3>
            <p>{{ $project->deskripsi }}</p>
        </div>

        <div class="card">
            <h3>Daftar Penawaran</h3>

            @forelse ($project->bids as $bid)
                <div class="bid">
                    <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>
                    <p><strong>Harga:</strong> Rp{{ number_format($bid->harga, 0, ',', '.') }}</p>
                    <p><strong>Durasi:</strong> {{ $bid->durasi }} hari</p>
                    <p><strong>Proposal:</strong> {{ $bid->proposal }}</p>

                    @if ($bid->is_winner)
                        <p class="winner">Penawaran terpilih</p>
                    @endif
                </div>
            @empty
                <p class="empty">Belum ada penawaran untuk proyek ini.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
