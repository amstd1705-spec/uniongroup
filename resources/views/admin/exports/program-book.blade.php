<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Program Book · Parallel Sessions · {{ $site['site_short_name'] }}</title>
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
            font-family: "Segoe UI", Calibri, Arial, sans-serif;
            font-size: 10.5pt;
            line-height: 1.48;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #16181D;
            color: #FFFFFF;
            padding: 12px 24px;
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
            font-size: 9pt;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #0B2D6B;
            font-weight: 700;
        }
        .book-header h1 {
            margin: 6pt 0 4pt;
            font-size: 19pt;
            color: #0B2D6B;
        }
        .book-header p { margin: 0; font-size: 10pt; color: #444; }
        .day-banner {
            margin: 18pt 0 10pt;
            padding: 6pt 10pt;
            background: #F2F5FA;
            border-left: 4px solid #0B2D6B;
            font-size: 11.5pt;
            font-weight: 700;
            color: #0B2D6B;
        }
        .session-block {
            margin-bottom: 18pt;
            break-inside: avoid;
        }
        .session-heading {
            margin: 0 0 2pt;
            font-size: 11.5pt;
            font-weight: 700;
            color: #111;
        }
        .session-chair {
            margin: 0 0 10pt;
            font-size: 10.5pt;
            font-weight: 700;
            color: #222;
        }
        .paper-item {
            margin: 0 0 9pt;
        }
        .paper-title {
            margin: 0 0 2pt;
            font-style: italic;
            font-weight: 600;
            color: #111;
        }
        .paper-slot-time {
            font-style: normal;
            font-weight: 700;
            color: #0B2D6B;
            margin-right: 6pt;
        }
        .paper-authors {
            margin: 0;
            padding-left: 22pt;
            font-size: 10pt;
            color: #2A2A2A;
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
            <strong>Program Book ({{ $totalSlots }} slot presentasi)</strong>
            <a href="{{ route('admin.exports.schedules.pdf') }}" class="tb-btn {{ $selectedRoomId === 0 ? 'is-active' : '' }}">Semua Ruangan</a>
            @foreach ($rooms as $r)
                <a href="{{ route('admin.exports.schedules.pdf', ['room' => $r->id]) }}" class="tb-btn {{ $selectedRoomId === $r->id ? 'is-active' : '' }}">{{ $r->name }}</a>
            @endforeach
        </div>
        <div class="toolbar-group">
            <a href="{{ route('admin.exports.schedules.excel', array_filter(['room' => $selectedRoomId ?: null])) }}" class="tb-btn">Download Excel (.xlsx)</a>
            <button type="button" class="tb-btn is-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="{{ route('portal.admin', ['tab' => 'jadwal']) }}" class="tb-btn">← Kembali ke Admin</a>
        </div>
    </div>

    <main class="sheet">
        <header class="book-header">
            <small>{{ $site['site_short_name'] }} &middot; {{ $site['conference_dates_label'] }} &middot; {{ $site['destination'] }}</small>
            <h1>Parallel Sessions &amp; Presentation Schedule</h1>
            <p>{{ $site['site_full_name'] }}</p>
        </header>

        @forelse ($groupedByDate as $day)
            <div class="day-banner">
                {{ $day['date_label'] }} &middot; {{ $day['time_window'] }} WITA
            </div>

            @foreach ($day['rooms'] as $roomGroup)
                <section class="session-block">
                    <h2 class="session-heading">
                        {{ $roomGroup['room']?->name }}: {{ $roomGroup['room']?->track }}
                        @if ($roomGroup['session_label'])
                            ({{ $roomGroup['session_label'] }})
                        @endif
                    </h2>
                    <p class="session-chair">
                        Session Chair: {{ $roomGroup['session_chair'] ?: 'To be confirmed' }}
                        @if ($roomGroup['room']?->location)
                            <span style="font-weight: 400; color: #555;"> &middot; {{ $roomGroup['room']->location }}</span>
                        @endif
                    </p>

                    @foreach ($roomGroup['slots'] as $slot)
                        <div class="paper-item">
                            <p class="paper-title">
                                <span class="paper-slot-time">{{ $slot->formattedTimeRange() }}</span>
                                {{ $slot->submission?->title }}
                                <span style="font-style: normal; font-size: 9pt; color: #555;">({{ $slot->submission?->code }})</span>
                            </p>
                            <p class="paper-authors">
                                {{ $slot->submission?->author_name }} ({{ $slot->submission?->affiliation }})@if ($slot->submission?->co_authors); {{ $slot->submission->co_authors }}@endif
                            </p>
                        </div>
                    @endforeach
                </section>
            @endforeach
        @empty
            <p style="text-align: center; color: #666; padding: 30pt 0;">
                Belum ada jadwal presentasi yang terdaftar.
            </p>
        @endforelse
    </main>
</body>
</html>
