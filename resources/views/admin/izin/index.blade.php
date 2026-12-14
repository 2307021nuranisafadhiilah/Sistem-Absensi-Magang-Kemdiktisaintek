@extends('layouts.dashboard')

@section('title', 'Pengajuan Izin')

@section('page-title', 'Pengajuan Izin')

@section('page-description', 'Kelola pengajuan izin peserta magang')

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
       ALERT
    ========================================= */

    .alert {
        padding: 14px 17px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .alert-success {
        background: #e6f7ed;
        color: #16834a;
        border-color: #ccefdc;
    }

    .alert-error {
        background: #ffe8e8;
        color: #c53030;
        border-color: #ffd0d0;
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
        min-width: 1150px;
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
        margin-bottom: 3px;
    }

    .participant-nim {
        color: #8a98ab;
        font-size: 12px;
    }


    /* =========================================
       JENIS IZIN
    ========================================= */

    .izin-type {
        font-weight: 600;
        color: #405b7d;
        white-space: nowrap;
    }


    /* =========================================
       PERIODE
    ========================================= */

    .period {
        color: #53657e;
        line-height: 1.6;
        white-space: nowrap;
    }

    .period-label {
        color: #8a98ab;
        font-size: 11px;
    }


    /* =========================================
       ALASAN
    ========================================= */

    .reason {
        max-width: 260px;
        line-height: 1.5;
        color: #53657e;
    }


    /* =========================================
       STATUS
    ========================================= */

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-diajukan {
        background: #fff4dc;
        color: #b36a00;
    }

    .badge-disetujui {
        background: #e6f7ed;
        color: #16834a;
    }

    .badge-ditolak {
        background: #ffe8e8;
        color: #c53030;
    }


    /* =========================================
       ACTION
    ========================================= */

    .actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .actions form {
        margin: 0;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 12px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-approve {
        background: #e6f7ed;
        color: #16834a;
    }

    .btn-approve:hover {
        background: #d3f2e2;
    }

    .btn-reject {
        background: #ffe8e8;
        color: #c53030;
    }

    .btn-reject:hover {
        background: #ffdcdc;
    }

    .processed {
        color: #8a98ab;
        font-size: 12px;
        font-weight: 600;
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

        .card {
            padding: 18px;
        }

    }

</style>

<!-- =========================================
     HEADER
========================================= -->

<div class="page-header">

```
<div>

    <h2>
        📝 Pengajuan Izin
    </h2>

    <p>
        Kelola dan proses pengajuan izin peserta magang.
    </p>

</div>
```

</div>

<!-- =========================================
     ALERT SUCCESS
========================================= -->

@if(session('success'))

```
<div class="alert alert-success">

    ✓ {{ session('success') }}

</div>
```

@endif

<!-- =========================================
     ALERT ERROR
========================================= -->

@if(session('error'))

```
<div class="alert alert-error">

    ⚠ {{ session('error') }}

</div>
```

@endif

<!-- =========================================
     CARD
========================================= -->

<div class="card">

```
<div class="table-wrapper">

    @if($izin->count())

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
                        Jenis Izin
                    </th>

                    <th>
                        Periode
                    </th>

                    <th>
                        Alasan
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                @foreach($izin as $item)

                    <tr>

                        <!-- NOMOR -->

                        <td class="number">

                            {{
                                $loop->iteration
                                + (
                                    ($izin->currentPage() - 1)
                                    * $izin->perPage()
                                )
                            }}

                        </td>


                        <!-- PESERTA -->

                        <td>

                            <div class="participant-name">

                                {{ $item->name }}

                            </div>

                            <div class="participant-nim">

                                NIM:
                                {{ $item->nim ?? '-' }}

                            </div>

                        </td>


                        <!-- JENIS IZIN -->

                        <td>

                            <div class="izin-type">

                                {{ $item->jenis_izin }}

                            </div>

                        </td>


                        <!-- PERIODE -->

                        <td>

                            <div class="period">

                                <span class="period-label">
                                    Mulai
                                </span>

                                <br>

                                {{
                                    \Carbon\Carbon::parse(
                                        $item->tanggal_mulai
                                    )->format('d-m-Y')
                                }}

                                <br>

                                <span class="period-label">
                                    s/d
                                </span>

                                <br>

                                <span class="period-label">
                                    Selesai
                                </span>

                                <br>

                                {{
                                    \Carbon\Carbon::parse(
                                        $item->tanggal_selesai
                                    )->format('d-m-Y')
                                }}

                            </div>

                        </td>


                        <!-- ALASAN -->

                        <td>

                            <div class="reason">

                                {{ $item->alasan }}

                            </div>

                        </td>


                        <!-- STATUS -->

                        <td>

                            @if($item->status === 'Diajukan')

                                <span class="badge badge-diajukan">
                                    Diajukan
                                </span>

                            @elseif($item->status === 'Disetujui')

                                <span class="badge badge-disetujui">
                                    Disetujui
                                </span>

                            @elseif($item->status === 'Ditolak')

                                <span class="badge badge-ditolak">
                                    Ditolak
                                </span>

                            @else

                                <span class="badge">
                                    {{ $item->status ?? '-' }}
                                </span>

                            @endif

                        </td>


                        <!-- AKSI -->

                        <td>

                            @if($item->status === 'Diajukan')

                                <div class="actions">


                                    <!-- SETUJUI -->

                                    <form
                                        action="{{ route('admin.izin.update', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menyetujui pengajuan izin ini?')"
                                    >

                                        @csrf

                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Disetujui"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-approve"
                                        >
                                            ✓ Setujui
                                        </button>

                                    </form>


                                    <!-- TOLAK -->

                                    <form
                                        action="{{ route('admin.izin.update', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menolak pengajuan izin ini?')"
                                    >

                                        @csrf

                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="Ditolak"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-reject"
                                        >
                                            ✕ Tolak
                                        </button>

                                    </form>

                                </div>

                            @else

                                <span class="processed">
                                    ✓ Sudah diproses
                                </span>

                            @endif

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
                Belum ada pengajuan izin
            </div>

            <div>
                Pengajuan izin peserta akan muncul di sini.
            </div>

        </div>

    @endif

</div>


<!-- =========================================
     PAGINATION
========================================== -->

@if($izin->hasPages())

    <div class="pagination-wrapper">

        {{ $izin->links() }}

    </div>

@endif
```

</div>

@endsection
