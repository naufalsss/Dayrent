<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Akun - {{ $configs['app_name'] ?? 'Day-Rent' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-4" style="font-family: 'Poppins', sans-serif;">

    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-xl bg-slate-900 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6 relative z-10">
        
        <div class="flex items-center justify-between pb-4 border-b border-white/5">
            <div>
                <h2 class="text-xl font-black uppercase tracking-tight text-white">Lengkapi Profil</h2>
                <p class="text-[11px] text-slate-400 mt-1 font-medium">Lengkapi atau perbarui informasi data diri Anda secara mandiri.</p>
            </div>
            <a href="/" class="text-xs bg-white/5 hover:bg-white/10 border border-white/10 px-3 py-1.5 rounded-xl transition duration-200">
                Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl text-xs font-bold text-emerald-400">
                🎉 {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl text-xs font-bold text-rose-400 space-y-1">
                @foreach($errors->all() as $error)
                    <p>❌ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/profile/complete" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                           class="w-full bg-slate-950 border border-white/10 focus:ring-blue-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                           class="w-full bg-slate-950 border border-white/10 focus:ring-blue-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor WhatsApp Aktif</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', auth()->user()->whatsapp_number) }}" required placeholder="Contoh: 081234567xxx"
                       class="w-full bg-slate-950 border border-white/10 focus:ring-blue-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
            </div>

            <!-- ============================================ -->
            <!-- SEKSI KYC: Verifikasi Identitas Penyewa       -->
            <!-- ============================================ -->
            <div class="border-t border-white/5 pt-4 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="text-lg">🪪</span>
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider text-blue-400">Verifikasi Identitas (KYC)</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">Wajib dilengkapi agar Anda dapat melakukan penyewaan unit.</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" maxlength="20"
                           value="{{ old('nik', auth()->user()->nik) }}"
                           placeholder="Masukkan 16 Digit NIK KTP Anda"
                           class="w-full bg-slate-950 border border-white/10 focus:ring-blue-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
                </div>

                <!-- ============================================ -->
                <!-- WIDGET KAMERA REAL-TIME (WebRTC)             -->
                <!-- ============================================ -->
                <div class="space-y-3">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Foto KTP via Kamera Langsung</label>

                    <!-- Hidden file input — akan diisi otomatis oleh JavaScript setelah foto diambil -->
                    <input type="file" name="ktp_image" id="ktpHiddenFileInput" class="hidden" accept="image/*">

                    <!-- Panel Kamera -->
                    <div id="cameraPanel" class="hidden space-y-2">
                        <!-- Live Video Feed -->
                        <div class="relative bg-slate-950 rounded-xl overflow-hidden border border-white/10" style="aspect-ratio: 4/3;">
                            <video id="ktpVideoStream" autoplay playsinline muted
                                   class="w-full h-full object-cover"></video>
                            <!-- Overlay garis panduan KTP -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="border-2 border-dashed border-blue-400/60 rounded-lg w-[85%] h-[65%] flex items-end justify-center pb-2">
                                    <span class="text-[9px] text-blue-300/70 font-semibold uppercase tracking-wider">Posisikan KTP di area ini</span>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="btnCapture"
                                class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black text-xs py-3 rounded-xl transition uppercase tracking-widest cursor-pointer border-0 flex items-center justify-center gap-2">
                            <span>📸</span> Ambil Foto Sekarang
                        </button>
                        <button type="button" id="btnStopCamera"
                                class="w-full bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white font-semibold text-xs py-2 rounded-xl transition cursor-pointer border border-white/10">
                            Tutup Kamera
                        </button>
                    </div>

                    <!-- Panel Preview Hasil Foto -->
                    <div id="previewPanel" class="hidden space-y-2">
                        <div class="relative bg-slate-950 rounded-xl overflow-hidden border border-emerald-500/30" style="aspect-ratio: 4/3;">
                            <img id="ktpPreviewImg" src="" alt="Preview KTP" class="w-full h-full object-cover">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-wide">
                                ✓ Foto Diambil
                            </div>
                        </div>
                        <!-- Canvas tersembunyi untuk proses capture -->
                        <canvas id="ktpCanvas" class="hidden"></canvas>
                        <button type="button" id="btnRetake"
                                class="w-full bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-amber-400 font-bold text-xs py-2.5 rounded-xl transition cursor-pointer flex items-center justify-center gap-2">
                            <span>🔄</span> Foto Ulang
                        </button>
                    </div>

                    <!-- Tombol Buka Kamera (tampil saat belum ada kamera aktif atau preview) -->
                    <div id="openCameraPanel">
                        @if(auth()->user()->ktp_image)
                            <div class="p-3 bg-emerald-500/5 border border-emerald-500/20 rounded-xl flex items-center gap-3">
                                <span class="text-emerald-400 text-lg">✅</span>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-emerald-400">Foto KTP Sudah Terdaftar</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Klik kamera di bawah untuk memperbarui foto KTP Anda.</p>
                                </div>
                                <a href="{{ asset('storage/' . auth()->user()->ktp_image) }}" target="_blank" class="flex-shrink-0">
                                    <img src="{{ asset('storage/' . auth()->user()->ktp_image) }}" alt="Foto KTP"
                                         class="h-12 w-20 object-cover rounded-lg border border-white/10">
                                </a>
                            </div>
                        @else
                            <div class="p-3 bg-rose-500/5 border border-rose-500/20 rounded-xl flex items-center gap-2">
                                <span class="text-rose-400 text-sm">⚠️</span>
                                <p class="text-[11px] text-rose-400 font-semibold">Foto KTP belum ada. Ambil foto menggunakan kamera di bawah.</p>
                            </div>
                        @endif
                        <button type="button" id="btnOpenCamera"
                                class="mt-2 w-full bg-slate-800 hover:bg-slate-700 border border-white/10 text-white font-bold text-xs py-3 rounded-xl transition cursor-pointer flex items-center justify-center gap-2">
                            <span>📷</span> Buka Kamera untuk Foto KTP
                        </button>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/5 pt-4 space-y-4">
                <div class="bg-blue-500/5 border border-blue-500/10 p-3 rounded-2xl">
                    <p class="text-[10px] text-blue-400 leading-relaxed font-semibold">Kosongkan kolom Kata Sandi Baru di bawah ini jika Anda tidak ingin mengubah password akun Anda saat ini.</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="new_password" placeholder="Masukkan password baru jika ingin diubah"
                           class="w-full bg-slate-950 border border-white/10 focus:ring-blue-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
                </div>

                <div class="space-y-1.5 pt-2 border-t border-white/5">
                    <label class="text-xs font-bold uppercase tracking-wider text-amber-400">Konfirmasi Kata Sandi Saat Ini (Wajib)</label>
                    <input type="password" name="current_password" required placeholder="Verifikasi sandi aktif Anda saat ini"
                           class="w-full bg-slate-950 border border-amber-500/30 focus:ring-amber-500/20 rounded-xl px-4 py-3 text-xs font-medium text-white focus:outline-none focus:ring-4 transition duration-200">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black text-xs py-3.5 rounded-xl shadow-lg shadow-blue-600/20 transition transform hover:-translate-y-0.5 uppercase tracking-widest cursor-pointer border-0">
                    Simpan Perubahan Data
                </button>
            </div>
        </form>
    </div>

<script>
(function() {
    'use strict';

    // ========================================================
    // ELEMEN DOM
    // ========================================================
    const btnOpenCamera  = document.getElementById('btnOpenCamera');
    const btnCapture     = document.getElementById('btnCapture');
    const btnRetake      = document.getElementById('btnRetake');
    const btnStopCamera  = document.getElementById('btnStopCamera');
    const videoEl        = document.getElementById('ktpVideoStream');
    const canvasEl       = document.getElementById('ktpCanvas');
    const previewImg     = document.getElementById('ktpPreviewImg');
    const hiddenInput    = document.getElementById('ktpHiddenFileInput');

    const openCameraPanel = document.getElementById('openCameraPanel');
    const cameraPanel     = document.getElementById('cameraPanel');
    const previewPanel    = document.getElementById('previewPanel');

    let activeStream = null;

    // ========================================================
    // 1. BUKA KAMERA — Meminta izin akses kamera device
    // ========================================================
    btnOpenCamera.addEventListener('click', async function () {
        try {
            // Minta akses kamera ke browser (mengutamakan kamera belakang di HP)
            activeStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });

            videoEl.srcObject = activeStream;
            await videoEl.play();

            // Tampilkan panel kamera, sembunyikan panel lainnya
            openCameraPanel.classList.add('hidden');
            previewPanel.classList.add('hidden');
            cameraPanel.classList.remove('hidden');

        } catch (err) {
            alert('Kamera tidak dapat diakses.\nPastikan izin kamera sudah diaktifkan di browser Anda.\n\nError: ' + err.message);
            console.error('getUserMedia error:', err);
        }
    });

    // ========================================================
    // 2. AMBIL FOTO — Capture frame dari video ke canvas
    // ========================================================
    btnCapture.addEventListener('click', function () {
        if (!activeStream) return;

        const width  = videoEl.videoWidth;
        const height = videoEl.videoHeight;

        // Set ukuran canvas sesuai resolusi video
        canvasEl.width  = width;
        canvasEl.height = height;

        // Gambar frame video saat ini ke canvas
        const ctx = canvasEl.getContext('2d');
        ctx.drawImage(videoEl, 0, 0, width, height);

        // Tampilkan preview gambar hasil tangkapan
        const dataUrl = canvasEl.toDataURL('image/jpeg', 0.92);
        previewImg.src = dataUrl;

        // Konversi canvas blob → File object → inject ke hidden file input
        canvasEl.toBlob(function (blob) {
            if (!blob) return;
            const timestamp = new Date().getTime();
            const file = new File([blob], 'ktp_selfie_' + timestamp + '.jpg', { type: 'image/jpeg' });

            // Gunakan DataTransfer API untuk menyisipkan File ke input[type=file]
            const dt = new DataTransfer();
            dt.items.add(file);
            hiddenInput.files = dt.files;

        }, 'image/jpeg', 0.92);

        // Hentikan stream kamera setelah foto berhasil diambil
        stopCamera();

        // Tampilkan panel preview, sembunyikan panel lain
        cameraPanel.classList.add('hidden');
        openCameraPanel.classList.add('hidden');
        previewPanel.classList.remove('hidden');
    });

    // ========================================================
    // 3. FOTO ULANG — Kembali buka kamera, reset preview
    // ========================================================
    btnRetake.addEventListener('click', async function () {
        // Bersihkan hidden input dan preview
        hiddenInput.value = '';
        previewImg.src = '';
        previewPanel.classList.add('hidden');

        // Buka kembali kamera
        try {
            activeStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });
            videoEl.srcObject = activeStream;
            await videoEl.play();
            cameraPanel.classList.remove('hidden');
        } catch (err) {
            alert('Gagal membuka kamera ulang: ' + err.message);
            openCameraPanel.classList.remove('hidden');
        }
    });

    // ========================================================
    // 4. TUTUP KAMERA — Stop stream dan kembali ke panel awal
    // ========================================================
    btnStopCamera.addEventListener('click', function () {
        stopCamera();
        cameraPanel.classList.add('hidden');
        openCameraPanel.classList.remove('hidden');
    });

    // ========================================================
    // HELPER: Hentikan semua track dari stream aktif
    // ========================================================
    function stopCamera() {
        if (activeStream) {
            activeStream.getTracks().forEach(track => track.stop());
            activeStream = null;
            videoEl.srcObject = null;
        }
    }

    // ========================================================
    // SAFETY: Pastikan kamera berhenti saat form di-submit
    // ========================================================
    const profileForm = document.querySelector('form[action="/profile/complete"]');
    if (profileForm) {
        profileForm.addEventListener('submit', function () {
            stopCamera();
        });
    }

})();
</script>

</body>
</html>