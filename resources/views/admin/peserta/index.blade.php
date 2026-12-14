@extends('layouts.dashboard')

@section('title', 'Data Peserta')

@section('page-title', 'Data Peserta')

@section('page-description', 'Kelola data peserta magang')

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


/* =========================================
   BUTTON
========================================= */

.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 17px;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    background: #1769d3;
    color: white;
    transition: .2s;
    white-space: nowrap;
}

.btn-primary:hover {
    background: #1258b3;
}


/* =========================================
   BUTTON EDIT
========================================= */

.btn-edit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 13px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    background: #edf4ff;
    color: #1769d3;
    transition: .2s;
}

.btn-edit:hover {
    background: #dceaff;
}


/* =========================================
   BUTTON DELETE
========================================= */

.btn-delete {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 13px;
    border-radius: 7px;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    background: #ffe8e8;
    color: #c53030;
    transition: .2s;
}

.btn-delete:hover {
    background: #ffdada;
}


/* =========================================
   BUTTON FACE ID
========================================= */

.btn-face {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    background: #e8f1ff;
    color: #1769d3;
    transition: .2s;
    white-space: nowrap;
}

.btn-face:hover {
    background: #d7e7ff;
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
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
}

.alert-success {
    background: #e6f7ed;
    color: #16834a;
    border: 1px solid #cceedd;
}

.alert-error {
    background: #ffe8e8;
    color: #c53030;
    border: 1px solid #ffd2d2;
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

    /* 9 kolom termasuk Face ID */
    min-width: 1200px;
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
   PARTICIPANT
========================================= */

.participant-name {
    color: #1e3f70;
    font-weight: 700;
}

.participant-email {
    display: block;
    margin-top: 4px;
    color: #8a98ab;
    font-size: 12px;
}


/* =========================================
   PERIODE
========================================= */

.periode {
    line-height: 1.6;
    white-space: nowrap;
    color: #53657e;
}

.periode-separator {
    color: #9aa7b8;
    font-size: 12px;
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

.badge-active {
    background: #e6f7ed;
    color: #16834a;
}

.badge-inactive {
    background: #ffe8e8;
    color: #c53030;
}


/* =========================================
   FACE ID STATUS
========================================= */

.face-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    margin-bottom: 8px;
}

.face-registered {
    background: #e6f7ed;
    color: #16834a;
}

.face-not-registered {
    background: #fff4df;
    color: #b56a00;
}


/* =========================================
   ACTION
========================================= */

.actions {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.actions form {
    margin: 0;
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

    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .btn-primary {
        width: 100%;
    }

    .card {
        padding: 18px;
    }

}

</style>


<!-- =========================================
     HEADER
========================================= -->

<div class="page-header">

    <div>

        <h2>
            👥 Data Peserta
        </h2>

        <p>
            Kelola data peserta magang.
        </p>

    </div>


    <!-- TAMBAH PESERTA -->

    <a
        href="{{ route('admin.peserta.create') }}"
        class="btn-primary"
    >
        + Tambah Peserta
    </a>

</div>


<!-- =========================================
     ALERT SUCCESS
========================================= -->

@if(session('success'))

    <div class="alert alert-success">

        ✓ {{ session('success') }}

    </div>

@endif


<!-- =========================================
     ALERT ERROR
========================================= -->

@if(session('error'))

    <div class="alert alert-error">

        {{ session('error') }}

    </div>

@endif


<!-- =========================================
     CARD
========================================= -->

<div class="card">

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>
                        No
                    </th>

                    <th>
                        Peserta
                    </th>

                    <th>
                        NIM
                    </th>

                    <th>
                        Universitas
                    </th>

                    <th>
                        Divisi
                    </th>

                    <th>
                        Periode
                    </th>

                    <th>
                        Status
                    </th>

                    <!-- FACE ID -->

                    <th>
                        Face ID
                    </th>

                    <th>
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($peserta as $item)

                    <tr>

                        <!-- =====================================
                             NOMOR
                        ====================================== -->

                        <td>

                            {{
                                $loop->iteration
                                + (
                                    ($peserta->currentPage() - 1)
                                    * $peserta->perPage()
                                )
                            }}

                        </td>


                        <!-- =====================================
                             PESERTA
                        ====================================== -->

                        <td>

                            <div class="participant-name">

                                {{ $item->name }}

                            </div>

                            <span class="participant-email">

                                {{ $item->email }}

                            </span>

                        </td>


                        <!-- =====================================
                             NIM
                        ====================================== -->

                        <td>

                            {{ $item->nim ?? '-' }}

                        </td>


                        <!-- =====================================
                             UNIVERSITAS
                        ====================================== -->

                        <td>

                            {{ $item->universitas ?? '-' }}

                        </td>


                        <!-- =====================================
                             DIVISI
                        ====================================== -->

                        <td>

                            {{ $item->divisi ?? '-' }}

                        </td>


                        <!-- =====================================
                             PERIODE
                        ====================================== -->

                        <td class="periode">

                            @if(
                                $item->periode_mulai ||
                                $item->periode_selesai
                            )

                                @if($item->periode_mulai)

                                    {{
                                        \Carbon\Carbon::parse(
                                            $item->periode_mulai
                                        )->format('d-m-Y')
                                    }}

                                @else

                                    -

                                @endif


                                <div class="periode-separator">
                                    s/d
                                </div>


                                @if($item->periode_selesai)

                                    {{
                                        \Carbon\Carbon::parse(
                                            $item->periode_selesai
                                        )->format('d-m-Y')
                                    }}

                                @else

                                    -

                                @endif

                            @else

                                -

                            @endif

                        </td>


                        <!-- =====================================
                             STATUS PESERTA
                        ====================================== -->

                        <td>

                            @if($item->status_active)

                                <span class="badge badge-active">
                                    ● Aktif
                                </span>

                            @else

                                <span class="badge badge-inactive">
                                    ● Tidak Aktif
                                </span>

                            @endif

                        </td>


                        <!-- =====================================
                             FACE ID
                        ====================================== -->

                        <td>

                            @if(
                                $item->face_registered &&
                                $item->face_registration_id
                            )

                                <span class="face-status face-registered">
                                    ● Terdaftar
                                </span>

                                <br>

                                <a
                                    href="{{ route(
                                        'admin.peserta.face.create',
                                        $item->id
                                    ) }}"
                                    class="btn-face"
                                >
                                    📷 Daftar Ulang
                                </a>

                            @else

                                <span class="face-status face-not-registered">
                                    ● Belum Terdaftar
                                </span>

                                <br>

                                <a
                                    href="{{ route(
                                        'admin.peserta.face.create',
                                        $item->id
                                    ) }}"
                                    class="btn-face"
                                >
                                    📷 Daftar Wajah
                                </a>

                            @endif

                        </td>


                        <!-- =====================================
                             AKSI
                        ====================================== -->

                        <td>

                            <div class="actions">

                                <!-- EDIT -->

                                <a
                                    href="{{ route(
                                        'admin.peserta.edit',
                                        $item->id
                                    ) }}"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>


                                <!-- HAPUS -->

                                <form
                                    action="{{ route(
                                        'admin.peserta.destroy',
                                        $item->id
                                    ) }}"
                                    method="POST"
                                    onsubmit="return confirm(
                                        'Yakin ingin menghapus peserta ini?'
                                    )"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="9"
                            class="empty"
                        >

                            <div class="empty-icon">
                                👥
                            </div>

                            <div class="empty-title">
                                Belum ada data peserta
                            </div>

                            <div>
                                Data peserta magang akan muncul di sini.
                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- =========================================
         PAGINATION
    ========================================== -->

    @if($peserta->hasPages())

        <div class="pagination-wrapper">

            {{ $peserta->links() }}

        </div>

    @endif

</div>

@endsection