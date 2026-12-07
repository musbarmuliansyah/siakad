<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Medan | Sistem Informasi Akademik Manajemen Infromatika</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between bg-slate-950 relative overflow-x-hidden">

    <!-- BACKGROUND GEDUNG KAMPUS & NUANSA ARSITEKTUR UI -->
    <div class="fixed inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80"
             alt="Manajemen Informatika"
             class="w-full h-full object-cover object-center scale-105 filter brightness-[0.32] contrast-110">
        <!-- Overlay gradien kuning emas makara & hitam elegan -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-slate-900/75 to-amber-950/60"></div>
        <!-- Aksen garis kuning Makara UI di bagian paling atas -->
        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-400 via-yellow-400 to-amber-500"></div>
    </div>

    <!-- HEADER TOP BAR KAMPUS -->
    <header class="relative z-10 max-w-7xl w-full mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3.5">
            <!-- Lambang Makara UI (Custom Vector Emblem) -->
            <div class="w-11 h-11 rounded-xl bg-yellow-400 flex items-center justify-center shadow-lg shadow-yellow-400/20 border border-yellow-300">
                <svg viewBox="0 0 64 64" class="w-7 h-7 text-slate-950" fill="currentColor">
                    <path d="M32 6C19 6 10 15 10 27c0 14 14 25 22 31 8-6 22-17 22-31 0-12-9-21-22-21zm0 8c8 0 14 6 14 13 0 9-9 17-14 21-5-4-14-12-14-21 0-7 6-13 14-13zm-5 9v10c0 3 2 5 5 5s5-2 5-5V23h-3v10c0 1.2-.8 2-2 2s-2-.8-2-2V23h-3z"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-white font-extrabold text-lg tracking-tight">MEDAN<span class="text-yellow-400">-MI</span></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest bg-yellow-400/15 text-yellow-300 border border-yellow-400/30 px-2 py-0.5 rounded">
                        UNGGUL
                    </span>
                </div>
                <p class="text-xs text-slate-300 font-medium">Manajemen Informatika • <span class="italic text-yellow-200/80"></span></p>
            </div>
        </div>

        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-300 bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full backdrop-blur-md">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Layanan Akademik Aktif</span>
        </div>
    </header>

    <!-- KARTU LOGIN UTAMA (TENGAH) -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-6">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/40 overflow-hidden">
            
            <!-- Banner Atas Kartu -->
            <div class="bg-slate-900 px-8 py-6 border-b-4 border-yellow-400 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-yellow-400">Akademik Manajemen Informatika</p>
                    <h1 class="text-xl font-extrabold text-white mt-0.5">Masuk Ke Sistem</h1>
                </div>
                <div class="w-10 h-10 rounded-full bg-yellow-400/10 border border-yellow-400/30 flex items-center justify-center text-yellow-400 font-extrabold text-sm">
                    MI
                </div>
            </div>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div id="faceAlert" class="hidden mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium"></div>

                <form action="/login" method="POST" autocomplete="off" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Username / Email UI</label>
                        <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required autocomplete="off"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white text-sm text-slate-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition"
                            placeholder="nama.mahasiswa@ui.ac.id">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Kata Sandi</label>
                            <button type="button" onclick="document.getElementById('modalLupaPassword').classList.remove('hidden')"
                                class="text-xs font-bold text-amber-700 hover:text-amber-900 hover:underline">
                                Lupa kata sandi?
                            </button>
                        </div>
                        <div class="relative">
                            <input type="password" id="loginPassword" name="password" required autocomplete="new-password"
                                class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white text-sm text-slate-900 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-500 outline-none transition"
                                placeholder="Masukkan kata sandi Anda">
                            <button type="button" onclick="toggleLoginPass()"
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-500 hover:text-slate-900">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-yellow-400 hover:bg-yellow-500 text-slate-950 font-extrabold py-3 rounded-xl text-sm transition shadow-lg shadow-yellow-400/25 tracking-wide">
                        MASUK
                    </button>
                </form>

                <div class="relative my-5">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                    <div class="relative flex justify-center text-xs"><span class="bg-white px-3 text-slate-400 font-medium">atau verifikasi identitas biometrik</span></div>
                </div>

                <button type="button" onclick="openFaceLoginModal()"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-yellow-400 font-bold py-3 rounded-xl text-sm transition flex items-center justify-center gap-2 border border-slate-800 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75H6A2.25 2.25 0 003.75 6v1.5M16.5 3.75H18A2.25 2.25 0 0120.25 6v1.5m0 9V18A2.25 2.25 0 0118 20.25h-1.5m-9 0H6A2.25 2.25 0 013.75 18v-1.5M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Login dengan Pemindai Wajah</span>
                </button>
            </div>
        </div>
    </main>

    <!-- FOOTER KAMPUS -->
    <footer class="relative z-10 text-center py-4 px-4 text-xs text-slate-400">
        &copy; {{ date('Y') }} Direktorat Sistem dan Teknologi Informasi — <span class="text-yellow-400/90 font-semibold">Manajemen Informatika</span>. Hak Cipta Dilindungi.
    </footer>

    <!-- MODAL LUPA KATA SANDI -->
    <div id="modalLupaPassword" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div class="bg-slate-900 px-6 py-4 border-b-2 border-yellow-400">
                <h3 class="text-base font-bold text-white">Permintaan Reset Kata Sandi</h3>
                <p class="text-xs text-slate-300 mt-0.5">Tiket reset akan diteruskan ke Administrator DSTI / Akademik.</p>
            </div>
            
            <form action="/forgot-password-request" method="POST" class="p-6 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Akademik Terdaftar</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none" placeholder="nama@ui.ac.id">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NPM / Keterangan Tambahan (Opsional)</label>
                    <input type="text" name="keterangan" class="w-full px-3.5 py-2.5 text-sm border rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none" placeholder="Contoh: Lupa sandi akun NPM 220101001">
                </div>
                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" onclick="document.getElementById('modalLupaPassword').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-extrabold text-slate-950 bg-yellow-400 hover:bg-yellow-500 rounded-xl">Kirim Permintaan ke Admin</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL BIOMETRIK WAJAH -->
    <div id="modalFaceLogin" class="hidden fixed inset-0 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl text-center">
            <div class="bg-slate-900 px-6 py-4 border-b-2 border-yellow-400">
                <h3 class="text-base font-bold text-white">Verifikasi Biometrik Wajah</h3>
                <p id="faceStatus" class="text-xs text-yellow-300 mt-0.5">Memuat model pengenalan wajah...</p>
            </div>
            <div class="p-6">
                <div class="relative rounded-xl overflow-hidden bg-slate-950 aspect-video mb-4 flex items-center justify-center border-2 border-slate-200">
                    <video id="videoLogin" width="640" height="480" autoplay muted playsinline class="w-full h-full object-cover"></video>
                </div>
                <div class="flex justify-center gap-2">
                    <button type="button" onclick="closeFaceLoginModal()" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">Batal</button>
                    <button type="button" id="btnScanLogin" disabled onclick="verifyFaceLogin()" class="px-5 py-2 text-xs font-extrabold text-slate-950 bg-yellow-400 hover:bg-yellow-500 disabled:opacity-50 rounded-xl">
                        Pindai & Masuk
                    </button>
                </div>
            </div>
        </div>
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
                statusEl.innerText = 'Kamera siap. Klik "Pindai & Masuk" untuk verifikasi akun Anda.';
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
            statusEl.innerText = 'Mencocokkan wajah dengan pemilik akun...';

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
                    body: JSON.stringify({ descriptor: Array.from(detection.descriptor) })
                });

                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    statusEl.innerText = 'Wajah cocok! Mengalihkan ke Akun Anda...';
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