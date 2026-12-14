<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil - Absensi Magang</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            color: #16365c;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .header {
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .header p {
            color: #8495a8;
            font-size: 13px;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #e7f1ff;
            color: #075eb1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce4ed;
            border-radius: 9px;
            outline: none;
        }

        input:focus {
            border-color: #075eb1;
        }

        .role {
            background: #edf5ff;
            padding: 12px;
            border-radius: 9px;
            color: #075eb1;
            font-size: 13px;
        }

        .success {
            background: #e6f8ef;
            color: #159447;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error {
            color: #d33;
            font-size: 12px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-primary {
            background: #075eb1;
            color: white;
        }

        .btn-secondary {
            background: #edf1f5;
            color: #16365c;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">
            <h2>Profil Saya</h2>
            <p>Kelola informasi akun Anda</p>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <form action="{{ route('profile.update') }}" method="POST">

            @csrf
            @method('PUT')

            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror


            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror


            <label>Role</label>

            <div class="role">
                @if($user->role === 'admin')
                    Administrator
                @else
                    Peserta Magang
                @endif
            </div>


            <label>Password Baru</label>

            <input
                type="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengubah password"
            >

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror


            <label>Konfirmasi Password Baru</label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
            >


            <div class="actions">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('dashboard') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>