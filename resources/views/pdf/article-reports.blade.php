<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Publikasi &amp; Performa Artikel - RuangBerita</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #182a23;
            margin: 22px;
        }
        .header {
            border-bottom: 2px solid #436a56;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #436a56;
            margin: 0 0 4px 0;
        }
        .meta {
            font-size: 10px;
            color: #555;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }
        .summary-card {
            background-color: #e9f0e6;
            border: 1px solid #ccd6c9;
            padding: 8px 10px;
            border-radius: 6px;
            text-align: left;
            width: 20%;
        }
        .summary-label {
            font-size: 9px;
            color: #59665e;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 15px;
            font-weight: bold;
            color: #182a23;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data th, table.data td {
            border: 1px solid #ccd6c9;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.data th {
            background-color: #e9f0e6;
            color: #182a23;
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
        }
        table.data tr:nth-child(even) td {
            background-color: #fafbf9;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            background-color: #e9f0e6;
            color: #436a56;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">RuangBerita — Rekap Publikasi &amp; Performa Artikel</h1>
        <div class="meta">
            Dicetak oleh: {{ $generatedBy }} | Tanggal cetak: {{ $generatedAt }}
            @if ($filters['start_date'] || $filters['end_date'])
                | Periode: {{ $filters['start_date'] ?: '...' }} s/d {{ $filters['end_date'] ?: '...' }}
            @endif
            @if ($filters['status'])
                | Status: {{ $filters['status'] }}
            @endif
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">Total Artikel</div>
                <div class="summary-value">{{ number_format($summary['total_articles'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Artikel Terbit</div>
                <div class="summary-value">{{ number_format($summary['published_articles'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Pembaca (Views)</div>
                <div class="summary-value">{{ number_format($summary['total_views'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Komentar</div>
                <div class="summary-value">{{ number_format($summary['total_comments'], 0, ',', '.') }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Simpanan</div>
                <div class="summary-value">{{ number_format($summary['total_bookmarks'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 30%;">Judul Artikel</th>
                <th style="width: 15%;">Penulis</th>
                <th style="width: 11%;">Kategori</th>
                <th style="width: 11%;">Status</th>
                <th class="num" style="width: 7%;">Views</th>
                <th class="num" style="width: 7%;">Komen</th>
                <th class="num" style="width: 7%;">Simpan</th>
                <th style="width: 8%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $index => $article)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->author?->name ?? '-' }}</td>
                    <td>{{ $article->category?->name ?? '-' }}</td>
                    <td><span class="status">{{ $article->status }}</span></td>
                    <td class="num">{{ number_format($article->views_count, 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($article->comments_count, 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($article->bookmarks_count, 0, ',', '.') }}</td>
                    <td>{{ ($article->published_at ?? $article->created_at)?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;color:#666;">Tidak ada artikel yang sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
