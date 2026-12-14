@extends('layouts.dashboard')

@section('title', 'Log Harian Peserta')

@section('page-title', 'Log Harian')

@section('page-description', 'Catat dan lihat aktivitas harian selama magang')

@section('content')

<style>
    .log-page {
        width: 100%;
    }

    /* ================= HEADER ================= */

    .log-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 22px;
    }

    .log-header-title h2 {
        margin: 0 0 6px;
        color: #17386b;
        font-size: 25px;
        font-weight: 700;
    }

    .log-header-title p {
        margin: 0;
        color: #7b8ba1;
        font-size: 13px;
    }

    .header-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    /* ================= BUTTON ================= */

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary {
        background: #1769d3;
        color: white;
    }

    .btn-primary:hover {
        background: #1258b3;
        color: white;
        transform: translateY(-1px);
    }

    .btn-excel {
        background: #16834a;
        color: white;
    }

    .btn-excel:hover {
        background: #126d3d;
        color: white;
        transform: translateY(-1px);
    }

    /* ================= SUCCESS ================= */

    .success-alert {
        background: #e9f9ef;
        border: 1px solid #bce8ca;
        color: #176b3c;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    /* ================= CARD ================= */

    .log-card {
        background: #ffffff;
        border: 1px solid #e6ecf3;
        border-radius: 15px;
        box-shadow: 0 7px 22px rgba(30, 72, 135, .07);
        overflow: hidden;
    }

    .card-top {
        padding: 20px 22px;
        border-bottom: 1px solid #edf1f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .card-title {
        margin: 0;
        color: #203b64;
        font-size: 17px;
        font-weight: 700;
    }

    .card-subtitle {
        margin-top: 5px;
        color: #8997aa;
        font-size: 12px;
    }

    /* ================= TABLE ================= */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .log-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .log-table thead {
        background: #f3f7fc;
    }

    .log-table th {
        padding: 14px 13px;
        color: #365477;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #dfe7f1;
        white-space: nowrap;
    }

    .log-table td {
        padding: 14px 13px;
        color: #53657e;
        font-size: 13px;
        vertical-align: top;
        border-bottom: 1px solid #edf1f6;
        line-height: 1.5;
    }

    .log-table tbody tr:hover {
        background: #f9fbfe;
    }

    .log-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number {
        width: 55px;
        text-align: center !important;
        font-weight: 700;
        color: #365477 !important;
    }

    /* ================= DATE ================= */

    .date-box {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        color: #365477;
        font-weight: 700;
    }

    .date-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: #edf4ff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    /* ================= TIME ================= */

    .time-box {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f3f6fa;
        color: #53657e;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ================= TEXT ================= */

    .activity-text {
        min-width: 180px;
        max-width: 300px;
        color: #405875;
    }

    .result-text {
        min-width: 160px;
        max-width: 260px;
        color: #53657e;
    }

    .problem-text {
        min-width: 150px;
        max-width: 240px;
        color: #6d7890;
    }

    /* ================= ATTACHMENT ================= */

    .attachment-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 7px;
        background: #edf4ff;
        color: #1769d3;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .attachment-link:hover {
        background: #dceaff;
        color: #1258b3;
    }

    .no-attachment {
        color: #a0aabb;
        font-size: 12px;
    }

    /* ================= EMPTY ================= */

    .empty {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 45px;
        margin-bottom: 12px;
    }

    .empty h3 {
        margin: 0 0 6px;
        color: #53657e;
        font-size: 17px;
    }

    .empty p {
        margin: 0;
        color: #8b98aa;
        font-size: 13px;
    }

    /* ================= PAGINATION ================= */

    .pagination-wrapper {
        padding: 20px 22px;
        border-top: 1px solid #edf1f6;
    }

    /* ================= RESPONSIVE ================= */

    @media (max-width: 800px) {

        .log-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }

        .btn {
            flex: 1;
        }

        .card-top {
            padding: 17px;
        }
    }

    @media (max-width: 600px) {

        .header-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }

        .log-header-title h2 {
            font-size: 21px;
        }
    }
</style>

<div class="log-page">

```
{{-- ================= HEADER ================= --}}

<div class="log-header">

    <div class="log-header-title">

        <h2>
            📖 Log Harian
        </h2>

        <p>
            Catat dan lihat aktivitas harian selama melaksanakan magang.
        </p>

    </div>


    <div class="header-actions">

        <a
            href="{{ route('peserta.log.create') }}"
            class="btn btn-primary"
        >
            ＋ Tambah Log
        </a>


        <a
            href="{{ route('peserta.log.excel') }}"
            class="btn btn-excel"
        >
            📥 Unduh Excel
        </a>

    </div>

</div>


{{-- ================= SUCCESS ================= --}}

@if(session('success'))

    <div class="success-alert">
        ✅ {{ session('success') }}
    </div>

@endif


{{-- ================= CARD ================= --}}

<div class="log-card">

    <div class="card-top">

        <div>

            <div class="card-title">
                Riwayat Log Harian
            </div>

            <div class="card-subtitle">
                Daftar kegiatan yang telah dicatat.
            </div>

        </div>

    </div>


    {{-- ================= TABLE ================= --}}

    @if($logs->count() > 0)

        <div class="table-wrapper">

            <table class="log-table">

                <thead>

                    <tr>

                        <th class="number">
                            No
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Jam Mulai
                        </th>

                        <th>
                            Jam Selesai
                        </th>

                        <th>
                            Kegiatan
                        </th>

                        <th>
                            Hasil Pekerjaan
                        </th>

                        <th>
                            Kendala
                        </th>

                        <th>
                            Lampiran
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($logs as $log)

                        <tr>

                            {{-- NOMOR --}}

                            <td class="number">

                                {{
                                    $loop->iteration
                                    +
                                    (
                                        ($logs->currentPage() - 1)
                                        *
                                        $logs->perPage()
                                    )
                                }}

                            </td>


                            {{-- TANGGAL --}}

                            <td>

                                @if($log->tanggal)

                                    <div class="date-box">

                                        <span class="date-icon">
                                            📅
                                        </span>

                                        <span>
                                            {{
                                                \Carbon\Carbon::parse(
                                                    $log->tanggal
                                                )->locale('id')->translatedFormat('d F Y')
                                            }}
                                        </span>

                                    </div>

                                @else

                                    -

                                @endif

                            </td>


                            {{-- JAM MULAI --}}

                            <td>

                                @if($log->jam_mulai)

                                    <span class="time-box">
                                        🕐 {{ $log->jam_mulai }}
                                    </span>

                                @else

                                    -

                                @endif

                            </td>


                            {{-- JAM SELESAI --}}

                            <td>

                                @if($log->jam_selesai)

                                    <span class="time-box">
                                        🕐 {{ $log->jam_selesai }}
                                    </span>

                                @else

                                    -

                                @endif

                            </td>


                            {{-- KEGIATAN --}}

                            <td>

                                <div class="activity-text">
                                    {{ $log->kegiatan ?? '-' }}
                                </div>

                            </td>


                            {{-- HASIL PEKERJAAN --}}

                            <td>

                                <div class="result-text">
                                    {{ $log->hasil_pekerjaan ?? '-' }}
                                </div>

                            </td>


                            {{-- KENDALA --}}

                            <td>

                                <div class="problem-text">
                                    {{ $log->kendala ?? '-' }}
                                </div>

                            </td>


                            {{-- LAMPIRAN --}}

                            <td>

                                @if($log->lampiran)

                                    <a
                                        href="{{ asset('storage/' . $log->lampiran) }}"
                                        target="_blank"
                                        class="attachment-link"
                                    >
                                        📎 Lihat
                                    </a>

                                @else

                                    <span class="no-attachment">
                                        Tidak ada
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        {{-- ================= PAGINATION ================= --}}

        @if($logs->hasPages())

            <div class="pagination-wrapper">

                {{ $logs->withQueryString()->links() }}

            </div>

        @endif


    @else

        {{-- ================= EMPTY ================= --}}

        <div class="empty">

            <div class="empty-icon">
                📭
            </div>

            <h3>
                Belum ada log harian
            </h3>

            <p>
                Kamu belum memiliki catatan kegiatan harian.
            </p>

        </div>

    @endif

</div>
```

</div>

@endsection
