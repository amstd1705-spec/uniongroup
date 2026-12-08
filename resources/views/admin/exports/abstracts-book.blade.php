<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book of Abstracts · {{ $site['site_short_name'] }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 20mm;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #EFECE6;
            color: #111318;
            font-family: "Times New Roman", Georgia, serif;
            font-size: 11pt;
            line-height: 1.52;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #16181D;
            color: #FFFFFF;
            padding: 12px 24px;
            font-family: "Segoe UI", system-ui, sans-serif;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }
        .toolbar-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .tb-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .tb-btn:hover { background: rgba(255, 255, 255, 0.16); }
        .tb-btn.is-primary { background: #D4A017; border-color: #D4A017; color: #0B1B3B; }
        .tb-btn.is-active { background: #FFFFFF; border-color: #FFFFFF; color: #16181D; }
        .sheet {
            max-width: 210mm;
            min-height: 297mm;
            margin: 22px auto 48px;
            padding: 20mm 22mm;
            background: #FFFFFF;
            box-shadow: 0 10px 34px rgba(0, 0, 0, 0.12);
        }
        .book-header {
            text-align: center;
            padding-bottom: 14pt;
            margin-bottom: 20pt;
            border-bottom: 2px solid #0B2D6B;
        }
        .book-header small {
            display: block;
            font-family: "Segoe UI", sans-serif;
            font-size: 9pt;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #0B2D6B;
            font-weight: 700;
        }
        .book-header h1 {
            margin: 6pt 0 4pt;
            font-size: 20pt;
            color: #0B2D6B;
        }
        .book-header p {
            margin: 0;
            font-size: 10pt;
            color: #444;
        }
        .entry {
            margin-bottom: 20pt;
            padding-bottom: 14pt;
            border-bottom: 1px solid #DDD;
            break-inside: avoid;
        }
        .entry:last-child { border-bottom: 0; }
        .entry-id {
            margin: 0 0 4pt;
            font-weight: 700;
            font-size: 11pt;
        }
        .entry-title {
            margin: 0 0 5pt;
            font-size: 12pt;
            font-weight: 700;
            line-height: 1.35;
        }
        .entry-authors {
            margin: 0 0 8pt;
            font-size: 10.5pt;
            font-weight: 700;
            color: #222;
        }
        .entry-abs-heading {
            margin: 0 0 3pt;
            font-size: 10.5pt;
            font-weight: 700;
        }
        .entry-abs-body {
            margin: 0 0 6pt;
            text-align: justify;
            hyphens: auto;
        }
        .entry-keywords {
            margin: 0;
            font-size: 9.5pt;
            color: #444;
        }
        .entry-meta-foot {
            margin-top: 5pt;
            font-family: "Segoe UI", sans-serif;
            font-size: 8.5pt;
            color: #555;
        }
        @media print {
            body { background: #FFFFFF; }
            .toolbar { display: none !important; }
            .sheet {
                margin: 0;
                padding: 0;
                max-width: none;
                min-height: auto;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="toolbar-group">
            <strong>Book of Abstracts ({{ $submissions->count() }} naskah)</strong>
            <a href="{{ route('admin.exports.abstracts.pdf', ['scope' => 'accepted']) }}" class="tb-btn {{ $scope === 'accepted' ? 'is-active' : '' }}">Hanya Diterima (OK)</a>
            <a href="{{ route('admin.exports.abstracts.pdf', ['scope' => 'all']) }}" class="tb-btn {{ $scope === 'all' ? 'is-active' : '' }}">Semua Abstrak</a>
        </div>
        <div class="toolbar-group">
            <a href="{{ route('admin.exports.abstracts.excel', ['scope' => $scope, 'track' => $track]) }}" class="tb-btn">Download Excel (.xlsx)</a>
            <button type="button" class="tb-btn is-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="{{ route('portal.admin', ['tab' => 'abstrak']) }}" class="tb-btn">← Kembali ke Admin</a>
        </div>
    </div>

    <main class="sheet">
        <header class="book-header">
            <small>{{ $site['site_short_name'] }} &middot; {{ $site['conference_dates_label'] }} &middot; {{ $site['destination'] }}</small>
            <h1>Book of Abstracts</h1>
            <p>{{ $site['site_full_name'] }}</p>
        </header>

        @forelse ($submissions as $item)
            <article class="entry">
                <p class="entry-id">ID Paper: {{ $item->code }}</p>
                <h2 class="entry-title">{{ $item->title }}</h2>
                <p class="entry-authors">
                    {{ $item->author_name }} ({{ $item->affiliation }})@if ($item->co_authors); {{ $item->co_authors }}@endif
                </p>
                <p class="entry-abs-heading">Abstract</p>
                <p class="entry-abs-body">{{ $item->abstract_text }}</p>
                @if ($item->keywords)
                    <p class="entry-keywords"><strong>Keywords:</strong> {{ $item->keywords }}</p>
                @endif
                <div class="entry-meta-foot">
                    {{ $item->track }} &middot; {{ $item->formatLabel() }}
                    @if ($item->presentationSchedule)
                        &middot; {{ $item->presentationSchedule->room?->name }} ({{ $item->presentationSchedule->formattedDate() }}, {{ $item->presentationSchedule->formattedTimeRange() }})
                    @endif
                </div>
            </article>
        @empty
            <p style="text-align: center; color: #666; padding: 30pt 0;">
                Belum ada abstrak pada filter ini.
            </p>
        @endforelse
    </main>
</body>
</html>
