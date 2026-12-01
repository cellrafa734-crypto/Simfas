
@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';
    $isPetugas = $user->role === 'petugas';

    $iconPaths = [
        'building'  => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/>',
        'check'     => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'tools'     => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4M12 16h4M8 11h.01M8 16h.01"/>',
        'file'      => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4M10 9H8M16 13H8M16 17H8"/>',
        'arrow-up'  => '<path d="M7 17 17 7M7 7h10v10"/>',
        'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
        'activity'  => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
        'arrow-right' => '<path d="M5 12h14M12 5l7 7-7 7"/>',
        'inbox'     => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'info'      => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
        'bars'      => '<path d="M12 20V10M18 20V4M6 20v-4"/>',
        'pie'       => '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>',
    ];

    $icon = fn (string $name) => new \Illuminate\Support\HtmlString(
        '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($iconPaths[$name] ?? $iconPaths['bars']) . '</svg>'
    );

    $fmtRange = fn ($b) => $b->start_at->locale('id')->translatedFormat('d M Y, H:i') . ' - ' . $b->end_at->locale('id')->translatedFormat($b->start_at->isSameDay($b->end_at) ? 'H:i' : 'd M Y, H:i');

    $facilityStatusText = [
        'pemeliharaan' => 'Pemeliharaan',
        'tidak_dapat_digunakan' => 'Tidak dapat digunakan'
    ];

    $statStyles = [
        'Total fasilitas' => ['icon' => 'building', 'color' => 'blue'],
        'Tersedia' => ['icon' => 'check', 'color' => 'green'],
        'Dalam pemeliharaan' => ['icon' => 'tools', 'color' => 'orange'],
        'Menunggu persetujuan' => ['icon' => 'clock', 'color' => 'purple'],
        'Berlangsung hari ini' => ['icon' => 'activity', 'color' => 'teal'],
        'Total pengajuan' => ['icon' => 'clipboard', 'color' => 'navy'],
        'Pengajuan saya' => ['icon' => 'file', 'color' => 'blue'],
    ];
@endphp

<style>
.dashboard-page {
    color: #e5edff;
    animation: dashboardEnter .7s ease both;
}

.ico {
    width: 1em;
    height: 1em;
    flex: none;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.9;
    stroke-linecap: round;
    stroke-linejoin: round;
    vertical-align: -.125em;
}

@keyframes dashboardEnter {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes floatCircle {
    0%, 100% { transform: translateY(0) rotate(0); }
    50% { transform: translateY(16px) rotate(12deg); }
}

@keyframes iconFloat {
    0%, 100% { transform: translateY(-50%); }
    50% { transform: translateY(calc(-50% - 9px)); }
}

@keyframes cardEnter {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Welcome */
.welcome-panel {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 32px;
    margin-bottom: 27px;
    border: 1px solid rgba(148,183,255,.22);
    border-radius: 24px;
    color: white;
    background:
        radial-gradient(circle at 85% 15%, rgba(96,165,250,.28), transparent 30%),
        linear-gradient(125deg,#07152e 0%,#102d59 55%,#174b91 100%);
    box-shadow: 0 18px 45px rgba(3,15,38,.24);
    transition: transform .35s ease, box-shadow .35s ease;
}

.welcome-panel:hover {
    transform: translateY(-3px);
    box-shadow: 0 24px 55px rgba(3,15,38,.32);
}

.welcome-panel::before,
.welcome-panel::after {
    content: "";
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
}

.welcome-panel::before {
    width: 300px;
    height: 300px;
    right: 12%;
    top: -190px;
    background: rgba(125,177,255,.10);
    animation: floatCircle 8s ease-in-out infinite;
}

.welcome-panel::after {
    width: 230px;
    height: 230px;
    right: -55px;
    bottom: -155px;
    background: rgba(255,255,255,.08);
    animation: floatCircle 10s ease-in-out infinite reverse;
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-label {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    margin-bottom: 14px;
    border: 1px solid rgba(191,219,254,.25);
    border-radius: 30px;
    background: rgba(255,255,255,.12);
    color: #dbeafe;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    backdrop-filter: blur(10px);
}

.welcome-title {
    margin: 0 0 9px;
    color: #fff !important;
    font-size: clamp(1.4rem,3vw,2rem);
    font-weight: 800;
    letter-spacing: -.045em;
}

.welcome-description {
    max-width: 580px;
    margin: 0;
    color: rgba(255,255,255,.78);
    font-size: .9rem;
    line-height: 1.8;
}

.welcome-decoration {
    position: absolute;
    right: 45px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,.15);
    font-size: 7rem;
    filter: drop-shadow(0 12px 18px rgba(0,0,0,.15));
    animation: iconFloat 4s ease-in-out infinite;
}

/* Heading */
.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.section-heading h5 {
    margin: 0;
    color: #eaf1ff;
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: -.02em;
}

.section-caption {
    margin: 4px 0 0;
    color: #91a5c5;
    font-size: .78rem;
}

.section-heading .badge {
    padding: 8px 13px;
    border-color: rgba(148,163,184,.2) !important;
    background: rgba(19,39,72,.75) !important;
    color: #cbdafa !important;
}

/* Statistics */
.stat-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
    height: 100%;
    min-height: 112px;
    overflow: hidden;
    padding: 21px;
    border: 1px solid rgba(148,163,184,.18);
    border-radius: 19px;
    background: linear-gradient(145deg,#172b4d,#10213e);
    box-shadow: 0 8px 18px rgba(2,12,30,.16), inset 0 1px 0 rgba(255,255,255,.055);
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    animation: cardEnter .55s ease both;
}

.stat-card:hover {
    transform: translateY(-6px) perspective(900px) rotateX(2deg);
    border-color: rgba(125,174,255,.4);
    box-shadow: 0 17px 30px rgba(2,12,30,.25), inset 0 1px 0 rgba(255,255,255,.08);
}

.stat-icon {
    display: grid;
    place-items: center;
    flex: none;
    width: 51px;
    height: 51px;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 15px;
    font-size: 1.4rem;
    box-shadow: 0 7px 15px rgba(0,0,0,.12);
}

.stat-icon.blue { color: #8dbbff; background: rgba(37,99,235,.19); }
.stat-icon.green { color: #70e0ad; background: rgba(21,148,91,.18); }
.stat-icon.orange { color: #ffc778; background: rgba(217,119,6,.18); }
.stat-icon.purple { color: #c3a2ff; background: rgba(124,58,237,.19); }
.stat-icon.navy { color: #a9c8ff; background: rgba(30,64,120,.5); }
.stat-icon.teal { color: #72e2df; background: rgba(15,138,138,.19); }

.stat-body { min-width: 0; }

.stat-value {
    color: #f4f7ff;
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.04em;
}

.stat-label {
    margin-top: 7px;
    color: #9eb0ce;
    font-size: .8rem;
    font-weight: 600;
}

.stat-indicator {
    position: absolute;
    left: 0;
    top: 22px;
    bottom: 22px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: #2563eb;
}

.stat-indicator.green { background: #16a36a; }
.stat-indicator.orange { background: #f59e0b; }
.stat-indicator.purple { background: #8b5cf6; }
.stat-indicator.navy { background: #0e2a5c; }
.stat-indicator.teal { background: #14b8b8; }

/* Panels */
.dashboard-panel {
    height: 100%;
    padding: 23px;
    border: 1px solid rgba(148,163,184,.17);
    border-radius: 20px;
    background: linear-gradient(145deg,#172b4b,#10213c);
    box-shadow: 0 9px 22px rgba(2,12,30,.15), inset 0 1px 0 rgba(255,255,255,.045);
    transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
    animation: cardEnter .65s ease both;
}

.dashboard-panel:hover {
    transform: translateY(-3px);
    border-color: rgba(125,174,255,.28);
    box-shadow: 0 16px 30px rgba(2,12,30,.23);
}

.panel-title {
    margin: 0;
    color: #edf3ff;
    font-size: 1rem;
    font-weight: 800;
}

.panel-subtitle {
    margin-top: 5px;
    color: #91a5c5;
    font-size: .76rem;
}

/* Table */
.table-dashboard {
    min-width: 480px;
    margin-top: 18px;
    color: #dce7fb;
    border-color: rgba(148,163,184,.12);
}

.table-dashboard th {
    padding: 13px 12px !important;
    background: #203654 !important;
    color: #a9bddb !important;
    border-color: rgba(148,163,184,.12) !important;
    font-size: .68rem !important;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.table-dashboard td {
    padding: 14px 12px !important;
    color: #dce7fb;
    border-color: rgba(148,163,184,.10);
    background: transparent;
    font-size: .8rem;
}

.table-dashboard tbody tr {
    transition: background .2s ease;
}

.table-dashboard tbody tr:hover {
    background: rgba(96,165,250,.07);
}

.table-dashboard .text-secondary {
    color: #91a5c5 !important;
}

.person-name {
    color: #e3ecff;
    font-weight: 700;
}

/* Status */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 30px;
    font-size: .68rem;
    font-weight: 700;
    white-space: nowrap;
}

.status-menunggu { color: #ffd477; background: rgba(161,98,7,.2); }
.status-disetujui { color: #7ce5a9; background: rgba(22,101,52,.22); }
.status-ditolak { color: #ff9a9a; background: rgba(153,27,27,.22); }
.status-dipinjam { color: #9bc5ff; background: rgba(29,78,216,.22); }
.status-selesai { color: #cbd5e1; background: rgba(71,85,105,.3); }
.status-pemeliharaan { color: #ffd477; background: rgba(180,83,9,.22); }
.status-tidak_dapat_digunakan { color: #ff9a9a; background: rgba(153,27,27,.22); }
.status-default { color: #cbd5e1; background: rgba(71,85,105,.25); }

/* Empty state */
.empty-state {
    padding: 35px 15px;
    text-align: center;
    color: #91a5c5;
}

.empty-state .ico {
    display: block;
    margin: 0 auto 10px;
    font-size: 2rem;
    color: #6683ad;
}

/* Operational list */
.op-list {
    margin: 16px 0 0;
    padding: 0;
    list-style: none;
}

.op-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 13px 0;
    border-top: 1px solid rgba(148,163,184,.13);
    transition: background .25s ease, padding .25s ease;
}

.op-item:first-child { border-top: 0; padding-top: 0; }
.op-item:last-child { padding-bottom: 0; }

.op-item:hover {
    padding-left: 8px;
    padding-right: 8px;
    border-radius: 10px;
    background: rgba(255,255,255,.035);
}

.op-main { min-width: 0; }

.op-title {
    color: #e3ecff;
    font-size: .86rem;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.op-sub {
    margin-top: 2px;
    color: #91a5c5;
    font-size: .76rem;
    overflow-wrap: anywhere;
}

.op-meta {
    flex: none;
    text-align: right;
    color: #d4e1f7;
    font-size: .76rem;
    font-weight: 600;
}

.op-action {
    flex: none;
    padding: 7px 14px;
    border: 1px solid rgba(96,165,250,.2);
    border-radius: 9px;
    background: rgba(37,99,235,.16);
    color: #a9ceff;
    font-size: .76rem;
    font-weight: 700;
    text-decoration: none;
    transition: .25s ease;
}

.op-action:hover {
    transform: translateY(-2px);
    background: rgba(37,99,235,.3);
    color: #fff;
}

.count-badge {
    padding: 5px 11px;
    border: 1px solid rgba(167,139,250,.2);
    border-radius: 30px;
    background: rgba(124,58,237,.16);
    color: #d1baff;
    font-size: .72rem;
    font-weight: 700;
}

/* Links and petugas note */
.dashboard-link {
    color: #8dbbff;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    transition: color .2s ease;
}

.dashboard-link:hover { color: #d3e5ff; }

.petugas-note {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    padding: 17px 19px;
    border: 1px solid rgba(96,165,250,.2);
    border-radius: 15px;
    background: rgba(37,99,235,.12);
    color: #d5e5ff;
}

.petugas-note .note-text {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    min-width: 0;
    flex: 1 1 260px;
}

.petugas-note .note-text .ico {
    margin-top: 3px;
    color: #8dbbff;
    font-size: 1.1rem;
}

.petugas-note .btn {
    border: 0;
    border-radius: 9px;
    background: #2563eb;
    box-shadow: 0 5px 13px rgba(37,99,235,.2);
    transition: .25s ease;
}

.petugas-note .btn:hover {
    transform: translateY(-2px);
    background: #3b82f6;
}

/* Responsive */
@media (max-width: 767.98px) {
    .dashboard-page .table-dashboard { min-width: 480px; }
    .dashboard-page .table-dashboard tbody td { min-width: 0; }
}

@media (max-width: 575px) {
    .welcome-panel { padding: 24px 21px; border-radius: 19px; }
    .welcome-decoration { right: 10px; font-size: 4rem; opacity: .5; }
    .stat-card { min-height: 94px; padding: 16px; }
    .stat-value { font-size: 1.6rem; }
    .dashboard-panel { padding: 17px; }
    .op-item { flex-wrap: wrap; }
    .op-meta { text-align: left; }
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
    .dashboard-page,
    .stat-card,
    .dashboard-panel,
    .welcome-decoration,
    .welcome-panel,
    .welcome-panel::before,
    .welcome-panel::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="dashboard-page">

    {{-- SAMBUTAN --}}
    <section class="welcome-panel">
        <div class="welcome-content">
            <div class="welcome-label">
                {!! $icon('grid') !!}
                SIMFAS KAMPUS
            </div>

            <h2 class="welcome-title">
                Selamat datang, {{ $user->name }}!
            </h2>

            <p class="welcome-description">
                @if($isAdmin)
                    Selamat bekerja. Pantau pengajuan yang perlu diputuskan,
                    jadwal peminjaman, dan kondisi fasilitas kampus.
                @else
                    Selamat datang di Sistem Informasi Manajemen Fasilitas Kampus.
                    Temukan fasilitas dan pantau pengajuan peminjamanmu dengan mudah.
                @endif
            </p>
        </div>

        <span class="welcome-decoration" aria-hidden="true">{!! $icon('building') !!}</span>
    </section>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <div>
            <h5>Ringkasan Statistik</h5>
            <p class="section-caption">Informasi terkini sistem fasilitas kampus</p>
        </div>
        <span class="badge rounded-pill text-bg-light border">
            <span class="text-primary me-1">{!! $icon('activity') !!}</span>
            Ringkasan
        </span>
    </div>

    <div class="row g-3 mb-4">
        @foreach($stats as $label => $value)
            @php
                $style = $statStyles[$label] ?? [
                    'icon' => 'bars',
                    'color' => 'blue'
                ];
            @endphp

            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card">
                    <div class="stat-icon {{ $style['color'] }}">
                        {!! $icon($style['icon']) !!}
                    </div>

                    <div class="stat-body">
                        <div class="stat-value">{{ number_format($value) }}</div>
                        <div class="stat-label">{{ $label }}</div>
                    </div>

                    <div class="stat-indicator {{ $style['color'] }}"></div>
                </div>
            </div>
        @endforeach
    </div>

    @if($isAdmin)
        {{-- PERLU DIPUTUSKAN & JADWAL TERDEKAT --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-xl-7">
                <div class="dashboard-panel">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <h6 class="panel-title">Perlu Diputuskan</h6>
                            <p class="panel-subtitle mb-0">Pengajuan menunggu persetujuan, yang terlama di atas</p>
                        </div>
                        @if(($stats['Menunggu persetujuan'] ?? 0) > 0)
                            <span class="count-badge">{{ $stats['Menunggu persetujuan'] }} menunggu</span>
                        @endif
                    </div>

                    @forelse($pendingQueue as $b)
                        @if($loop->first)<ul class="op-list">@endif
                        <li class="op-item">
                            <div class="op-main">
                                <div class="op-title">{{ $b->user->name ?? 'Pengguna' }} <span class="text-secondary fw-normal">- {{ $b->facility->name ?? 'Fasilitas' }}, {{ $b->units }} unit</span></div>
                                <div class="op-sub">{{ $fmtRange($b) }}</div>
                            </div>
                            <a href="{{ route('borrowings.show', $b) }}" class="op-action">Tinjau</a>
                        </li>
                        @if($loop->last)</ul>@endif
                    @empty
                        <div class="empty-state">
                            {!! $icon('check') !!}
                            <div class="fw-semibold">Tidak ada pengajuan yang menunggu</div>
                            <small>Semua pengajuan sudah diproses.</small>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="dashboard-panel">
                    <h6 class="panel-title">Jadwal Terdekat</h6>
                    <p class="panel-subtitle mb-0">Peminjaman disetujui yang akan atau sedang berlangsung</p>

                    @forelse($upcomingSchedule as $b)
                        @if($loop->first)<ul class="op-list">@endif
                        <li class="op-item">
                            <div class="op-main">
                                <div class="op-title">{{ $b->facility->name ?? 'Fasilitas' }}</div>
                                <div class="op-sub">{{ $b->user->name ?? 'Pengguna' }}, {{ $b->units }} unit</div>
                            </div>
                            <div class="op-meta">
                                {{ $b->start_at->locale('id')->translatedFormat('d M Y') }}<br>
                                <span class="text-secondary fw-normal">{{ $b->start_at->format('H:i') }} - {{ $b->end_at->format('H:i') }}</span>
                            </div>
                        </li>
                        @if($loop->last)</ul>@endif
                    @empty
                        <div class="empty-state">
                            {!! $icon('inbox') !!}
                            <div class="fw-semibold">Belum ada jadwal mendatang</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @if($isAdmin)
            <div class="col-12 col-xl-7">
                {{-- AKTIVITAS TERBARU --}}
                <div class="dashboard-panel">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="panel-title">Aktivitas Peminjaman Terbaru</h6>
                            <p class="panel-subtitle">
                                @if($isAdmin)
                                    Daftar pengajuan peminjaman terbaru dari pengguna
                                @else
                                    Riwayat pengajuan peminjaman milikmu
                                @endif
                            </p>
                        </div>

                        @unless($isPetugas)
                            <a href="/borrowings" class="dashboard-link">
                                Lihat semua <span class="ms-1">{!! $icon('arrow-right') !!}</span>
                            </a>
                        @endunless
                    </div>

                    @if($recentBorrowings->count())
                        <div class="table-responsive">
                            <table class="table table-dashboard align-middle">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        @if($isAdmin)
                                            <th>Pengguna</th>
                                        @endif
                                        <th>Fasilitas</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($recentBorrowings as $index => $borrowing)
                                        @php
                                            $status = strtolower((string) $borrowing->status);

                                            $statusClass = match($status) {
                                                'menunggu' => 'status-menunggu',
                                                'disetujui' => 'status-disetujui',
                                                'ditolak' => 'status-ditolak',
                                                'dipinjam' => 'status-dipinjam',
                                                'selesai' => 'status-selesai',
                                                default => 'status-default',
                                            };
                                        @endphp

                                        <tr>
                                            <td class="text-secondary">{{ $index + 1 }}</td>

                                            @if($isAdmin)
                                                <td>
                                                    <span class="person-name">
                                                        {{ $borrowing->user->name ?? 'Pengguna' }}
                                                    </span>
                                                </td>
                                            @endif

                                            <td>
                                                <span class="person-name">
                                                    {{ $borrowing->facility->name ?? $borrowing->facility->nama ?? 'Fasilitas' }}
                                                </span>
                                            </td>

                                            <td class="text-secondary">
                                                {{ $borrowing->created_at?->format('d/m/Y') ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="status-pill {{ $statusClass }}">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block"></span>
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            {!! $icon('inbox') !!}
                            <div class="fw-semibold">Belum ada aktivitas peminjaman</div>
                            <small>Data pengajuan akan muncul di sini.</small>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- FASILITAS TIDAK TERSEDIA --}}
        <div class="col-12 {{ $isAdmin ? 'col-xl-5' : '' }}">
            <div class="dashboard-panel">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <h6 class="panel-title">Fasilitas Tidak Tersedia</h6>
                        <p class="panel-subtitle mb-0">Sedang pemeliharaan atau tidak dapat digunakan</p>
                    </div>
                    <a href="/facilities" class="dashboard-link">Kelola</a>
                </div>

                @forelse($attentionFacilities as $f)
                    @if($loop->first)<ul class="op-list">@endif
                    <li class="op-item">
                        <div class="op-main">
                            <div class="op-title">{{ $f->name }}</div>
                            <div class="op-sub">{{ $f->code }}, {{ $f->location }}</div>
                        </div>
                        <span class="status-pill status-{{ $f->status }}">{{ $facilityStatusText[$f->status] ?? ucfirst($f->status) }}</span>
                    </li>
                    @if($loop->last)</ul>@endif
                @empty
                    <div class="empty-state">
                        {!! $icon('check') !!}
                        <div class="fw-semibold">Semua fasilitas dapat digunakan</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @if($isPetugas)
        <div class="alert petugas-note" role="status">
            <div class="note-text">
                {!! $icon('info') !!}
                <span>Anda dapat melihat daftar dan kondisi fasilitas pada menu Fasilitas.</span>
            </div>
            <a href="/facilities" class="btn btn-primary btn-sm">Buka Daftar Fasilitas</a>
        </div>
    @endif

</div>
