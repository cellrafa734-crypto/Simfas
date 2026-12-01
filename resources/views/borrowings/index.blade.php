
@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();

    $statusConfig = [
        'menunggu'         => ['Menunggu', 'st-wait', 'menunggu'],
        'disetujui'        => ['Disetujui', 'st-ok', 'disetujui'],
        'sedang_digunakan' => ['Sedang digunakan', 'st-ok', 'disetujui'],
        'selesai'          => ['Selesai', 'st-done', 'riwayat'],
        'ditolak'          => ['Ditolak', 'st-no', 'riwayat'],
        'dibatalkan'       => ['Dibatalkan', 'st-done', 'riwayat'],
    ];

    $fmt = fn ($d, $f) => $d->copy()->locale('id')->translatedFormat($f);
@endphp

<style>
    /* =========================================
       DASAR HALAMAN
    ========================================= */

    .sf-bp {
        display: grid;
        gap: 24px;
        max-width: 1100px;
    }

    .sf-bp h2,
    .sf-bp h4 {
        margin: 0;
    }

    .sf-bp-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .sf-bp-head h2 {
        font-size: 1.8rem;
        font-weight: 850;
        letter-spacing: -1px;
        color: #10264b;
    }

    .sf-bp-head p {
        margin: 7px 0 0;
        font-size: .96rem;
        color: #718096;
    }

    /* =========================================
       TOMBOL UTAMA
    ========================================= */

    .sf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 14px;
        font-weight: 700;
        font-size: .92rem;
        text-decoration: none;
        cursor: pointer;
        color: #fff;
        background: linear-gradient(145deg, #4388ff, #1554d1);
        box-shadow:
            0 5px 0 #1243a5,
            0 9px 18px rgba(21,84,209,.25);
        transition: all .2s ease;
    }

    .sf-btn:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow:
            0 7px 0 #1243a5,
            0 13px 22px rgba(21,84,209,.3);
    }

    .sf-btn:active {
        transform: translateY(3px);
        box-shadow:
            0 2px 0 #1243a5,
            0 4px 8px rgba(21,84,209,.2);
    }

    /* =========================================
       AREA TAB DAN PENCARIAN
    ========================================= */

    .sf-bar {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .sf-tabs {
        display: inline-flex;
        gap: 10px;
        padding: 10px;
        border: 1px solid #dce6f5;
        border-radius: 19px;
        background: linear-gradient(145deg, #e4edfb, #f8faff);
        box-shadow:
            7px 7px 16px rgba(31,65,115,.12),
            -6px -6px 15px rgba(255,255,255,.95);
        flex-wrap: wrap;
    }

    .sf-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 20px;
        border: 1px solid #e0e9f6;
        border-radius: 13px;
        background: linear-gradient(145deg, #ffffff, #edf3fc);
        color: #52647f;
        font-size: .9rem;
        font-weight: 750;
        cursor: pointer;
        white-space: nowrap;
        box-shadow:
            4px 4px 8px rgba(36,66,110,.13),
            -3px -3px 7px rgba(255,255,255,.95);
        transition: all .2s ease;
    }

    .sf-tab:hover {
        color: #1554d1;
        transform: translateY(-3px);
        border-color: #b8d0fa;
    }

    .sf-tab.on {
        color: #fff;
        border: 1px solid #4b8cff;
        background: linear-gradient(145deg, #4388ff, #1554d1);
        box-shadow:
            0 5px 0 #123f9c,
            0 9px 17px rgba(21,84,209,.25);
        transform: translateY(-2px);
    }

    .sf-tab.on:hover {
        color: #fff;
    }

    .sf-tab:active {
        transform: translateY(3px);
        box-shadow: 0 1px 0 #123f9c;
    }

    .sf-pill {
        min-width: 20px;
        padding: 2px 7px;
        border-radius: 999px;
        background: #f59e0b;
        color: #fff;
        font-size: .72rem;
        font-weight: 800;
        text-align: center;
    }

    .sf-find {
        position: relative;
        flex: 1;
        min-width: 200px;
        max-width: 340px;
    }

    .sf-find svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        stroke: var(--muted);
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
    }

    .sf-find input {
        width: 100%;
        min-height: 48px;
        padding: 10px 14px 10px 42px;
        border: 1px solid #dce6f4;
        border-radius: 15px;
        background: linear-gradient(145deg, #ffffff, #f7faff);
        font-size: .9rem;
        box-shadow:
            inset 3px 3px 6px rgba(31,65,115,.06),
            0 4px 12px rgba(31,65,115,.05);
        transition: all .2s ease;
    }

    .sf-find input:focus {
        outline: none;
        border-color: #75a8ff;
        box-shadow:
            0 0 0 4px rgba(59,130,246,.12),
            0 7px 16px rgba(31,65,115,.08);
    }

    /* =========================================
       KARTU PEMINJAMAN
    ========================================= */

    .sf-items {
        display: grid;
        gap: 14px;
    }

    .sf-item {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 68px 1fr auto;
        gap: 16px;
        align-items: center;
        padding: 21px;
        border: 1px solid #e0e9f5;
        border-radius: 20px;
        background: linear-gradient(145deg, #ffffff, #f9fbff);
        box-shadow:
            0 5px 12px rgba(28,54,91,.05),
            0 12px 25px rgba(28,54,91,.045);
        transition: all .25s ease;
        animation: sfIn .4s ease backwards;
    }

    .sf-item::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, #4388ff, #1554d1);
        opacity: .8;
    }

    .sf-item:hover {
        transform: translateY(-5px);
        border-color: #c4d8f7;
        box-shadow:
            0 9px 18px rgba(28,54,91,.08),
            0 18px 35px rgba(28,54,91,.09);
    }

    @keyframes sfIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    /* Tanggal */
    .sf-date {
        width: 68px;
        padding: 11px 0;
        border: 1px solid #d9e8ff;
        border-radius: 16px;
        background: linear-gradient(145deg, #f1f7ff, #dceaff);
        text-align: center;
        line-height: 1.1;
        box-shadow:
            4px 4px 9px rgba(38,86,151,.12),
            -3px -3px 8px rgba(255,255,255,.95);
    }

    .sf-date b {
        display: block;
        color: #15366d;
        font-size: 1.65rem;
        font-weight: 850;
    }

    .sf-date span {
        color: #2463d5;
        font-size: .72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    /* Informasi peminjaman */
    .sf-main {
        min-width: 0;
        display: grid;
        gap: 4px;
    }

    .sf-main h4 {
        color: #152c50;
        font-size: 1.08rem;
        font-weight: 850;
    }

    .sf-meta {
        color: #52647e;
        font-size: .88rem;
    }

    .sf-purpose {
        color: #8290a4;
        font-size: .87rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sf-who {
        color: #2862cf;
        font-size: .86rem;
        font-weight: 800;
    }

    .sf-reason {
        margin-top: 6px;
        padding: 7px 11px;
        border-radius: 10px;
        background: #fef2f2;
        border: 1px solid #fbcaca;
        color: #991b1b;
        font-size: .83rem;
    }

    /* =========================================
       STATUS
    ========================================= */

    .sf-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .sf-st {
        padding: 7px 13px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: .78rem;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 3px 7px rgba(20,40,70,.06);
    }

    .st-wait {
        color: #986000;
        background: linear-gradient(145deg, #fff8df, #ffedb5);
        border-color: #f8df9a;
    }

    .st-ok {
        color: #087344;
        background: linear-gradient(145deg, #e6fff1, #c9f5dd);
        border-color: #b3ebcc;
    }

    .st-no {
        color: #b42332;
        background: linear-gradient(145deg, #fff0f0, #ffdada);
        border-color: #f6c5c5;
    }

    .st-done {
        color: #475569;
        background: linear-gradient(145deg, #f1f5f9, #dfe7f0);
        border-color: #d4deea;
    }

    /* =========================================
       TOMBOL AKSI KARTU
    ========================================= */

    .sf-acts {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
    }

    .sf-acts form {
        margin: 0;
    }

    .sf-a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 15px;
        border: 1px solid #d7e5fa;
        border-radius: 11px;
        background: linear-gradient(145deg, #ffffff, #eaf2ff);
        color: #2059bf;
        font-size: .83rem;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
        box-shadow:
            0 3px 0 #d4e2f5,
            0 5px 9px rgba(35,76,135,.08);
        transition: all .18s ease;
    }

    .sf-a:hover {
        color: #fff;
        background: linear-gradient(145deg, #4388ff, #1554d1);
        border-color: #2868df;
        transform: translateY(-2px);
        box-shadow: 0 5px 0 #1746a5;
    }

    .sf-a:active {
        transform: translateY(2px);
        box-shadow: 0 1px 0 #1746a5;
    }

    .sf-a.ok {
        color: #fff;
        border-color: #159653;
        background: linear-gradient(145deg, #27bd76, #12834e);
        box-shadow:
            0 4px 0 #08663a,
            0 6px 10px rgba(18,131,78,.15);
    }

    .sf-a.ok:hover {
        background: linear-gradient(145deg, #20a968, #087343);
        transform: translateY(-2px);
        box-shadow: 0 6px 0 #08663a;
    }

    .sf-a.bad {
        color: #c02e3a;
        border-color: #f4cccc;
        background: linear-gradient(145deg, #fff, #fff0f0);
        box-shadow: 0 3px 0 #f1d1d1;
    }

    .sf-a.bad:hover {
        color: #fff;
        background: linear-gradient(145deg, #f45c68, #cf2938);
        border-color: #cf2938;
        box-shadow: 0 5px 0 #a51c29;
    }

    /* Form penolakan */
    .sf-rej {
        position: relative;
    }

    .sf-rej summary {
        list-style: none;
    }

    .sf-rej summary::-webkit-details-marker {
        display: none;
    }

    .sf-rej[open] summary {
        background: #dc2626;
        border-color: #dc2626;
        color: #fff;
    }

    .sf-rej form {
        display: flex;
        gap: 6px;
        margin-top: 8px;
    }

    .sf-rej input {
        width: 210px;
        max-width: 100%;
        min-height: 36px;
        padding: 7px 11px;
        border: 1px solid #e8caca;
        border-radius: 10px;
        background: #fff;
        font-size: .84rem;
    }

    .sf-rej input:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,.15);
    }

    /* =========================================
       EMPTY STATE
    ========================================= */

    .sf-empty {
        text-align: center;
        padding: 55px 20px;
        border: 1px dashed #b9cce8;
        border-radius: 20px;
        background: linear-gradient(145deg, #ffffff, #f2f7ff);
        color: #8290a4;
        box-shadow: 0 8px 20px rgba(30,64,110,.05);
    }

    .sf-empty h4 {
        color: #19345e;
        font-size: 1.12rem;
        font-weight: 850;
        margin-bottom: 6px;
    }

    .sf-empty p {
        color: #8290a4;
    }

    .sf-empty .sf-btn {
        margin-top: 14px;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 720px) {
        .sf-bp-head h2 {
            font-size: 1.5rem;
        }

        .sf-tabs {
            display: flex;
            width: 100%;
            gap: 8px;
        }

        .sf-tab {
            flex: 1;
            padding: 10px 9px;
            font-size: .8rem;
        }

        .sf-find {
            max-width: none;
        }

        .sf-btn.sf-new {
            width: 100%;
        }

        .sf-item {
            grid-template-columns: 56px 1fr;
            padding: 16px;
            border-radius: 16px;
        }

        .sf-date {
            width: 56px;
        }

        .sf-side {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .sf-acts {
            gap: 7px;
        }

        .sf-a {
            padding: 8px 11px;
            font-size: .78rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sf-item {
            animation: none;
        }

        .sf-tab,
        .sf-a,
        .sf-btn {
            transition: none;
        }
    }
</style>

<div class="sf-bp">

    {{-- HEADER --}}
    <section class="sf-bp-head">
        <div>
            <h2>Peminjaman</h2>
            <p>
                @if($isAdmin)
                    Proses pengajuan dari mahasiswa dan organisasi.
                @else
                    Pantau status pengajuanmu di satu tempat.
                @endif
            </p>
        </div>

        @unless($isAdmin)
            <a href="/borrowings/create" class="sf-btn sf-new">
                ＋ Ajukan Peminjaman
            </a>
        @endunless
    </section>

    {{-- TAB STATUS DAN PENCARIAN --}}
    <section class="sf-bar">

        <div class="sf-tabs" id="sfTabs" role="tablist">

            <button type="button" class="sf-tab on" data-group="">
                Semua
            </button>

            <button type="button" class="sf-tab" data-group="menunggu">
                Menunggu

                @if($pendingBorrowings > 0)
                    <span class="sf-pill">{{ $pendingBorrowings }}</span>
                @endif
            </button>

            <button type="button" class="sf-tab" data-group="disetujui">
                Disetujui
            </button>

            <button type="button" class="sf-tab" data-group="riwayat">
                Riwayat
            </button>

        </div>

        <div class="sf-find">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>

            <input
                type="search"
                id="sfFind"
                placeholder="Cari fasilitas atau kegiatan..."
                aria-label="Cari peminjaman"
                autocomplete="off"
            >
        </div>

    </section>

    {{-- DAFTAR PEMINJAMAN --}}
    <section class="sf-items" id="sfItems">

        @forelse($items as $b)

            @php
                $conf = $statusConfig[$b->status] ?? [
                    ucfirst($b->status),
                    'st-done',
                    'riwayat'
                ];

                $userName = $b->user->name ?? 'Pengguna';

                $facilityName = $b->facility->name
                    ?? 'Fasilitas tidak tersedia';

                $sameDay = $b->start_at->isSameDay($b->end_at);
            @endphp

            <article
                class="sf-item"
                style="animation-delay: {{ min($loop->index, 8) * 35 }}ms"
                data-group="{{ $conf[2] }}"
                data-search="{{ strtolower($userName . ' ' . $facilityName . ' ' . ($b->purpose ?? '') . ' ' . $conf[0]) }}"
            >

                {{-- TANGGAL --}}
                <div class="sf-date" aria-hidden="true">
                    <b>{{ $b->start_at->format('d') }}</b>
                    <span>{{ $fmt($b->start_at, 'M') }}</span>
                </div>

                {{-- INFORMASI PEMINJAMAN --}}
                <div class="sf-main">

                    @if($isAdmin)
                        <span class="sf-who">{{ $userName }}</span>
                    @endif

                    <h4>
                        {{ $facilityName }} · {{ $b->units }} unit
                    </h4>

                    <span class="sf-meta">
                        @if($sameDay)
                            {{ $fmt($b->start_at, 'l, d F Y') }}
                            ·
                            {{ $b->start_at->format('H:i') }}–{{ $b->end_at->format('H:i') }} WIB
                        @else
                            {{ $fmt($b->start_at, 'd M, H:i') }}
                            →
                            {{ $fmt($b->end_at, 'd M Y, H:i') }} WIB
                        @endif
                    </span>

                    <span class="sf-purpose">
                        {{ $b->purpose }}
                    </span>

                    @if($b->reject_reason)
                        <div class="sf-reason">
                            Alasan: {{ $b->reject_reason }}
                        </div>
                    @endif

                </div>

                {{-- STATUS DAN TOMBOL --}}
                <div class="sf-side">

                    <span class="sf-st {{ $conf[1] }}">
                        {{ $conf[0] }}
                    </span>

                    <div class="sf-acts">

                        {{-- DETAIL --}}
                        <a
                            href="{{ route('borrowings.show', $b->id) }}"
                            class="sf-a"
                        >
                            Detail
                        </a>

                        {{-- ADMIN: SETUJUI ATAU TOLAK --}}
                        @if($isAdmin && $b->status === 'menunggu')

                            <form
                                method="POST"
                                action="/borrowings/{{ $b->id }}/approve"
                                onsubmit="return confirm('Setujui pengajuan peminjaman ini?')"
                            >
                                @csrf

                                <button type="submit" class="sf-a ok">
                                    Setujui
                                </button>
                            </form>

                            <details class="sf-rej">

                                <summary class="sf-a bad">
                                    Tolak
                                </summary>

                                <form
                                    method="POST"
                                    action="/borrowings/{{ $b->id }}/reject"
                                    onsubmit="return confirm('Tolak pengajuan peminjaman ini?')"
                                >
                                    @csrf

                                    <input
                                        type="text"
                                        name="reject_reason"
                                        placeholder="Alasan penolakan..."
                                        maxlength="255"
                                        required
                                    >

                                    <button type="submit" class="sf-a bad">
                                        Kirim
                                    </button>
                                </form>

                            </details>

                        {{-- ADMIN: MULAI DIGUNAKAN --}}
                        @elseif($isAdmin && $b->status === 'disetujui')

                            <form
                                method="POST"
                                action="/borrowings/{{ $b->id }}/start"
                                onsubmit="return confirm('Mulai penggunaan fasilitas ini?')"
                            >
                                @csrf

                                <button type="submit" class="sf-a ok">
                                    Mulai Digunakan
                                </button>
                            </form>

                        {{-- ADMIN: TANDAI SELESAI --}}
                        @elseif($isAdmin && $b->status === 'sedang_digunakan')

                            <form
                                method="POST"
                                action="/borrowings/{{ $b->id }}/finish"
                                onsubmit="return confirm('Tandai peminjaman ini sebagai selesai?')"
                            >
                                @csrf

                                <button type="submit" class="sf-a ok">
                                    Tandai Selesai
                                </button>
                            </form>

                        {{-- PENGGUNA: BATALKAN PENGAJUAN SENDIRI --}}
                        @elseif($b->user_id === auth()->id() && $b->status === 'menunggu')

                            <form
                                method="POST"
                                action="/borrowings/{{ $b->id }}/cancel"
                                onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')"
                            >
                                @csrf

                                <button type="submit" class="sf-a bad">
                                    Batalkan
                                </button>
                            </form>

                        @endif

                    </div>
                </div>

            </article>

        @empty

            <div class="sf-empty">
                <h4>Belum ada pengajuan</h4>

                <p>
                    Pengajuan peminjaman fasilitas akan muncul di sini.
                </p>

                @unless($isAdmin)
                    <a href="/facilities" class="sf-btn">
                        Cari fasilitas untuk dipinjam
                    </a>
                @endunless
            </div>

        @endforelse

        {{-- HASIL PENCARIAN KOSONG --}}
        <div class="sf-empty" id="sfNone" style="display:none;">
            <h4>Tidak ada yang cocok</h4>
            <p>Coba ganti tab atau kata kunci pencarian.</p>
        </div>

    </section>

    {{-- PAGINATION --}}
    @if($items->hasPages())
        <div>
            {{ $items->links() }}
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var tabs = document.getElementById('sfTabs');
    var find = document.getElementById('sfFind');
    var rows = document.querySelectorAll('.sf-item');
    var none = document.getElementById('sfNone');

    var group = '';

    function apply() {
        var q = find.value.toLowerCase().trim();
        var shown = 0;

        rows.forEach(function (r) {

            var ok =
                (!group || r.dataset.group === group) &&
                (r.dataset.search || '').includes(q);

            r.style.display = ok ? '' : 'none';

            if (ok) {
                shown++;
            }
        });

        if (none) {
            none.style.display =
                rows.length > 0 && shown === 0 ? '' : 'none';
        }
    }

    tabs.addEventListener('click', function (e) {

        var btn = e.target.closest('.sf-tab');

        if (!btn) return;

        tabs.querySelectorAll('.sf-tab').forEach(function (b) {
            b.classList.remove('on');
        });

        btn.classList.add('on');

        group = btn.dataset.group || '';

        apply();
    });

    find.addEventListener('input', apply);

});
</script>

@endsection
