<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { text-align:center; }
        table { width:100%; border-collapse:collapse; }
        th, td { border:1px solid #777; padding:6px; }
        th { background:#e8eee9; }
    </style>
</head>
<body>
    <h1>Laporan Data Artikel</h1>
    <p>Arifki Fashion - Dicetak {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>No</th><th>Judul</th><th>Ringkasan</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @foreach($articles as $index => $article)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->excerpt }}</td>
                    <td>{{ $article->is_published ? 'Publik' : 'Draft' }}</td>
                    <td>{{ $article->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
