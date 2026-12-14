
@extends('layouts.dashboard')

@section('title', 'Log Harian Peserta')

@section('page-title', 'Log Harian Peserta')

@section('page-description', 'Kelola dan periksa aktivitas harian peserta magang')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 20px;
    }

    .page-header h2 {
        margin: 0 0 6px;
        color: #17386b;
        font-size: 26px;
    }

    .page-header p {
        margin: 0;
        color: #71809a;
        font-size: 14px;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-export {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 17px;
        background: #16834a;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-export:hover {
        background: #126d3d;
        color: white;
        transform: translateY(-1px);
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(30, 72, 135, 0.08);
        border: 1px solid #e7edf5;
    }

    .filter-title {
        margin: 0 0 17px;
        color: #203b64;
        font-size: 17px;
        font-weight: 700;
    }

    /* FILTER FORM */
    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr auto;
        gap: 13px;
        align-items: end;
        margin-bottom: 25px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .filter-group label {
        margin-bottom: 7px;
        color: #365477;
        font-size: 12px;
        font-weight: 700;
    }

    .form-control {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #d9e2ee;
        border-radius: 8px;
        background: white;
        color: #465a75;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #1769d3;
        box-shadow: 0 0 0 3px rgba(23, 105, 211, 0.08);
    }

    select.form-control {
        cursor: pointer;
    }

    /* KALENDER TANGGAL */
    input[type="date"].form-control {
        cursor: pointer;
        color: #465a75;
        font-family: inherit;
        padding: 0 12px;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: .8;
        width: 17px;
        height: 17px;
    }

    input[type="date"].form-control:focus {
        border-color: #1769d3;
        box-shadow: 0 0 0 3px rgba(23, 105, 211, 0.08);
    }

    /* TOMBOL FILTER */
    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-filter {
        height: 40px;
        padding: 0 17px;
        border: none;
        border-radius: 8px;
        background: #1769d3;
        color: white;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-filter:hover {
        background: #1258b3;
        transform: translateY(-1px);
    }

    .btn-reset {
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border-radius: 8px;
        background: #eef1f5;
        color: #53657e;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-reset:hover {
        background: #e1e6ed;
        color: #365477;
    }

    /* TABEL */
    .table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5ebf3;
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    thead {
        background: #f1f6fd;
    }

    th {
        padding: 14px 13px;
        text-align: left;
        font-size: 13px;
        color: #365477;
        border-bottom: 1px solid #dfe7f1;
        white-space: nowrap;
    }

    td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf1f6;
        font-size: 13px;
        color: #4c5d75;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #f9fbfe;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .number {
        width: 55px;
        text-align: center;
    }

    .participant {
        color: #1e3f70;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .email {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #8a98ab;
        font-weight: normal;
    }

    .date {
        white-space: nowrap;
        color: #53657e;
        font-weight: 600;
    }

    .activity {
        max-width: 400px;
        line-height: 1.5;
        color: #53657e;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        background: #edf4ff;
        color: #1769d3;
        text-decoration: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #dceaff;
        color: #1769d3;
    }

    /* DATA KOSONG */
    .empty {
        text-align: center;
        padding: 50px 20px;
        color: #8997aa;
    }

    .empty-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    .empty-title {
        color: #53657e;
        font-weight: 700;
        margin-bottom: 5px;
    }

    /* PAGINATION */
    .pagination-wrapper {
        margin-top: 22px;
        display: flex;
        justify-content: center;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .filter-group:first-child {
            grid-column: 1 / -1;
        }

        .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 800px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }

        .btn-export {
            width: 100%;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .filter-group:first-child {
            grid-column: auto;
        }

        .filter-actions {
            grid-column: auto;
            width: 100%;
        }

        .btn-filter,
        .btn-reset {
            flex: 1;
        }

        .card {
            padding: 18px;
        }
    }
</style>

{{-- HEADER HALAMAN --}}
<div class="page-header">

    <div>
        <h2>📖 Log Harian Peserta</h2>
        <p>Kelola dan periksa aktivitas harian peserta magang.</p>
    </div>

    <div class="header-actions">
        <a
            href="{{ route('admin.log.export', request()->query()) }}"
            class="btn-export"
        >
            📥 Unduh Excel
        </a>
    </div>

</div>

{{-- CARD UTAMA --}}
<div class="card">

    <div class="filter-title">
        🔎 Filter Log Harian
    </div>

    {{-- FORM FILTER --}}
    <form
        action="{{ route('admin.log.index') }}"
        method="GET"
        class="filter-form"
    >

        {{-- FILTER PESERTA --}}
        <div class="filter-group">

            <label for="peserta_id">
                Nama Peserta
            </label>

            <select
                name="peserta_id"
                id="peserta_id"
                class="form-control"
            >

                <option value="">
                    Semua Peserta
                </option>

                @foreach($peserta as $p)

                    <option
                        value="{{ $p->id }}"
                        {{ (string) request('peserta_id') === (string) $p->id ? 'selected' : '' }}
                    >
                        {{ $p->name }}

                        @if(!empty($p->nim))
                            — {{ $p->nim }}
                        @endif

                    </option>

                @endforeach

            </select>

        </div>

        {{-- FILTER TANGGAL DENGAN KALENDER --}}
        <div class="filter-group">

            <label for="tanggal">
                Tanggal
            </label>

            <input
                type="date"
                name="tanggal"
                id="tanggal"
                class="form-control"
                value="{{ request('tanggal') }}"
                autocomplete="off"
            >

        </div>

        {{-- TOMBOL FILTER DAN RESET --}}
        <div class="filter-actions">

            <button
                type="submit"
                class="btn-filter"
            >
                🔎 Filter
            </button>

            <a
                href="{{ route('admin.log.index') }}"
                class="btn-reset"
            >
                ↻ Reset
            </a>

        </div>

    </form>

    {{-- TABEL LOG HARIAN --}}
    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th class="number">No</th>
                    <th>Peserta</th>
                    <th>Tanggal</th>
                    <th>Aktivitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($logs as $log)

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

                        {{-- DATA PESERTA --}}
                        <td>

                            <div class="participant">
                                {{ $log->nama_peserta }}
                            </div>

                            @if($log->email)

                                <span class="email">
                                    {{ $log->email }}
                                </span>

                            @endif

                        </td>

                        {{-- TANGGAL LOG --}}
                        <td class="date">

                            @if($log->tanggal)

                                {{
                                    \Carbon\Carbon::parse(
                                        $log->tanggal
                                    )->format('d-m-Y')
                                }}

                            @else

                                -

                            @endif

                        </td>

                        {{-- AKTIVITAS --}}
                        <td class="activity">

                            {{
                                \Illuminate\Support\Str::limit(
                                    $log->kegiatan ?? '-',
                                    80
                                )
                            }}

                        </td>

                        {{-- AKSI --}}
                        <td>

                            <a
                                href="{{ route('admin.log.show', $log->id) }}"
                                class="btn-detail"
                            >
                                Lihat Detail
                            </a>

                        </td>

                    </tr>

                @empty

                    {{-- JIKA DATA KOSONG --}}
                    <tr>

                        <td
                            colspan="5"
                            class="empty"
                        >

                            <div class="empty-icon">
                                📭
                            </div>

                            <div class="empty-title">
                                Belum ada log harian
                            </div>

                            <div>
                                Tidak ada log harian untuk filter yang dipilih.
                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    @if($logs->hasPages())

        <div class="pagination-wrapper">

            {{ $logs->withQueryString()->links() }}

        </div>

    @endif

</div>

@endsection
