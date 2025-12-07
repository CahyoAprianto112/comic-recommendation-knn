<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komik Terpopuler</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            color: #333;
            line-height: 1.4;
            font-size: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
        }

        .header h1 {
            color: #1a202c;
            font-size: 18px;
            margin: 0 0 5px 0;
            font-weight: bold;
        }

        .header .subtitle {
            color: #64748b;
            font-size: 11px;
            margin: 2px 0;
        }

        .logo-container {
            position: absolute;
            left: 0;
            top: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }

        .komik-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        .komik-table th {
            background-color: #3b82f6;
            color: black;
            font-weight: bold;
            text-align: center;
            padding: 8px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }

        .komik-table td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 9px;
        }

        .komik-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .komik-image {
            width: 45px;
            height: 60px;
            object-fit: cover;
            border-radius: 3px;
            display: block;
            margin: 0 auto;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .komik-title {
            font-weight: bold;
            color: #1a202c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .komik-chapter {
            color: #1e40af;
            font-weight: 500;
            text-align: center;
        }

        .komik-type {
            color: #64748b;
            text-transform: uppercase;
            text-align: center;
            font-size: 8px;
        }

        .komik-rank {
            color: #1a202c;
            font-weight: bold;
            text-align: center;
            width: 40px;
            background-color: #eff6ff;
        }

        .footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        .signature {
            margin-top: 30px;
            text-align: right;
        }

        .signature-date {}

        .signature-name {
            margin-top: 0;
            padding-right: 48px;
        }

        .signature-names {
            font-weight: bold;
            color: #1a202c;
            padding-right: 6px;
        }

        @page {
            margin: 5mm;
            size: A4 portrait;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo-container">
            <div class="logo-text">RecKomik</div>
        </div>
        <h1>Komik Terpopuler</h1>
        <div class="subtitle">Top 9 Komik Peringkat Tertinggi</div>
        <div class="subtitle">{{ $generatedAt }}</div>
    </div>

    @if ($komiks->count() > 0)
        <table class="komik-table">
            <thead>
                <tr>
                    <th style="width: 40px;">Rank</th>
                    <th style="width: 60px;">Cover</th>
                    <th style="width: 35%;">Judul Komik</th>
                    <th style="width: 80px;">Chapter</th>
                    <th style="width: 80px;">Jenis</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($komiks as $komik)
                    <tr>
                        <td class="komik-rank">#{{ $komik->peringkat }}</td>
                        <td>
                            @if ($komik->img)
                                <img src="{{ $komik->img }}" alt="{{ $komik->title }}" class="komik-image">
                            @else
                                <div class="komik-image"></div>
                            @endif
                        </td>
                        <td>
                            <div class="komik-title">{{ $komik->title }}</div>
                        </td>
                        <td class="komik-chapter">Chapter: {{ $komik->chapter }}</td>
                        <td class="komik-type">{{ $komik->jenis }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <h3>Tidak ada komik populer</h3>
            <p>Belum ada komik yang masuk peringkat.</p>
        </div>
    @endif

    <div class="signature">
        <div class="signature-date">Jakarta, {{ now()->isoFormat('D MMMM Y') }}</div>
        <div class="signature-name">Developer</div>
        <div style="height: 60px;"></div>
        <div class="signature-names">Nur Cahyo Aprianto</div>
    </div>

    <div class="footer">
        <p>Dokumen dibuat pada {{ $generatedAt }} | Total komik: {{ $totalKomiks }}</p>
    </div>
</body>

</html>
