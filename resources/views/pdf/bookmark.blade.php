<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Komik - {{ $user->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            color: #333;
            line-height: 1.3;
            font-size: 10px;
        }

        .header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
        }

        .header-content {
            text-align: center;
        }

        .header h1 {
            color: #1a202c;
            font-size: 16px;
            margin: 0 0 5px 0;
            font-weight: bold;
        }

        .header .subtitle {
            color: #64748b;
            font-size: 10px;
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

        .logo-img {
            height: 30px;
            width: auto;
        }

        .logo-text {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }

        /* Rest of your existing styles remain unchanged */
        .komik-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .komik-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }

        .komik-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .komik-image {
            width: 40px;
            height: 56px;
            object-fit: cover;
            border-radius: 2px;
            display: block;
            background-color: #f1f5f9;
        }

        .komik-title {
            font-weight: bold;
            color: #1a202c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }

        .komik-chapter {
            color: #475569;
            font-weight: 500;
            text-align: center;
        }

        .komik-type {
            color: #64748b;
            text-transform: uppercase;
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 8px;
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

        signature-names {
            font-weight: bold;
            color: #1a202c;
            padding-right: 10px;
        }

        /* Print styles */
        @media print {
            body {
                padding: 5px;
                font-size: 9px;
            }

            .komik-table {
                page-break-inside: auto;
            }

            .komik-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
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
        <div class="header-content">
            <h1>Koleksi Komik Saya</h1>
            <div class="subtitle">{{ $user->name }}</div>
            <div class="subtitle">{{ $generatedAt }}</div>
        </div>
    </div>

    @if ($bookmarks->count() > 0)
        <table class="komik-table">
            <thead>
                <tr>
                    <th style="width: 50px;">Cover</th>
                    <th>Judul Komik</th>
                    <th style="width: 60px;">Chapter</th>
                    <th style="width: 80px;">Jenis</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookmarks as $bookmark)
                    <tr>
                        <td>
                            @if ($bookmark->img)
                                <img src="{{ $bookmark->img }}" alt="{{ $bookmark->title }}" class="komik-image">
                            @else
                                <div class="komik-image"></div>
                            @endif
                        </td>
                        <td>
                            <div class="komik-title">{{ $bookmark->title }}</div>
                        </td>
                        <td class="komik-chapter">Chapter: {{ $bookmark->chapter ?? 'N/A' }}</td>
                        <td class="komik-type">{{ $bookmark->jenis ?? 'Maxhive' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <h3>Koleksi Masih Kosong</h3>
            <p>Belum ada komik yang ditambahkan ke koleksi.</p>
        </div>
    @endif

    <div class="signature">
        <div class="signature-date">Jakarta, {{ now()->isoFormat('D MMMM Y') }}</div>
        <div class="signature-name">Developer</div>
        <div style="height: 60px;"></div>
        <div class="signature-names">Nur Cahyo Aprianto</div>
    </div>

    <div class="footer">
        <p>Dokumen dibuat pada {{ $generatedAt }}</p>
    </div>
</body>

</html>
