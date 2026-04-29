<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Room Booking')</title>
    <style>
        :root {
            --bg: #f5f1ea;
            --surface: #fffdf8;
            --surface-alt: #efe6d7;
            --line: #d8c8b1;
            --text: #2b241d;
            --muted: #6d6256;
            --accent: #165c4c;
            --accent-soft: #d9ede8;
            --warning: #9a3412;
            --danger: #991b1b;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top left, rgba(22, 92, 76, 0.12), transparent 30%),
                linear-gradient(135deg, #f7f2ea 0%, #efe7da 45%, #f8f5ef 100%);
            color: var(--text);
        }
        a { color: inherit; }
        .shell {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 20px 48px;
        }
        .hero {
            background: rgba(255, 253, 248, 0.88);
            border: 1px solid rgba(216, 200, 177, 0.9);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 16px 40px rgba(43, 36, 29, 0.08);
            backdrop-filter: blur(10px);
        }
        .hero h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1;
        }
        .hero p { margin: 0; color: var(--muted); max-width: 760px; }
        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }
        nav a {
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--surface);
        }
        nav a.active {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-top: 24px;
        }
        .card, .panel {
            background: rgba(255, 253, 248, 0.92);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 10px 26px rgba(43, 36, 29, 0.06);
        }
        .panel { margin-top: 24px; }
        .kicker { color: var(--muted); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.08em; }
        .metric { font-size: 2rem; margin: 10px 0 0; }
        .toolbar, .form-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }
        label { display: block; font-size: 0.95rem; margin-bottom: 6px; }
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: white;
            font: inherit;
            color: var(--text);
        }
        textarea { min-height: 120px; resize: vertical; }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }
        .btn {
            border: 1px solid var(--accent);
            background: var(--accent);
            color: white;
            border-radius: 999px;
            padding: 10px 16px;
            cursor: pointer;
            text-decoration: none;
            font: inherit;
        }
        .btn.secondary {
            background: var(--surface);
            color: var(--text);
            border-color: var(--line);
        }
        .btn.warn {
            background: #fff1e8;
            color: var(--warning);
            border-color: #fdba74;
        }
        .btn.danger {
            background: #fef2f2;
            color: var(--danger);
            border-color: #fca5a5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }
        th {
            font-size: 0.85rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--surface-alt);
            font-size: 0.85rem;
        }
        .status-pending { background: #fff3c4; }
        .status-approved { background: #d9fbe8; }
        .status-rejected { background: #fee2e2; }
        .status-cancelled { background: #ede9fe; }
        .status-completed { background: #dbeafe; }
        .flash, .errors {
            margin-top: 20px;
            padding: 14px 16px;
            border-radius: 14px;
        }
        .flash {
            background: var(--accent-soft);
            border: 1px solid #8ec5b8;
        }
        .errors {
            background: #fff1f2;
            border: 1px solid #fda4af;
        }
        .stack { display: grid; gap: 16px; }
        .split {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        .muted { color: var(--muted); }
        .meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .meta strong { display: block; margin-bottom: 4px; }
        .pagination {
            margin-top: 18px;
        }
        @media (max-width: 720px) {
            .shell { padding: 20px 14px 36px; }
            th:nth-child(4), td:nth-child(4),
            th:nth-child(6), td:nth-child(6) {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <h1>@yield('heading', 'Room Booking')</h1>
            <p>@yield('subheading', 'Manage rooms, submit booking requests, and process the approval workflow from one module.')</p>
            <nav>
                <a href="{{ route('room-booking.dashboard') }}" @class(['active' => request()->routeIs('room-booking.dashboard')])>Dashboard</a>
                <a href="{{ route('room-booking.rooms.index') }}" @class(['active' => request()->routeIs('room-booking.rooms.*')])>Rooms</a>
                <a href="{{ route('room-booking.bookings.index') }}" @class(['active' => request()->routeIs('room-booking.bookings.index')])>Bookings</a>
                <a href="{{ route('room-booking.bookings.create') }}" @class(['active' => request()->routeIs('room-booking.bookings.create')])>New Request</a>
            </nav>
        </section>

        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <strong>Please fix the following issues:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
