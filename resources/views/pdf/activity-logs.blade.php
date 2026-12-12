<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Log Aktivitas - RuangBerita</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #182a23;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #436a56;
            padding-bottom: 10px;
            margin-bottom: 16px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccd6c9;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #e9f0e6;
            color: #182a23;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) td {
            background-color: #fafbf9;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            background-color: #e9f0e6;
            border-radius: 4px;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 9px;
            color: #436a56;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">RuangBerita — Rekap Log Aktivitas Sistem</h1>
        <div class="meta">
            Dicetak oleh: {{ $generatedBy }} | Tanggal cetak: {{ $generatedAt }}
            @if ($filterAction)
                | Filter Aksi: {{ $filterAction }}
            @endif
            | Total entri: {{ $logs->count() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 18%;">Waktu</th>
                <th style="width: 20%;">Pengguna</th>
                <th style="width: 16%;">Aksi</th>
                <th style="width: 40%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $index => $log)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td>
                        {{ $log->user?->name ?? 'Sistem' }}
                        @if ($log->user)
                            <br><span style="color:#666;font-size:9px;">({{ $log->user->role }})</span>
                        @endif
                    </td>
                    <td><span class="badge">{{ $log->action }}</span></td>
                    <td>{{ $log->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:#666;">Belum ada catatan aktivitas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
