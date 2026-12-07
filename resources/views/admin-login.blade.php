<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator Gate | SIAK-NG Universitas Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4 relative overflow-hidden">

    <div class="fixed top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-500 via-yellow-400 to-red-500"></div>
    <div class="fixed inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:20px_20px] opacity-40 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl shadow-2xl overflow-hidden">
        
        <div class="px-8 pt-8 pb-6 border-b border-slate-800 flex items-center justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-widest bg-amber-500/15 text-amber-400 border border-amber-500/30 px-2.5 py-1 rounded-full">
                    🔒 Restricted Admin Gate
                </span>
                <h1 class="text-xl font-extrabold text-white mt-2.5">Portal Administrator</h1>
                <p class="text-xs text-slate-400 mt-0.5">Direktorat Sistem & Teknologi Informasi — SIAK-NG</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-yellow-400 text-slate-950 font-black flex items-center justify-center text-sm shadow-lg shadow-yellow-400/20">
                ADM
            </div>
        </div>

        <div class="p-8">
            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-red-950/80 border border-red-800 text-red-300 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <div id="faceAlert" class="hidden mb-5 p-3.5 rounded-xl bg-red-950/80 border border-red-800 text-red-300 text-xs font-medium"></div>

            <form action="/admin/login" method="POST" autocomplete="off" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Email Administrator</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="off"
                        class="w-full px-4 py-3 rounded-xl border border-slate-700 bg-slate-950 text-sm text-white focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 outline-none transition"
                        placeholder="admin@kampus.ac.id">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Kata Sandi Otoritas</label>
                    <div class="relative">
                        <input type="password" id="adminPassword" name="password" required autocomplete="new-password"
                            class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-700 bg-slate-950 text-sm text-white focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 outline-none transition"
                            placeholder="••••••••••••">
                        <button type="button" onclick="toggleAdminPass()"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-slate-950 font-extrabold py-3 rounded-xl text-sm transition shadow-lg shadow-yellow-400/20 tracking-wide">
                    OTORISASI MASUK ADMIN
                </button>
            </form>

            <div class="relative my-5">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-800"></div></div>
                <div class="relative flex justify-center text-xs"><span class="bg-slate-900 px-3 text-slate-500">atau biometrik admin</span></div>
            </div>

            <button type="button" onclick="openFaceLoginModal()"
                class="w-full bg-slate-800 hover:bg-slate-700 text-yellow-400 font-bold py-3 rounded-xl text-sm transition flex items-center justify-center gap-2 border border-slate-700">
                <span>📷</span> Verifikasi Wajah Administrator
            </button>
        </div>
    </div>

    <div id="modalFaceLogin" class="hidden fixed inset-0 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-md w-full overflow-hidden shadow-2xl text-center">
            <div class="px-6 py-4 border-b border-slate-800">
                <h3 class="text-base font-bold text-white">Verifikasi Biometrik Administrator</h3>
                <p id="faceStatus" class="text-xs text-yellow-400 mt-0.5">Memuat model pengenalan wajah...</p>
            </div>
            <div class="p-6">
                <div class="relative rounded-xl overflow-hidden bg-black aspect-video mb-4 flex items-center justify-center border border-slate-700">
                    <video id="videoLogin" width="640" height="480" autoplay muted playsinline class="w-full h-full object-cover"></video>
                </div>
                <div class="flex justify-center gap-2">
                    <button type="button" onclick="closeFaceLoginModal()" class="px-4 py-2 text-xs font-bold text-slate-300 bg-slate-800 hover:bg-slate-700 rounded-xl">Batal</button>
                    <button type="button" id="btnScanLogin" disabled onclick="verifyFaceLogin()" class="px-5 py-2 text-xs font-extrabold text-slate-950 bg-yellow-400 hover:bg-yellow-500 disabled:opacity-50 rounded-xl">
                        Pindai & Masuk Admin
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminPass() {
            const p = document.getElementById('adminPassword');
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
                statusEl.innerText = 'Kamera siap. Klik "Pindai & Masuk Admin".';
            } catch (err) {
                statusEl.innerText = 'Gagal mengakses kamera: ' + err.message;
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
            statusEl.innerText = 'Memverifikasi identitas Administrator...';

            try {
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 480;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

                const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.45 });
                const detection = await faceapi.detectSingleFace(canvas, options).withFaceLandmarks().withFaceDescriptor();

                if (!detection) {
                    statusEl.innerText = 'Wajah tidak terdeteksi! Dekatkan wajah ke kamera.';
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
                    body: JSON.stringify({
                        descriptor: Array.from(detection.descriptor),
                        is_admin_portal: true
                    })
                });

                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    window.location.href = result.redirect;
                } else {
                    closeFaceLoginModal();
                    const alertBox = document.getElementById('faceAlert');
                    alertBox.innerText = result.message || 'Verifikasi gagal.';
                    alertBox.classList.remove('hidden');
                    btnScan.disabled = false;
                }
            } catch (error) {
                statusEl.innerText = 'Terjadi kesalahan: ' + error.message;
                btnScan.disabled = false;
            }
        }
    </script>
</body>
</html>