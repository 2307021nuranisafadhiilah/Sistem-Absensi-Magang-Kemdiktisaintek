@extends('layouts.dashboard')

@section('title', 'Data Absensi Peserta')

@section('page-title', 'Data Absensi Peserta')

@section('page-description', 'Kelola dan pantau kehadiran peserta magang')

@section('content')

<style>

    /* =========================================
       HEADER
    ========================================= */

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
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


    /* =========================================
       CARD
    ========================================= */

    .card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(30, 72, 135, 0.08);
        border: 1px solid #e7edf5;
    }


    /* =========================================
       FILTER
    ========================================= */

    .filter-title {
        margin: 0 0 18px;
        color: #203b64;
        font-size: 17px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 15px;
        align-items: end;
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 700;
        color: #425574;
    }

    .form-control {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        border: 1px solid #d7e1ee;
        border-radius: 8px;
        background: white;
        color: #334765;
        outline: none;
        font-family: inherit;
    }

    .form-control:focus {
        border-color: #3981eb;
        box-shadow: 0 0 0 3px rgba(57, 129, 235, 0.1);
    }

    .filter-button {
        height: 43px;
        border: none;
        padding: 0 20px;
        border-radius: 8px;
        background: #1769d3;
        color: white;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
    }

    .filter-button:hover {
        background: #1258b3;
    }

    .reset-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 43px;
        padding: 0 18px;
        margin-left: 6px;
        border-radius: 8px;
        border: 1px solid #d7e1ee;
        color: #52627a;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        background: white;
    }

    .reset-button:hover {
        background: #f4f7fb;
    }


    /* =========================================
       TABLE
    ========================================= */

    .table-wrapper {
        overflow-x: auto;
        border: 1px solid #e5ebf3;
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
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
        width: 50px;
        text-align: center;
    }

    .participant-name {
        color: #1e3f70;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .participant-email {
        color: #8a98ab;
        font-size: 12px;
    }

    .time {
        font-weight: 600;
        color: #405b7d;
        white-space: nowrap;
    }

    .empty-time {
        color: #aab4c2;
    }


    /* =========================================
       STATUS
    ========================================= */

    .status {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    /* HADIR = HIJAU */

    .status-hadir {
        background: #e6f7ed;
        color: #16834a;
    }

    /* TERLAMBAT = MERAH */

    .status-terlambat {
        background: #ffe8e8;
        color: #c53030;
    }

    /* IZIN = ORANYE */

    .status-izin {
        background: #fff4dc;
        color: #b36a00;
    }

    /* SAKIT = MERAH */

    .status-sakit {
        background: #ffe8e8;
        color: #c53030;
    }

    /* ALPHA = MERAH */

    .status-alpha {
        background: #ffe8e8;
        color: #c53030;
    }

    /* TIDAK HADIR = MERAH */

    .status-tidak-hadir {
        background: #ffe8e8;
        color: #c53030;
    }

    /* DEFAULT */

    .status-default {
        background: #eef1f5;
        color: #657386;
    }


    /* =========================================
       DETAIL
    ========================================= */

    .detail-button {
        display: inline-block;
        text-decoration: none;
        background: #edf4ff;
        color: #1769d3;
        padding: 8px 13px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: 0.2s;
    }

    .detail-button:hover {
        background: #dceaff;
    }


    /* =========================================
       EMPTY
    ========================================= */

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


    /* =========================================
       PAGINATION
    ========================================= */

    .pagination-wrapper {
        margin-top: 22px;
        display: flex;
        justify-content: center;
    }


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 800px) {

        .filter-form {
            grid-template-columns: 1fr;
        }

        .reset-button {
            margin-left: 5px;
        }

    }

</style>


<!-- =========================================
     HEADER
========================================= -->

<div class="page-header">

    <div>

        <h2>
            📋 Data Absensi Peserta
        </h2>

        <p>
            Kelola dan pantau kehadiran peserta magang.
        </p>

    </div>

</div>


<!-- =========================================
     CARD
========================================= -->

<div class="card">

    <!-- FILTER -->

    <h3 class="filter-title">
        🔎 Filter Absensi
    </h3>


    <form
        method="GET"
        action="{{ route('admin.absensi.index') }}"
        class="filter-form"
    >

        <!-- TANGGAL -->

        <div class="form-group">

            <label for="tanggal">
                Tanggal
            </label>

            <input
                type="date"
                id="tanggal"
                name="tanggal"
                class="form-control"
                value="{{ request('tanggal') }}"
            >

        </div>


        <!-- STATUS -->

        <div class="form-group">

            <label for="status">
                Status
            </label>

            <select
                id="status"
                name="status"
                class="form-control"
            >

                <option value="">
                    Semua Status
                </option>

                <option
                    value="hadir"
                    {{ request('status') == 'hadir' ? 'selected' : '' }}
                >
                    Hadir
                </option>

                <option
                    value="terlambat"
                    {{ request('status') == 'terlambat' ? 'selected' : '' }}
                >
                    Terlambat
                </option>

                <option
                    value="izin"
                    {{ request('status') == 'izin' ? 'selected' : '' }}
                >
                    Izin
                </option>

                <option
                    value="sakit"
                    {{ request('status') == 'sakit' ? 'selected' : '' }}
                >
                    Sakit
                </option>

                <option
                    value="alpha"
                    {{ request('status') == 'alpha' ? 'selected' : '' }}
                >
                    Alpha
                </option>

            </select>

        </div>


        <!-- BUTTON -->

        <div>

            <button
                type="submit"
                class="filter-button"
            >
                🔎 Filter
            </button>

            <a
                href="{{ route('admin.absensi.index') }}"
                class="reset-button"
            >
                Reset
            </a>

        </div>

    </form>


    <!-- =========================================
         TABLE
    ========================================== -->

    <div class="table-wrapper">

        @if($absensi->count())

            <table>

                <thead>

                    <tr>

                        <th class="number">
                            No
                        </th>

                        <th>
                            Peserta
                        </th>

                        <th>
                            NIM
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Jam Masuk
                        </th>

                        <th>
                            Jam Pulang
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Keterangan
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($absensi as $item)

                        @php

                            $status = strtolower(
                                trim($item->status ?? '')
                            );

                            $statusClass = match($status) {

                                'hadir' => 'status-hadir',

                                'terlambat' => 'status-terlambat',

                                'izin' => 'status-izin',

                                'sakit' => 'status-sakit',

                                'alpha' => 'status-alpha',

                                'tidak hadir' => 'status-tidak-hadir',

                                default => 'status-default',

                            };

                        @endphp


                        <tr>

                            <!-- NOMOR -->

                            <td class="number">

                                {{ $absensi->firstItem() + $loop->index }}

                            </td>


                            <!-- PESERTA -->

                            <td>

                                <div class="participant-name">

                                    {{ $item->name }}

                                </div>

                                <div class="participant-email">

                                    {{ $item->email }}

                                </div>

                            </td>


                            <!-- NIM -->

                            <td>

                                {{ $item->nim ?? '-' }}

                            </td>


                            <!-- TANGGAL -->

                            <td>

                                @if(!empty($item->tanggal))

                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}

                                @else

                                    <span class="empty-time">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- JAM MASUK -->

                            <td class="time">

                                @if(!empty($item->check_in))

                                    {{ \Carbon\Carbon::parse($item->check_in)->format('H:i') }}

                                @else

                                    <span class="empty-time">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- JAM PULANG -->

                            <td class="time">

                                @if(!empty($item->check_out))

                                    {{ \Carbon\Carbon::parse($item->check_out)->format('H:i') }}

                                @else

                                    <span class="empty-time">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span class="status {{ $statusClass }}">

                                    {{ $item->status ?? '-' }}

                                </span>

                            </td>


                            <!-- KETERANGAN -->

                            <td>

                                {{ $item->keterangan ?? '-' }}

                            </td>


                            <!-- AKSI -->

                            <td>

                                <a
                                    href="{{ route('admin.absensi.show', $item->id) }}"
                                    class="detail-button"
                                >
                                    Lihat Detail
                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty">

                <div class="empty-icon">
                    📭
                </div>

                <div class="empty-title">
                    Belum ada data absensi
                </div>

                <div>
                    Data absensi peserta akan muncul di sini
                    setelah peserta melakukan absensi.
                </div>

            </div>

        @endif

    </div>


    <!-- PAGINATION -->

    @if($absensi->hasPages())

        <div class="pagination-wrapper">

            {{ $absensi->links() }}

        </div>

    @endif

</div>

@endsection
