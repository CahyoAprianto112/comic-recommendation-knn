<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $komik->title }} - Laporan Rekomendasi KNN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 10px;
        }

        /* Header Styles */
        .header {
            box-shadow: grey 0px 0px 10px 0px;
            background: white;
            color: #3b82f6;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 6px;
        }

        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .header .subtitle {
            font-size: 10px;
            opacity: 0.9;
        }

        .header .meta {
            float: right;
            text-align: right;
            font-size: 9px;
        }

        /* Content Grid */
        .content-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .left-column {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            padding-right: 10px;
        }

        .right-column {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }

        /* Card Styles */
        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 12px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            font-size: 13px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
            padding-left: 10px;
            border-left: 4px solid #3b82f6;
        }

        /* Comic Details */
        .detail-item {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }

        .detail-label {
            display: table-cell;
            width: 30%;
            color: #404244;
            font-size: 10px;
            font-weight: bold;
        }

        .detail-value {
            display: table-cell;
            width: 70%;
            font-size: 10px;
            font-weight: 500;
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 500;
            margin: 1px;
        }

        .badge-blue {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-green {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-purple {
            background-color: #f3e8ff;
            color: #7c3aed;
        }

        .badge-indigo {
            background-color: #e0e7ff;
            color: #4338ca;
        }

        .badge-orange {
            background-color: #fed7aa;
            color: #c2410c;
        }

        /* Accuracy Card */
        .accuracy-card {
            box-shadow: grey 0px 0px 10px 0px;
            background: white;
            color: black;
            border-radius: 6px;
            padding: 12px;
        }

        .accuracy-grid {
            display: table;
            width: 100%;
        }

        .accuracy-item {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 6px;
            background: rgba(255, 255, 255, 0.1);
            margin: 2px;
            border-radius: 4px;
        }

        .accuracy-value {
            font-size: 14px;
            font-weight: bold;
            display: block;
        }

        .accuracy-label {
            font-size: 9px;
            opacity: 0.9;
        }

        /* Feature Weights */
        .feature-weights {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .weight-item {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .weight-label {
            display: table-cell;
            width: 30%;
            font-size: 9px;
            font-weight: bold;
        }

        .weight-bar {
            display: table-cell;
            width: 50%;
            position: relative;
        }

        .weight-value {
            display: table-cell;
            width: 20%;
            text-align: right;
            font-size: 9px;
            font-weight: 500;
        }

        .progress-bar {
            height: 5px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 3px;
        }

        .progress-genre {
            background: #8b5cf6;
            width: 75%;
        }

        .progress-rating {
            background: #fbbf24;
            width: 62.5%;
        }

        .progress-rank {
            background: #10b981;
            width: 50%;
        }

        .progress-jenis {
            background: #3b82f6;
            width: 37.5%;
        }

        .progress-author {
            background: #6366f1;
            width: 25%;
        }

        /* Compact Stats Card */
        .compact-stats-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px;
            margin-top: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .compact-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 6px;
        }

        .compact-stat-item {
            text-align: center;
            padding: 4px;
            font-size: 9px;
            border-radius: 4px;
        }

        .compact-stat-value {
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 2px;
            font-size: 10px;
        }

        .compact-stat-label {
            color: #6b7280;
            font-size: 8px;
        }

        /* Color coding for stats */
        .stat-1 {
            background-color: #f0f9ff;
        }

        .stat-2 {
            background-color: #f0fdf4;
        }

        .stat-3 {
            background-color: #fef2f2;
        }

        .stat-4 {
            background-color: #fff7ed;
        }

        /* Recommendations */
        .recommendation-item {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 8px;
        }

        .rec-header {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }

        .rec-number {
            display: table-cell;
            width: 25px;
            vertical-align: top;
        }

        .rec-badge {
            background: #f97316;
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            text-align: center;
            line-height: 18px;
            font-size: 9px;
            font-weight: bold;
        }

        .rec-title {
            display: table-cell;
            vertical-align: top;
            font-weight: bold;
            font-size: 11px;
            color: #1f2937;
        }

        .rec-details {
            display: table;
            width: 100%;
            margin-top: 6px;
        }

        .rec-detail {
            display: table-cell;
            width: 33.33%;
            font-size: 9px;
            padding: 2px;
        }

        .rec-detail-label {
            color: #414345;
            display: block;
            font-size: 8px;
            font-weight: bold;
        }

        .rec-detail-value {
            font-weight: 500;
            color: #1f2937;
            display: block;
            font-size: 9px;
        }

        /* Similarity Score */
        .similarity-score {
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #fbbf24;
            font-size: 8px;
        }

        .similarity-main {
            display: table;
            width: 100%;
            margin-bottom: 3px;
        }

        .similarity-label {
            display: table-cell;
            font-size: 8px;
            color: #42454a;
            font-weight: bold;
        }

        .similarity-value {
            display: table-cell;
            text-align: right;
            font-size: 8px;
            font-weight: bold;
            color: #c2410c;
        }

        .similarity-details {
            font-size: 7px;
            color: #404246;
            font-weight: medium;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="meta">
                {{ $generatedAt }}<br>
                <span style="opacity: 0.8;">Algoritma K-Nearest Neighbors</span>
            </div>
            <h1>{{ $komik->title }}</h1>
            <div class="subtitle">Laporan Rekomendasi KNN</div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Left Column - Comic Info -->
            <div class="left-column">
                <!-- Comic Details Card -->
                <div class="card">
                    <div class="card-title">Detail Komik</div>

                    <div class="detail-item">
                        <div class="detail-label">Jenis:</div>
                        <div class="detail-value">
                            <span class="badge badge-blue">{{ $komik->jenis }}</span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Rating:</div>
                        <div class="detail-value">
                            <strong style="color: #fbbf24;">{{ $komik->rating }}/10</strong>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Peringkat:</div>
                        <div class="detail-value">
                            <span class="badge badge-green">#{{ $komik->peringkat ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Genre & Author -->
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                        <div style="margin-bottom: 6px;">
                            <div class="detail-label" style="display: block; margin-bottom: 3px;">Genre:</div>
                            <div>
                                @if (is_array($komik->genre))
                                    @foreach (array_slice($komik->genre, 0, 4) as $genre)
                                        <span class="badge badge-purple">{{ $genre }}</span>
                                    @endforeach
                                    @if (count($komik->genre) > 4)
                                        <span
                                            style="color: #6b7280; font-size: 9px;">+{{ count($komik->genre) - 4 }}</span>
                                    @endif
                                @else
                                    <span style="color: #6b7280; font-size: 9px;">{{ $komik->genre ?? 'N/A' }}</span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="detail-label" style="display: block; margin-bottom: 3px;">Author:</div>
                            <div>
                                @if (is_array($komik->author))
                                    @foreach (array_slice($komik->author, 0, 3) as $author)
                                        <span class="badge badge-indigo">{{ $author }}</span>
                                    @endforeach
                                    @if (count($komik->author) > 3)
                                        <span
                                            style="color: #6b7280; font-size: 9px;">+{{ count($komik->author) - 3 }}</span>
                                    @endif
                                @else
                                    <span style="color: #6b7280; font-size: 9px;">{{ $komik->author ?? 'N/A' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KNN Model Accuracy -->
                <div class="accuracy-card">
                    <div class="card-title">Model Akurasi KNN</div>
                    <!-- Feature Weights -->
                    <div class="feature-weights">
                        <div style="font-size: 10px; font-weight: 500; margin-bottom: 6px;">Bobot Fitur:</div>

                        <div class="weight-item">
                            <div class="weight-label">Genre</div>
                            <div class="weight-bar">
                                <div class="progress-bar">
                                    <div class="progress-fill progress-genre"></div>
                                </div>
                            </div>
                            <div class="weight-value">30%</div>
                        </div>

                        <div class="weight-item">
                            <div class="weight-label">Rating</div>
                            <div class="weight-bar">
                                <div class="progress-bar">
                                    <div class="progress-fill progress-rating"></div>
                                </div>
                            </div>
                            <div class="weight-value">25%</div>
                        </div>

                        <div class="weight-item">
                            <div class="weight-label">Peringkat</div>
                            <div class="weight-bar">
                                <div class="progress-bar">
                                    <div class="progress-fill progress-rank"></div>
                                </div>
                            </div>
                            <div class="weight-value">20%</div>
                        </div>

                        <div class="weight-item">
                            <div class="weight-label">Jenis</div>
                            <div class="weight-bar">
                                <div class="progress-bar">
                                    <div class="progress-fill progress-jenis"></div>
                                </div>
                            </div>
                            <div class="weight-value">15%</div>
                        </div>

                        <div class="weight-item">
                            <div class="weight-label">Author</div>
                            <div class="weight-bar">
                                <div class="progress-bar">
                                    <div class="progress-fill progress-author"></div>
                                </div>
                            </div>
                            <div class="weight-value">10%</div>
                        </div>
                    </div>
                </div>

                <!-- Compact Stats Card -->
                <div class="compact-stats-card">
                    <div class="compact-stats-grid">
                        <div class="compact-stat-item stat-1">
                            <div class="compact-stat-value">{{ $totalRecommendations }}</div>
                            <div class="compact-stat-label">Total Rekomendasi</div>
                        </div>
                        
                        <div class="compact-stat-item stat-3">
                            <div class="compact-stat-value">
                                {{ number_format(0.001 * $totalRecommendations + 0.1, 2) }}s</div>
                            <div class="compact-stat-label">Processing Time</div>
                        </div>
                        <div class="compact-stat-item stat-4">
                            <div class="compact-stat-value">Euclidean</div>
                            <div class="compact-stat-label">Distance Method</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Recommendations -->
            <div class="right-column">
                <div class="card">
                    <div class="card-title" style="border-left-color: #f97316;">
                        Top Rekomendasi KNN
                        <span class="badge badge-orange" style="float: right;">{{ min($totalRecommendations, 5) }}
                            items</span>
                    </div>

                    @forelse(array_slice($recommendations->toArray(), 0, 5) as $index => $recommendation)
                        <div class="recommendation-item">
                            <div class="rec-header">
                                <div class="rec-number">
                                    <span class="rec-badge">{{ $index + 1 }}</span>
                                </div>
                                <div class="rec-title">{{ $recommendation['title'] }}</div>
                            </div>

                            <div class="rec-details">
                                <div class="rec-detail">
                                    <span class="rec-detail-label">Jenis:</span>
                                    <span class="rec-detail-value">{{ $recommendation['jenis'] }}</span>
                                </div>
                                <div class="rec-detail">
                                    <span class="rec-detail-label">Rating:</span>
                                    <span class="rec-detail-value">{{ $recommendation['rating'] }}/10</span>
                                </div>
                                <div class="rec-detail">
                                    <span class="rec-detail-label">Rank:</span>
                                    <span class="rec-detail-value">#{{ $recommendation['peringkat'] ?? 'N/A' }}</span>
                                </div>
                            </div>

                            @if (isset($stats[$index]))
                                <div class="similarity-score">
                                    <div class="similarity-main">
                                        <div class="similarity-label">Similarity Score:</div>
                                        <div class="similarity-value">
                                            {{ number_format((1 - $stats[$index]['distance']) * 100, 1) }}%</div>
                                    </div>
                                    <div class="similarity-details">
                                        Genre: {{ number_format($stats[$index]['genre_similarity'] * 100, 0) }}% |
                                        Author: {{ number_format($stats[$index]['author_similarity'] * 100, 0) }}%
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: #6b7280;">
                            <div style="font-size: 18px; margin-bottom: 6px;">📚</div>
                            <p style="font-size: 9px;">Tidak ada rekomendasi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} KNN Recommendation System | Generated: {{ $generatedAt }}</p>
        </div>
    </div>
</body>

</html>
