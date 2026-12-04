
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasang Proyek - Garuda Hub</title>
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
            max-width: 750px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
        }

        h2 {
            color: #7a1020;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .budget {
            display: flex;
            gap: 15px;
        }

        .button {
            background: #7a1020;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #7a1020;
            text-decoration: none;
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-top: 4px;
        }

        @media (max-width: 600px) {
            .budget {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('projects.index') }}">Garuda Hub</a>
    </header>

    <main>
        <a href="{{ route('projects.index') }}" class="back">← Kembali ke daftar proyek</a>

        <div class="card">
            <h2>Pasang Proyek Baru</h2>

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="judul">Judul Proyek</label>
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul') }}"
                        maxlength="200"
                        required
                    >
                    @error('judul')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi Proyek</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        maxlength="5000"
                        required
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        value="{{ old('kategori') }}"
                        maxlength="50"
                        required
                    >
                    @error('kategori')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="budget">
                    <div class="form-group">
                        <label for="budget_min">Budget Minimum (Rp)</label>
                        <input
                            type="number"
                            id="budget_min"
                            name="budget_min"
                            value="{{ old('budget_min') }}"
                            min="0"
                            max="999999999999"
                            required
                        >
                        @error('budget_min')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="budget_max">Budget Maksimum (Rp)</label>
                        <input
                            type="number"
                            id="budget_max"
                            name="budget_max"
                            value="{{ old('budget_max') }}"
                            min="0"
                            max="999999999999"
                            required
                        >
                        @error('budget_max')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="batas_lelang">Batas Lelang</label>
                    <input
                        type="date"
                        id="batas_lelang"
                        name="batas_lelang"
                        value="{{ old('batas_lelang') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                    @error('batas_lelang')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="button">Pasang Proyek</button>
            </form>
        </div>
    </main>
</body>
</html>
