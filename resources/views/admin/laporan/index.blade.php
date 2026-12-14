@extends('layouts.dashboard')

@section('title', 'Laporan Absensi')

@section('page-title', 'Laporan Absensi')

@section('page-description', 'Rekap data kehadiran peserta magang')

@section('content')

<style>

/* =========================================
   HALAMAN LAPORAN
========================================= */

.laporan-page {
    width: 100%;
}


/* =========================================
   HEADER
========================================= */

.page-header {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 20px;
}

.page-header-left {
    flex: 1;
    min-width: 0;
}

.page-header h2 {
    margin: 0 0 6px;
    color: #17386b;
    font-size: 26px;
    font-weight: 700;
}

.page-header p {
    margin: 0;
    color: #71809a;
    font-size: 14px;
}


/* =========================================
   HEADER ACTION
========================================= */

.header-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-shrink: 0;
}


/* =========================================
   BUTTON
========================================= */

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 17px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
    white-space: nowrap;
}


/* =========================================
   BUTTON EXCEL
========================================= */

.btn-excel {
    background: #16834a;
    color: white;
}

.btn-excel:hover {
    background: #126d3d;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(22, 131, 74, .20);
}


/* =========================================
   CARD
========================================= */

.card {
    width: 100%;
    background: white;
    border-radius: 16px;
    padding: 25px;
    border: 1px solid #e7edf5;
    box-shadow: 0 8px 25px rgba(30, 72, 135, .08);
}


/* =========================================
   FILTER
========================================= */

.filter-title {
    margin: 0 0 18px;
    color: #203b64;
    font-size: 17px;
    font-weight: 700;
}

.filter {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 15px;
    align-items: end;
    margin-bottom: 25px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    display: block;
    margin-bottom: 7px;
    color: #425574;
    font-size: 13px;
    font-weight: 700;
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
    font-size: 13px;
    transition: .2s;
}

.form-control:focus {
    border-color: #3981eb;
    box-shadow: 0 0 0 3px rgba(57, 129, 235, .10);
}

select.form-control {
    cursor: pointer;
}


/* =========================================
   BUTTON FILTER
========================================= */

.btn-filter {
    height: 43px;
    background: #1769d3;
    color: white;
}

.btn-filter:hover {
    background: #1258b3;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(23, 105, 211, .18);
}


/* =========================================
   TABLE WRAPPER
========================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5ebf3;
    border-radius: 12px;
}


/* =========================================
   TABLE
========================================= */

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
    color: #365477;
    font-size: 13px;
    font-weight: 700;
    border-bottom: 1px solid #dfe7f1;
    white-space: nowrap;
}

td {
    padding: 14px 13px;
    color: #4c5d75;
    font-size: 13px;
    border-bottom: 1px solid #edf1f6;
    vertical-align: middle;
}

tbody tr {
    transition: .15s;
}

tbody tr:hover {
    background: #f9fbfe;
}

tbody tr:last-child td {
    border-bottom: none;
}


/* =========================================
   NOMOR
========================================= */

.number {
    width: 55px;
    text-align: center;
}


/* =========================================
   PESERTA
========================================= */

.participant-name {
    color: #1e3f70;
    font-weight: 700;
}


/* =========================================
   TANGGAL
========================================= */

.date {
    color: #53657e;
    white-space: nowrap;
}


/* =========================================
   WAKTU
========================================= */

.time {
    color: #405b7d;
    font-weight: 600;
    white-space: nowrap;
}

.empty-time {
    color: #aab4c2;
}


/* =========================================
   STATUS UMUM
========================================= */

.status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}


/* =========================================
   HADIR = HIJAU
========================================= */

.status-hadir {
    background: #e6f7ed;
    color: #16834a;
}


/* =========================================
   TERLAMBAT = MERAH
========================================= */

.status-terlambat {
    background: #ffe8e8;
    color: #dc2626;
}


/* =========================================
   IZIN = ORANYE
========================================= */

.status-izin {
    background: #fff4dc;
    color: #b36a00;
}


/* =========================================
   SAKIT = MERAH
========================================= */

.status-sakit {
    background: #ffe8e8;
    color: #dc2626;
}


/* =========================================
   ALPHA = MERAH
========================================= */

.status-alpha {
    background: #ffe8e8;
    color: #dc2626;
}


/* =========================================
   TIDAK HADIR = MERAH
========================================= */

.status-tidak-hadir {
    background: #ffe8e8;
    color: #dc2626;
}


/* =========================================
   STATUS DEFAULT
========================================= */

.status-default {
    background: #eef1f5;
    color: #657386;
}


/* =========================================
   EMPTY DATA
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
    margin-bottom: 5px;
    color: #53657e;
    font-size: 14px;
    font-weight: 700;
}

.empty-description {
    font-size: 12px;
}


/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 900px) {

    .filter {
        grid-template-columns: 1fr;
    }

    .btn-filter {
        width: 100%;
    }

}


@media (max-width: 700px) {

    .page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }

    .header-actions {
        width: 100%;
        justify-content: stretch;
    }

    .btn-excel {
        width: 100%;
    }

    .card {
        padding: 18px;
    }

}

</style>


<div class="laporan-page">


    <!-- =========================================
         HEADER
    ========================================== -->

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                📊 Laporan Absensi
            </h2>

            <p>
                Rekap data kehadiran peserta magang.
            </p>

        </div>


        <div class="header-actions">

            <a
                href="{{ route('admin.laporan.excel', request()->query()) }}"
                class="btn btn-excel"
            >
                📊 Unduh Excel
            </a>

        </div>

    </div>


    <!-- =========================================
         CARD
    ========================================== -->

    <div class="card">


        <!-- =====================================
             FILTER
        ====================================== -->

        <h3 class="filter-title">
            🔎 Filter Laporan
        </h3>


        <form
            method="GET"
            action="{{ route('admin.laporan.index') }}"
            class="filter"
        >


            <!-- TANGGAL -->

            <div class="filter-group">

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

            <div class="filter-group">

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

                    <option
                        value="tidak_hadir"
                        {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}
                    >
                        Tidak Hadir
                    </option>

                </select>

            </div>


            <!-- BUTTON FILTER -->

            <div class="filter-group">

                <button
                    type="submit"
                    class="btn btn-filter"
                >
                    🔎 Filter
                </button>

            </div>

        </form>


        <!-- =========================================
             TABLE
        ========================================== -->

        <div class="table-wrapper">


            @if($laporan->count())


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
                                Tanggal
                            </th>

                            <th>
                                Check In
                            </th>

                            <th>
                                Check Out
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($laporan as $index => $data)

                            <tr>


                                <!-- NO -->

                                <td class="number">
                                    {{ $index + 1 }}
                                </td>


                                <!-- PESERTA -->

                                <td>

                                    <div class="participant-name">

                                        {{ $data->name ?? '-' }}

                                    </div>

                                </td>


                                <!-- TANGGAL -->

                                <td class="date">

                                    @if(!empty($data->tanggal))

                                        {{
                                            \Carbon\Carbon::parse(
                                                $data->tanggal
                                            )->format('d-m-Y')
                                        }}

                                    @else

                                        <span class="empty-time">
                                            -
                                        </span>

                                    @endif

                                </td>


                                <!-- CHECK IN -->

                                <td class="time">

                                    @if(!empty($data->check_in))

                                        {{ $data->check_in }}

                                    @else

                                        <span class="empty-time">
                                            -
                                        </span>

                                    @endif

                                </td>


                                <!-- CHECK OUT -->

                                <td class="time">

                                    @if(!empty($data->check_out))

                                        {{ $data->check_out }}

                                    @else

                                        <span class="empty-time">
                                            -
                                        </span>

                                    @endif

                                </td>


                                <!-- STATUS -->

                                <td>

                                    @php

                                        $status = strtolower(
                                            trim($data->status ?? '')
                                        );

                                    @endphp


                                    @if($status === 'hadir')

                                        <span class="status status-hadir">
                                            HADIR
                                        </span>


                                    @elseif($status === 'terlambat')

                                        <span class="status status-terlambat">
                                            TERLAMBAT
                                        </span>


                                    @elseif($status === 'izin')

                                        <span class="status status-izin">
                                            IZIN
                                        </span>


                                    @elseif($status === 'sakit')

                                        <span class="status status-sakit">
                                            SAKIT
                                        </span>


                                    @elseif($status === 'alpha')

                                        <span class="status status-alpha">
                                            ALPHA
                                        </span>


                                    @elseif($status === 'tidak_hadir')

                                        <span class="status status-tidak-hadir">
                                            TIDAK HADIR
                                        </span>


                                    @else

                                        <span class="status status-default">

                                            {{
                                                strtoupper(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $status ?: '-'
                                                    )
                                                )
                                            }}

                                        </span>

                                    @endif

                                </td>


                            </tr>

                        @endforeach


                    </tbody>

                </table>


            @else


                <!-- =====================================
                     DATA KOSONG
                ====================================== -->

                <div class="empty">

                    <div class="empty-icon">
                        📭
                    </div>

                    <div class="empty-title">
                        Belum ada data laporan
                    </div>

                    <div class="empty-description">
                        Data laporan absensi peserta magang akan muncul di sini.
                    </div>

                </div>


            @endif


        </div>


    </div>

</div>

@endsection