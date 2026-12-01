
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
    $isPetugas = $user->role === 'petugas';
@endphp

@if($isAdmin || $isPetugas)
    @include('partials.dashboard-admin')
@else

@php
    $firstName = \Illuminate\Support\Str::of($user->name)->trim()->explode(' ')->first();

    $mine = fn () => \App\Models\Borrowing::with('facility')->where('user_id', $user->id);

    $upcoming = $mine()
        ->whereIn('status', ['disetujui', 'sedang_digunakan'])
        ->where('end_at', '>=', now())
        ->orderBy('start_at')
        ->take(3)
        ->get();

    $pendingCount = $mine()->where('status', 'menunggu')->count();

    $rejected = $mine()
        ->where('status', 'ditolak')
        ->where('updated_at', '>=', now()->subDays(7))
        ->latest('updated_at')
        ->take(2)
        ->get();

    $quick = \App\Models\Facility::where('status', 'tersedia')
        ->orderBy('name')
        ->take(4)
        ->get();

    $recent = $recentBorrowings->take(5);

    $facImg = function ($f) {
        if ($f->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($f->image_path)) {
            return asset('storage/' . $f->image_path);
        }

        $n = strtolower($f->name ?? '');

        $map = [
            'ruang belajar' => 'kelas',
            'kelas' => 'kelas',
            'laboratorium' => 'laboratorium',
            'lab' => 'laboratorium',
            'proyektor' => 'proyektor',
            'aula' => 'aula',
            'sound' => 'sound-system',
            'speaker' => 'sound-system',
        ];

        foreach ($map as $kw => $file) {
            if (str_contains($n, $kw) && file_exists(public_path("images/facilities/$file.jpg"))) {
                return asset("images/facilities/$file.jpg");
            }
        }

        return null;
    };

    $statusInfo = [
        'menunggu'         => ['Menunggu', 'sf-st-wait'],
        'disetujui'        => ['Disetujui', 'sf-st-ok'],
        'sedang_digunakan' => ['Sedang digunakan', 'sf-st-ok'],
        'selesai'          => ['Selesai', 'sf-st-done'],
        'ditolak'          => ['Ditolak', 'sf-st-no'],
        'dibatalkan'       => ['Dibatalkan', 'sf-st-done'],
    ];

    $dayLabel = function ($b) {
        if ($b->start_at <= now()) {
            return 'Sedang berlangsung';
        }

        $diff = (int) now()->startOfDay()->diffInDays(
            $b->start_at->copy()->startOfDay(),
            false
        );

        return match (true) {
            $diff <= 0 => 'Hari ini',
            $diff === 1 => 'Besok',
            default => $diff . ' hari lagi',
        };
    };

    $fmt = fn ($d, $f) => $d->copy()->locale('id')->translatedFormat($f);

    $next = $upcoming->first();
@endphp

<style>
    .sf-home {
        --sf-bg: #0b1224;
        --sf-panel: rgba(20, 32, 57, .88);
        --sf-panel-hover: rgba(29, 45, 76, .96);
        --sf-border: rgba(148, 163, 184, .15);
        --sf-text: #e8efff;
        --sf-muted: #94a6c5;
        --sf-blue: #668cff;

        position: relative;
        isolation: isolate;
        display: grid;
        gap: 24px;
        max-width: 1280px;
        padding: 26px;
        color: var(--sf-text);
        background:
            radial-gradient(ellipse at 85% 5%, rgba(54, 91, 190, .22), transparent 35%),
            radial-gradient(ellipse at 5% 90%, rgba(66, 75, 180, .13), transparent 35%),
            var(--sf-bg);
        border: 1px solid var(--sf-border);
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 25px 70px rgba(0,0,0,.22);
    }

    .sf-home h2,
    .sf-home h3,
    .sf-home h4 {
        margin: 0;
        color: var(--sf-text);
    }

    .sf-home p {
        color: var(--sf-muted);
    }

    .sf-home a {
        transition: all .25s ease;
    }

    /* Header */
    .sf-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        animation: sfEnter .7s ease both;
    }

    .sf-top h2 {
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 750;
        letter-spacing: -.04em;
    }

    .sf-top p {
        margin: 7px 0 0;
        font-size: .9rem;
        color: var(--sf-muted);
    }

    /* Main button */
    .sf-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 20px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 13px;
        background: linear-gradient(135deg, #7398ff, #4565dc);
        color: white;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 25px rgba(68, 101, 220, .3);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .sf-cta:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 13px 32px rgba(68, 101, 220, .45);
    }

    .sf-cta svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2.4;
        stroke-linecap: round;
    }

    /* Main grid */
    .sf-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 18px;
    }

    /* Upcoming borrowing */
    .sf-next {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 15px;
        min-height: 245px;
        padding: 27px;
        color: white;
        border: 1px solid rgba(130, 163, 255, .25);
        border-radius: 19px;
        background:
            radial-gradient(circle at 90% 10%, rgba(120, 155, 255, .35), transparent 38%),
            linear-gradient(135deg, #1a2c56, #14213e 65%, #111b35);
        box-shadow: 0 15px 40px rgba(0,0,0,.22);
        animation: sfEnter .7s .08s ease both;
    }

    .sf-next::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -75px;
        bottom: -110px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow:
            0 0 0 25px rgba(255,255,255,.025),
            0 0 0 50px rgba(255,255,255,.02);
        pointer-events: none;
    }

    .sf-next-tag {
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #a9c4ff;
    }

    .sf-next h3 {
        color: white;
        font-size: 1.6rem;
        font-weight: 750;
    }

    .sf-next-meta {
        display: grid;
        gap: 8px;
        color: #c3d1ec;
        font-size: .9rem;
    }

    .sf-chip {
        align-self: flex-start;
        padding: 6px 13px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.1);
        color: #e0eaff;
        font-size: .77rem;
        font-weight: 700;
        backdrop-filter: blur(10px);
    }

    .sf-next-foot {
        margin-top: auto;
        display: flex;
        gap: 14px;
        align-items: center;
    }

    .sf-next-link {
        color: white;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 1px solid rgba(255,255,255,.5);
    }

    .sf-next-link:hover {
        color: #a9c4ff;
    }

    .sf-more {
        display: grid;
        gap: 7px;
        padding-top: 13px;
        border-top: 1px solid rgba(255,255,255,.15);
        color: #c3d1ec;
        font-size: .83rem;
    }

    .sf-next.is-empty {
        justify-content: center;
        align-items: flex-start;
        background: var(--sf-panel);
        border: 1px dashed rgba(148,163,184,.3);
        box-shadow: none;
    }

    .sf-next.is-empty h3 {
        color: white;
        font-size: 1.3rem;
    }

    .sf-next.is-empty p {
        max-width: 420px;
        color: var(--sf-muted);
    }

    /* Attention panel */
    .sf-box {
        padding: 21px;
        border: 1px solid var(--sf-border);
        border-radius: 19px;
        background: var(--sf-panel);
        box-shadow: 0 12px 35px rgba(0,0,0,.15);
        backdrop-filter: blur(16px);
        animation: sfEnter .7s .14s ease both;
    }

    .sf-box h4 {
        margin-bottom: 16px;
        font-size: 1rem;
        font-weight: 750;
    }

    .sf-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px;
        border: 1px solid transparent;
        border-radius: 13px;
        text-decoration: none;
        color: var(--sf-text);
        transition: transform .25s ease, background .25s ease;
    }

    .sf-note + .sf-note {
        margin-top: 10px;
    }

    .sf-note:hover {
        transform: translateX(4px);
        color: white;
    }

    .sf-note b {
        display: block;
        margin-bottom: 4px;
        font-size: .9rem;
        color: #edf3ff;
    }

    .sf-note small {
        color: #a3b2cc;
    }

    .sf-note.wait {
        background: rgba(245,158,11,.09);
        border-color: rgba(245,158,11,.2);
    }

    .sf-note.no {
        background: rgba(239,68,68,.09);
        border-color: rgba(239,68,68,.2);
    }

    .sf-note.fine {
        background: rgba(34,197,94,.09);
        border-color: rgba(34,197,94,.2);
    }

    .sf-dot {
        width: 9px;
        height: 9px;
        margin-top: 5px;
        border-radius: 50%;
        flex: none;
        box-shadow: 0 0 12px currentColor;
    }

    .wait .sf-dot {
        background: #fbbf24;
        color: #fbbf24;
    }

    .no .sf-dot {
        background: #f87171;
        color: #f87171;
    }

    .fine .sf-dot {
        background: #4ade80;
        color: #4ade80;
    }

    /* Section heading */
    .sf-sec-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
    }

    .sf-sec-head h3 {
        font-size: 1.12rem;
        font-weight: 750;
    }

    .sf-sec-head a {
        color: #91adff;
        font-size: .86rem;
        font-weight: 650;
        text-decoration: none;
    }

    .sf-sec-head a:hover {
        color: white;
    }

    /* Facility cards */
    .sf-quick {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 14px;
    }

    .sf-fac {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 14px;
        border: 1px solid var(--sf-border);
        border-radius: 16px;
        background: var(--sf-panel);
        box-shadow: 0 8px 25px rgba(0,0,0,.12);
        transition:
            transform .3s ease,
            background .3s ease,
            border-color .3s ease,
            box-shadow .3s ease;
    }

    .sf-fac:hover {
        transform: translateY(-5px);
        background: var(--sf-panel-hover);
        border-color: rgba(112,150,255,.45);
        box-shadow: 0 15px 32px rgba(0,0,0,.25);
    }

    .sf-thumb {
        display: grid;
        place-items: center;
        flex: none;
        width: 64px;
        height: 64px;
        overflow: hidden;
        border: 1px solid rgba(122,157,255,.2);
        border-radius: 13px;
        background: linear-gradient(135deg, #253c70, #182b4c);
        color: #9cb8ff;
    }

    .sf-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sf-thumb svg {
        width: 26px;
        height: 26px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
    }

    .sf-fac-info {
        flex: 1;
        min-width: 0;
    }

    .sf-fac-info b {
        display: block;
        overflow: hidden;
        color: #edf3ff;
        font-size: .91rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sf-fac-info small {
        display: block;
        overflow: hidden;
        color: var(--sf-muted);
        font-size: .78rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sf-pinjam {
        flex: none;
        padding: 8px 13px;
        border: 1px solid rgba(115,152,255,.3);
        border-radius: 10px;
        background: rgba(92,127,230,.13);
        color: #a9c1ff;
        font-size: .82rem;
        font-weight: 750;
        text-decoration: none;
    }

    .sf-pinjam:hover {
        background: #5579e9;
        color: white;
    }

    /* Borrowing history */
    .sf-list {
        overflow: hidden;
        border: 1px solid var(--sf-border);
        border-radius: 17px;
        background: var(--sf-panel);
        box-shadow: 0 10px 30px rgba(0,0,0,.12);
    }

    .sf-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 19px;
        color: var(--sf-text);
        text-decoration: none;
        transition: background .2s ease, padding .2s ease;
    }

    .sf-row + .sf-row {
        border-top: 1px solid var(--sf-border);
    }

    .sf-row:hover {
        padding-left: 24px;
        background: rgba(91,128,224,.1);
        color: white;
    }

    .sf-row-main {
        flex: 1;
        min-width: 0;
    }

    .sf-row-main b {
        display: block;
        overflow: hidden;
        color: #edf3ff;
        font-size: .91rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sf-row-main small {
        color: var(--sf-muted);
        font-size: .79rem;
    }

    .sf-st {
        padding: 5px 11px;
        border-radius: 30px;
        font-size: .74rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .sf-st-wait {
        background: rgba(245,158,11,.13);
        color: #fbbf24;
    }

    .sf-st-ok {
        background: rgba(34,197,94,.13);
        color: #6ee7a0;
    }

    .sf-st-no {
        background: rgba(239,68,68,.13);
        color: #fca5a5;
    }

    .sf-st-done {
        background: rgba(148,163,184,.13);
        color: #cbd5e1;
    }

    .sf-empty {
        padding: 30px 20px;
        color: var(--sf-muted);
        text-align: center;
    }

    /* Entrance animation */
    @keyframes sfEnter {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 900px) {
        .sf-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .sf-home {
            padding: 17px;
            gap: 20px;
            border-radius: 15px;
        }

        .sf-top {
            align-items: flex-start;
        }

        .sf-cta {
            width: 100%;
        }

        .sf-next {
            padding: 21px;
        }

        .sf-row {
            flex-wrap: wrap;
        }

        .sf-sec-head {
            align-items: flex-start;
        }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
        .sf-home *,
        .sf-home *::before,
        .sf-home *::after {
            animation: none !important;
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>

<div class="sf-home">

    {{-- SAPAAN + TOMBOL UTAMA --}}
    <section class="sf-top">
        <div>
            <h2>Halo, {{ $firstName }}</h2>
            <p>
                <span data-today>{{ $todayText ?? now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
                · Mau pinjam apa hari ini?
            </p>
        </div>

        <a href="/borrowings/create" class="sf-cta">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Ajukan Peminjaman
        </a>
    </section>

    {{-- JADWAL BERIKUTNYA + PERLU PERHATIAN --}}
    <section class="sf-grid">

        @if($next)
            <div class="sf-next">
                <span class="sf-next-tag">Peminjaman berikutnya</span>

                <h3>{{ $next->facility->name ?? 'Fasilitas' }}</h3>

                <span class="sf-chip">{{ $dayLabel($next) }}</span>

                <div class="sf-next-meta">
                    <span>
                        {{ $fmt($next->start_at, 'l, d F') }}
                        · {{ $next->start_at->format('H:i') }}–{{ $next->end_at->format('H:i') }} WIB
                    </span>

                    <span>
                        {{ $next->facility->location ?? '-' }}
                        · {{ $next->units }} unit
                    </span>

                    <span>{{ $next->purpose }}</span>
                </div>

                <div class="sf-next-foot">
                    <a class="sf-next-link" href="{{ route('borrowings.show', $next->id) }}">
                        Lihat detail
                    </a>
                </div>

                @if($upcoming->count() > 1)
                    <div class="sf-more">
                        @foreach($upcoming->skip(1) as $u)
                            <span>
                                Selanjutnya: {{ $u->facility->name ?? 'Fasilitas' }}
                                · {{ $fmt($u->start_at, 'd M, H:i') }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="sf-next is-empty">
                <h3>Belum ada jadwal peminjaman</h3>

                <p>
                    Cari fasilitas yang kamu butuhkan, pilih waktunya,
                    lalu kirim pengajuan. Jadwal yang disetujui akan muncul di sini.
                </p>

                <a href="/facilities" class="sf-cta">Cari fasilitas</a>
            </div>
        @endif

        <div class="sf-box">
            <h4>Perlu perhatianmu</h4>

            @if($pendingCount > 0)
                <a href="/borrowings" class="sf-note wait">
                    <span class="sf-dot"></span>

                    <span>
                        <b>{{ $pendingCount }} pengajuan menunggu</b>
                        <small>
                            Admin belum memproses. Kamu masih bisa membatalkannya.
                        </small>
                    </span>
                </a>
            @endif

            @foreach($rejected as $r)
                <a href="{{ route('borrowings.show', $r->id) }}" class="sf-note no">
                    <span class="sf-dot"></span>

                    <span>
                        <b>{{ $r->facility->name ?? 'Pengajuan' }} ditolak</b>
                        <small>
                            {{ $r->reject_reason ?: 'Lihat detail untuk alasannya.' }}
                        </small>
                    </span>
                </a>
            @endforeach

            @if($pendingCount === 0 && $rejected->isEmpty())
                <div class="sf-note fine">
                    <span class="sf-dot"></span>

                    <span>
                        <b>Semua beres</b>
                        <small>
                            Tidak ada pengajuan yang perlu ditindaklanjuti.
                        </small>
                    </span>
                </div>
            @endif
        </div>
    </section>

    {{-- PINJAM CEPAT --}}
    <section>
        <div class="sf-sec-head">
            <h3>Siap dipinjam</h3>
            <a href="/facilities">Lihat semua fasilitas →</a>
        </div>

        @if($quick->count())
            <div class="sf-quick">
                @foreach($quick as $f)
                    @php
                        $img = $facImg($f);
                    @endphp

                    <div class="sf-fac">
                        <div class="sf-thumb">
                            @if($img)
                                <img
                                    src="{{ $img }}"
                                    alt="{{ $f->name }}"
                                    loading="lazy"
                                    onerror="this.remove()"
                                >
                            @else
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <circle cx="9" cy="9" r="1.6"/>
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                            @endif
                        </div>

                        <div class="sf-fac-info">
                            <b>{{ $f->name }}</b>
                            <small>{{ $f->location }} · {{ $f->units }} unit</small>
                        </div>

                        <a
                            class="sf-pinjam"
                            href="/borrowings/create?facility={{ $f->id }}"
                        >
                            Pinjam
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="sf-list">
                <div class="sf-empty">
                    Belum ada fasilitas yang tersedia saat ini.
                </div>
            </div>
        @endif
    </section>

    {{-- RIWAYAT SINGKAT --}}
    <section>
        <div class="sf-sec-head">
            <h3>Pengajuan terakhir</h3>
            <a href="/borrowings">Semua peminjaman →</a>
        </div>

        <div class="sf-list">
            @forelse($recent as $b)
                @php
                    $info = $statusInfo[$b->status] ?? [
                        ucfirst($b->status),
                        'sf-st-done'
                    ];

                    $label = $info[0];
                    $cls = $info[1];
                @endphp

                <a
                    class="sf-row"
                    href="{{ route('borrowings.show', $b->id) }}"
                >
                    <div class="sf-row-main">
                        <b>{{ $b->facility->name ?? 'Fasilitas' }}</b>

                        <small>
                            {{ $fmt($b->start_at, 'D, d M · H:i') }}
                            · {{ $b->purpose }}
                        </small>
                    </div>

                    <span class="sf-st {{ $cls }}">
                        {{ $label }}
                    </span>
                </a>
            @empty
                <div class="sf-empty">
                    Belum ada pengajuan. Mulai dengan menekan
                    “Ajukan Peminjaman”.
                </div>
            @endforelse
        </div>
    </section>

</div>

@endif
@endsection
