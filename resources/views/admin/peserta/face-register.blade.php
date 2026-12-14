@extends('layouts.dashboard')

@section('title', 'Daftar Wajah Peserta')

@section('page-title', 'Daftar Wajah Peserta')

@section('page-description', 'Pendaftaran identitas wajah peserta untuk absensi')

@section('content')

<style>

    .face-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .face-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(30, 72, 135, 0.08);
        border: 1px solid #e7edf5;
    }

    .participant-info {
        background: #f1f6fd;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 25px;
    }

    .participant-info h3 {
        margin: 0 0 8px;
        color: #17386b;
    }

    .participant-info p {
        margin: 4px 0;
        color: #687991;
        font-size: 13px;
    }

    .camera-area {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        background: #101820;
        border-radius: 15px;
        overflow: hidden;
        aspect-ratio: 4 / 3;
    }

    #video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleX(-1);
    }

    #overlay {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .camera-status {
        margin-top: 18px;
        padding: 14px;
        border-radius: 10px;
        background: #f1f6fd;
        color: #365477;
        text-align: center;
        font-size: 14px;
        font-weight: 600;
    }

    .camera-status.success {
        background: #e6f7ed;
        color: #16834a;
    }

    .camera-status.error {
        background: #ffe8e8;
        color: #c53030;
    }

    .camera-status.warning {
        background: #fff4df;
        color: #a86500;
    }

    .instructions {
        margin-top: 20px;
        padding: 18px;
        background: #eef6ff;
        border-radius: 10px;
        color: #365477;
        line-height: 1.7;
        font-size: 13px;
    }

    .instructions strong {
        color: #1769d3;
    }

    .button-area {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 25px;
    }

    .btn {
        border: none;
        border-radius: 8px;
        padding: 12px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-primary {
        background: #1769d3;
        color: white;
    }

    .btn-primary:hover {
        background: #1258b3;
    }

    .btn-secondary {
        background: #e9eef5;
        color: #365477;
    }

    .btn:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .loading {
        display: none;
        text-align: center;
        margin-top: 15px;
        color: #1769d3;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 700px) {

        .face-card {
            padding: 18px;
        }

        .button-area {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }

    }

</style>


<div class="face-container">

    <div class="face-card">

        {{-- INFORMASI PESERTA --}}

        <div class="participant-info">

            <h3>
                👤 {{ $peserta->name }}
            </h3>

            <p>
                <strong>Email:</strong>
                {{ $peserta->email }}
            </p>

            <p>
                <strong>NIM:</strong>
                {{ $peserta->nim ?? '-' }}
            </p>

            <p>
                <strong>Universitas:</strong>
                {{ $peserta->universitas ?? '-' }}
            </p>

            <p>
                <strong>Divisi:</strong>
                {{ $peserta->divisi ?? '-' }}
            </p>

        </div>


        {{-- KAMERA --}}

        <div class="camera-area">

            <video
                id="video"
                autoplay
                muted
                playsinline
            ></video>

            <canvas id="overlay"></canvas>

        </div>


        {{-- STATUS --}}

        <div
            id="cameraStatus"
            class="camera-status"
        >
            📷 Menyiapkan kamera...
        </div>


        {{-- INSTRUKSI --}}

        <div class="instructions">

            <strong>Petunjuk pendaftaran wajah:</strong>

            <br>

            1. Pastikan hanya <strong>1 orang</strong> berada di depan kamera.

            <br>

            2. Pastikan wajah terlihat jelas.

            <br>

            3. Lepaskan masker atau benda yang menutupi wajah.

            <br>

            4. Pastikan pencahayaan cukup.

            <br>

            5. Posisikan wajah menghadap kamera.

            <br>

            6. Jangan mendaftarkan wajah orang lain.

        </div>


        {{-- BUTTON --}}

        <div class="button-area">

            <a
                href="{{ route('admin.peserta.index') }}"
                class="btn btn-secondary"
            >
                ← Kembali
            </a>

            <button
                type="button"
                id="registerButton"
                class="btn btn-primary"
                disabled
            >
                📷 Daftarkan Wajah
            </button>

        </div>


        <div
            id="loading"
            class="loading"
        >
            ⏳ Sedang memproses data wajah...
        </div>


        {{-- FORM TERSEMBUNYI --}}

        <form
            id="faceForm"
            action="{{ route('admin.peserta.face.store', $peserta->id) }}"
            method="POST"
        >

            @csrf

            <input
                type="hidden"
                name="face_embedding"
                id="face_embedding"
            >

        </form>

    </div>

</div>


{{-- FACE API --}}

<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>


<script>

document.addEventListener('DOMContentLoaded', async function () {

    const video = document.getElementById('video');
    const canvas = document.getElementById('overlay');
    const status = document.getElementById('cameraStatus');
    const registerButton = document.getElementById('registerButton');
    const loading = document.getElementById('loading');
    const form = document.getElementById('faceForm');
    const embeddingInput = document.getElementById('face_embedding');


    /*
    |--------------------------------------------------------------------------
    | URL MODEL
    |--------------------------------------------------------------------------
    */

    const MODEL_URL =
        'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    function setStatus(message, type = '') {

        status.textContent = message;

        status.className = 'camera-status';

        if (type) {
            status.classList.add(type);
        }

    }


    /*
    |--------------------------------------------------------------------------
    | LOAD MODEL
    |--------------------------------------------------------------------------
    */

    try {

        setStatus('⏳ Memuat sistem pengenalan wajah...');

        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);

        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);

        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);


        setStatus(
            '📷 Sistem siap. Mengaktifkan kamera...'
        );


    } catch (error) {

        console.error(error);

        setStatus(
            '❌ Model pengenalan wajah gagal dimuat.',
            'error'
        );

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN KAMERA
    |--------------------------------------------------------------------------
    */

    try {

        const stream =
            await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: {
                        ideal: 640
                    },
                    height: {
                        ideal: 480
                    }
                },
                audio: false
            });

        video.srcObject = stream;

    } catch (error) {

        console.error(error);

        setStatus(
            '❌ Kamera tidak dapat diakses. Pastikan izin kamera diberikan.',
            'error'
        );

        return;

    }


    /*
    |--------------------------------------------------------------------------
    | SETUP CANVAS
    |--------------------------------------------------------------------------
    */

    video.addEventListener('play', () => {

        const displaySize = {
            width: video.clientWidth,
            height: video.clientHeight
        };

        faceapi.matchDimensions(
            canvas,
            displaySize
        );


        /*
        |--------------------------------------------------------------------------
        | DETEKSI WAJAH
        |--------------------------------------------------------------------------
        */

        setInterval(async () => {

            if (video.paused || video.ended) {
                return;
            }


            const detections =
                await faceapi
                    .detectAllFaces(
                        video,
                        new faceapi.TinyFaceDetectorOptions({
                            inputSize: 320,
                            scoreThreshold: 0.5
                        })
                    )
                    .withFaceLandmarks()
                    .withFaceDescriptors();


            const resized =
                faceapi.resizeResults(
                    detections,
                    displaySize
                );


            canvas
                .getContext('2d')
                .clearRect(
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );


            /*
            |--------------------------------------------------------------------------
            | JUMLAH WAJAH
            |--------------------------------------------------------------------------
            */

            if (resized.length === 0) {

                setStatus(
                    '❌ Tidak ada wajah terdeteksi.',
                    'error'
                );

                registerButton.disabled = true;

                return;

            }


            if (resized.length > 1) {

                setStatus(
                    '⚠️ Terdeteksi lebih dari 1 wajah. Hanya 1 orang yang boleh berada di kamera.',
                    'warning'
                );

                registerButton.disabled = true;

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | SATU WAJAH
            |--------------------------------------------------------------------------
            */

            const box =
                resized[0].detection.box;


            const drawBox =
                new faceapi.draw.DrawBox(box, {
                    label: 'Wajah terdeteksi'
                });


            drawBox.draw(canvas);


            setStatus(
                '🟢 1 wajah terdeteksi. Wajah siap didaftarkan.',
                'success'
            );


            registerButton.disabled = false;


        }, 500);

    });


    /*
    |--------------------------------------------------------------------------
    | DAFTARKAN WAJAH
    |--------------------------------------------------------------------------
    */

    registerButton.addEventListener(
        'click',
        async function () {

            registerButton.disabled = true;

            loading.style.display = 'block';

            setStatus(
                '⏳ Mengambil data wajah...'
            );


            try {

                const detection =
                    await faceapi
                        .detectSingleFace(
                            video,
                            new faceapi.TinyFaceDetectorOptions({
                                inputSize: 320,
                                scoreThreshold: 0.5
                            })
                        )
                        .withFaceLandmarks()
                        .withFaceDescriptor();


                if (!detection) {

                    throw new Error(
                        'Wajah tidak terdeteksi.'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | SIMPAN EMBEDDING
                |--------------------------------------------------------------------------
                */

                const descriptor =
                    Array.from(
                        detection.descriptor
                    );


                embeddingInput.value =
                    JSON.stringify(descriptor);


                /*
                |--------------------------------------------------------------------------
                | KIRIM FORM
                |--------------------------------------------------------------------------
                */

                setStatus(
                    '⏳ Menyimpan data wajah...'
                );

                form.submit();


            } catch (error) {

                console.error(error);

                setStatus(
                    '❌ Wajah gagal diproses. Silakan coba lagi.',
                    'error'
                );

                registerButton.disabled = false;

                loading.style.display = 'none';

            }

        }
    );

});

</script>

@endsection