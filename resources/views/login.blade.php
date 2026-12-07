<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
</head>
<body class="auth-page">
    <main class="auth-layout">
        <header class="auth-brand">
            <p class="auth-brand-name">SIAKAD <span aria-hidden="true">/</span> Manajemen Informatika</p>
            <p class="auth-brand-caption">Portal layanan akademik</p>
        </header>

        <section class="auth-panel" aria-labelledby="login-title">
            <div class="auth-heading">
                <p class="auth-eyebrow">Akses pengguna</p>
                <h1 id="login-title">Masuk ke sistem</h1>
                <p class="auth-description">Gunakan email akademik dan kata sandi yang terdaftar.</p>
            </div>

            @if(session('success'))
                <div class="auth-message auth-message-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="auth-message auth-message-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <div id="faceAlert" class="auth-message auth-message-error hidden" role="alert"></div>

            <form action="/login" method="POST" autocomplete="off" class="auth-form">
                @csrf
                <div class="auth-field">
                    <label for="emailInput">Email akademik</label>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required autocomplete="off" placeholder="nama@kampus.ac.id">
                </div>

                <div class="auth-field">
                    <div class="auth-field-row">
                        <label for="loginPassword">Kata sandi</label>
                        <button type="button" class="auth-link" onclick="document.getElementById('modalLupaPassword').classList.remove('hidden')">
                            Lupa kata sandi?
                        </button>
                    </div>
                    <div class="auth-password-field">
                        <input type="password" id="loginPassword" name="password" required autocomplete="new-password" placeholder="Masukkan kata sandi">
                        <button type="button" class="auth-password-toggle" aria-label="Tampilkan atau sembunyikan kata sandi" onclick="toggleLoginPass()">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-button">Masuk</button>
            </form>

            <div class="auth-divider">atau gunakan biometrik</div>

            <button type="button" class="auth-button auth-button-secondary" onclick="openFaceLoginModal()">
                Masuk dengan pemindai wajah
            </button>
        </section>

        <footer class="auth-footer">
            Direktorat Sistem dan Teknologi Informasi · Manajemen Informatika
        </footer>
    </main>

    <div id="modalLupaPassword" class="auth-modal hidden" role="dialog" aria-modal="true" aria-labelledby="reset-title">
        <section class="auth-dialog">
            <header class="auth-dialog-header">
                <h2 id="reset-title">Permintaan reset kata sandi</h2>
                <p>Permintaan akan diteruskan kepada administrator akademik.</p>
            </header>
            <div class="auth-dialog-body">
                <form action="/forgot-password-request" method="POST">
                    @csrf
                    <div class="auth-field">
                        <label for="resetEmail">Email akademik terdaftar</label>
                        <input id="resetEmail" type="email" name="email" required placeholder="nama@kampus.ac.id">
                    </div>
                    <div class="auth-field">
                        <label for="resetNote">NIM atau keterangan tambahan (opsional)</label>
                        <input id="resetNote" type="text" name="keterangan">
                    </div>
                    <div class="auth-dialog-actions">
                        <button type="button" class="auth-button auth-button-secondary" onclick="document.getElementById('modalLupaPassword').classList.add('hidden')">Batal</button>
                        <button type="submit" class="auth-button auth-button-secondary">Kirim permintaan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="modalFaceLogin" class="auth-modal hidden" role="dialog" aria-modal="true" aria-labelledby="face-title">
        <section class="auth-dialog">
            <header class="auth-dialog-header">
                <h2 id="face-title">Verifikasi wajah</h2>
                <p id="faceStatus" aria-live="polite">Memuat model pengenalan wajah...</p>
            </header>
            <div class="auth-dialog-body">
                <div class="auth-video">
                    <video id="videoLogin" width="640" height="480" autoplay muted playsinline aria-label="Pratinjau kamera"></video>
                </div>
                <div class="auth-dialog-actions">
                    <button type="button" class="auth-button auth-button-secondary" onclick="closeFaceLoginModal()">Batal</button>
                    <button type="button" id="btnScanLogin" class="auth-button auth-button-secondary" disabled onclick="verifyFaceLogin()">Pindai dan masuk</button>
                </div>
            </div>
        </section>
    </div>

    <script>
        function toggleLoginPass() {
            const p = document.getElementById('loginPassword');
            p.type = p.type === 'password' ? 'text' : 'password';
        }

        const MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models';
        let streamLogin = null;

        async function openFaceLoginModal() {
            document.getElementById('modalFaceLogin').classList.remove('hidden');
            const statusEl = document.getElementById('faceStatus');
            const btnScan = document.getElementById('btnScanLogin');

            try {
                statusEl.innerText = 'Memuat model pengenalan wajah...';
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);

                streamLogin = await navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } });
                const video = document.getElementById('videoLogin');
                video.srcObject = streamLogin;
                await video.play();

                btnScan.disabled = false;
                statusEl.innerText = 'Kamera siap. Pilih "Pindai dan masuk" untuk melanjutkan.';
            } catch (err) {
                statusEl.innerText = 'Kamera tidak dapat diakses: ' + err.message;
            }
        }

        function closeFaceLoginModal() {
            if (streamLogin) streamLogin.getTracks().forEach(track => track.stop());
            document.getElementById('modalFaceLogin').classList.add('hidden');
        }

        async function verifyFaceLogin() {
            const statusEl = document.getElementById('faceStatus');
            const btnScan = document.getElementById('btnScanLogin');
            const video = document.getElementById('videoLogin');

            btnScan.disabled = true;
            statusEl.innerText = 'Mencocokkan wajah dengan akun...';

            try {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 480;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

                const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.45 });
                const detection = await faceapi.detectSingleFace(canvas, options).withFaceLandmarks().withFaceDescriptor();

                if (!detection) {
                    statusEl.innerText = 'Wajah tidak terdeteksi. Posisikan wajah di depan kamera.';
                    btnScan.disabled = false;
                    return;
                }

                const response = await fetch('/login/face', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ descriptor: Array.from(detection.descriptor) })
                });

                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    statusEl.innerText = 'Verifikasi berhasil. Mengalihkan ke dashboard...';
                    window.location.href = result.redirect;
                } else {
                    closeFaceLoginModal();
                    const alertBox = document.getElementById('faceAlert');
                    alertBox.innerText = result.message || 'Verifikasi tidak berhasil.';
                    alertBox.classList.remove('hidden');
                    btnScan.disabled = false;
                }
            } catch (error) {
                statusEl.innerText = 'Verifikasi tidak dapat diselesaikan: ' + error.message;
                btnScan.disabled = false;
            }
        }
    </script>
</body>
</html>
