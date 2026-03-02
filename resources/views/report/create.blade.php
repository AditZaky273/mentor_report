@extends('layouts.guru')

@section('title', 'Buat Laporan - Mentor Report')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-plus-circle" style="color:#3b82f6;margin-right:8px"></i>Buat Laporan Mengajar</h1>
    <p>Isi form di bawah sebagai bukti kehadiran dan laporan sesi mengajar</p>
</div>

<div class="glass-panel">
    <div class="header">
        <div class="live-clock" id="liveClock">00:00:00</div>
        <p class="subtitle" id="liveDate">Memuat tanggal...</p>
    </div>

    <!-- Report Form -->
    <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
        @csrf
        
        <!-- Upload Foto -> replaces Live Camera -->
        <div class="form-group photo-capture-group">
            <label>Foto Laporan (Bisa pilih lebih dari 1) <span class="required">*</span></label>
            <input type="file" id="photoUpload" multiple accept="image/*" style="width:100%; padding:14px; border-radius:12px; border:2px dashed var(--primary); background:rgba(59, 130, 246, 0.05); color:var(--text-primary); cursor:pointer;">
            
            <!-- Photo Thumbnails Grid -->
            <div class="photo-thumbs" id="photoThumbs" style="margin-top:16px;"></div>

            <!-- Hidden input (populated by JS as JSON array) -->
            <input type="hidden" name="photo_base64" id="photoBase64" required>
        </div>

        <!-- Pemilihan Kelas Bimbingan -->
        <div class="form-group">
            <label for="bimbingan_class_id">Kelas Bimbingan Aktif <span class="required">*</span></label>
            <select name="bimbingan_class_id" id="bimbingan_class_id" class="form-select" required style="width:100%; padding:14px; border-radius:12px; border:2px solid var(--border); background:var(--bg-light); color:var(--text-primary); font-size:15px; font-weight:500">
                <option value="">-- Pilih Kelas --</option>
                @foreach($activeClasses as $c)
                    @php
                        $target = $c->jenis === 'Individu' ? optional($c->student)->name : optional($c->group)->name;
                    @endphp
                    <option value="{{ $c->id }}">
                        {{ $c->nama_kelas }} ({{ $c->jenis }} - {{ $target }})
                    </option>
                @endforeach
            </select>
            @if($activeClasses->isEmpty())
                <div style="background:var(--danger-bg); color:var(--danger-text); padding:10px 14px; border-radius:8px; margin-top:10px; font-size:13px">
                    <i class="fas fa-exclamation-triangle"></i> Anda belum memiliki Kelas Aktif yang ditugaskan oleh Admin.
                </div>
            @else
                <small style="color:var(--text-muted); display:block; margin-top:8px; font-size:12px">
                    Hanya kelas dengan status Aktif yang dapat dibuatkan laporannya.
                </small>
            @endif
        </div>

        <!-- Target Pembelajaran -->
        <div class="form-group">
            <label for="target_pembelajaran">Target Pembelajaran Hari Ini <span class="required">*</span></label>
            <textarea name="target_pembelajaran" id="target_pembelajaran" rows="3" placeholder="Apa yang direncanakan untuk dicapai pada sesi ini? Msl: Memahami konsep dasar eksponen." required></textarea>
        </div>

        <!-- Pencapaian Agenda -->
        <div class="form-group">
            <label for="pencapaian">Pencapaian Agenda Belajar <span class="required">*</span></label>
            <textarea name="pencapaian" id="pencapaian" rows="3" placeholder="Seberapa jauh siswa memahami materi? Apa metrik pencapaiannya? Msl: Siswa berhasil menjawab 8/10 soal eksponen mandiri." required></textarea>
        </div>

        <!-- Catatan Tambahan (Opsional) -->
        <div class="form-group">
            <label for="keterangan">Catatan Tambahan (Opsional)</label>
            <textarea name="keterangan" id="keterangan" rows="2" placeholder="Catatan ekstra, mood siswa, PR yang diberikan, dll."></textarea>
        </div>

        <!-- Location Geografi (GPS) -->
        <div class="form-group">
            <label for="location_name">Lokasi Geografis (GPS) <span class="required">*</span></label>
            <div style="display:flex; gap:10px;">
                <input type="text" name="location_name" id="locationName" placeholder="Mendeteksi lokasi satelit..." required readonly style="flex:1; padding:12px 14px; border-radius:8px; border:1px solid var(--border); background:rgba(0,0,0,0.05); color:var(--text-muted); font-family:inherit; cursor:not-allowed;">
                <button type="button" id="btnGetLocation" style="padding:0 16px; border-radius:8px; background:var(--primary); color:#fff; border:none; cursor:pointer;" title="Ulangi Deteksi GPS">
                    <i class="fas fa-sync-alt"></i> Coba Lagi
                </button>
            </div>
            <div class="geo-status" id="geoStatus" style="display:block; margin-top:10px;">
                <i class="fas fa-spinner fa-spin"></i> <span>Mendeteksi lokasi otomatis...</span>
            </div>
        </div>

        <!-- Detail Lokasi / Patokan -->
        <div class="form-group">
            <label for="patokan_lokasi">Detail Lokasi / Patokan <span class="required">*</span></label>
            <input type="text" name="patokan_lokasi" id="patokanLokasi" placeholder="Misal: Perumahan Graha Raya Blok B/12, dekat masjid" required style="width:100%; padding:14px; border-radius:12px; border:2px solid var(--border); background:var(--bg-light); color:var(--text-primary); font-size:15px; font-weight:500">
        </div>

        <!-- Hidden inputs for auto-captured data -->
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="hidden" name="waktu_capture" id="waktuCapture">

        <!-- Submit Button -->
        <button type="submit" class="btn-submit" id="submitBtn">
            Kirim Laporan Sesi
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // 1. Live Clock & Date Functionality
    function updateClock() {
        const now = new Date();
        
        // Time Formatting using toLocaleTimeString with 24-hour style
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
        document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID', timeOptions);
        
        // Date Formatting
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('liveDate').textContent = now.toLocaleDateString('id-ID', dateOptions);

        // Update hidden input for precise timestamp (ISO string for DB formatting)
        document.getElementById('waktuCapture').value = now.toISOString();
    }
    
    // Run clock every second
    setInterval(updateClock, 1000);
    // Initial call
    updateClock();

    // 2. File Upload Functionality (Multi-Photo)
    const photoUpload = document.getElementById('photoUpload');
    const photoBase64 = document.getElementById('photoBase64');
    const thumbsContainer = document.getElementById('photoThumbs');
    let capturedPhotos = []; 

    function updatePhotos() {
        photoBase64.value = capturedPhotos.length > 0 ? JSON.stringify(capturedPhotos) : '';
        thumbsContainer.innerHTML = '';

        capturedPhotos.forEach((dataURL, idx) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'thumb-item';

            const img = document.createElement('img');
            img.src = dataURL;
            img.alt = `Foto ${idx + 1}`;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'thumb-delete';
            btn.innerHTML = '<i class="fas fa-times"></i>';
            btn.onclick = () => {
                capturedPhotos.splice(idx, 1);
                updatePhotos();
            };

            const label = document.createElement('span');
            label.className = 'thumb-label';
            label.textContent = `Foto ${idx + 1}`;

            wrapper.appendChild(img);
            wrapper.appendChild(btn);
            wrapper.appendChild(label);
            thumbsContainer.appendChild(wrapper);
        });
    }

    photoUpload.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        if (files.length === 0) return;

        files.forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                // Resize image to max 1280x720 to avoid payload too large
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;
                    const max_dim = 1280;

                    if (width > height && width > max_dim) {
                        height *= max_dim / width;
                        width = max_dim;
                    } else if (height > max_dim) {
                        width *= max_dim / height;
                        height = max_dim;
                    }

                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    const dataURL = canvas.toDataURL('image/jpeg', 0.8);
                    capturedPhotos.push(dataURL);
                    updatePhotos();
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        // Reset input so the same files can be selected again if needed
        photoUpload.value = '';
    });

    // 3. HTML5 Geolocation API Access - Auto Fetch & Retry Button
    const geoStatus = document.getElementById('geoStatus');
    const latInput = document.getElementById('latitude');
    const longInput = document.getElementById('longitude');
    const locationInput = document.getElementById('locationName');

    function fetchLocation() {
        geoStatus.style.display = 'block';
        geoStatus.className = "geo-status";
        geoStatus.innerHTML = `<i class="fas fa-spinner fa-spin"></i> <span>Mendapatkan lokasi dari satelit...</span>`;
        locationInput.value = "";
        locationInput.placeholder = "Mendeteksi lokasi...";

        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition(
                async function(position) {
                    latInput.value = position.coords.latitude;
                    longInput.value = position.coords.longitude;
                    
                    geoStatus.innerHTML = `<i class="fas fa-spinner fa-spin"></i> <span>Menerjemahkan titik lokasi...</span>`;

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    async function reverseGeocode() {
                        const controller = new AbortController();
                        const timeout = setTimeout(() => controller.abort(), 8000);
                        try {
                            const res = await fetch(
                                `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1&accept-language=id&email=mentorreport@app.id`,
                                { signal: controller.signal }
                            );
                            clearTimeout(timeout);
                            const geo = await res.json();
                            const addr = geo.address || {};

                            const village  = addr.village || addr.hamlet || addr.suburb || addr.neighbourhood || '';
                            const district = addr.city_district || addr.subdistrict || addr.county || '';
                            const city     = addr.city || addr.town || addr.municipality || addr.state_district || '';
                            const state    = addr.state || addr.province || '';

                            const parts = [village, district, city, state].filter(Boolean);
                            return parts.length > 0 ? parts.join(', ') : (geo.display_name || null);
                        } catch (e) {
                            clearTimeout(timeout);
                            return null;
                        }
                    }

                    let locationName = await reverseGeocode();
                    if (!locationName) locationName = await reverseGeocode();

                    geoStatus.className = "geo-status success";
                    if (locationName) {
                        locationInput.value = locationName;
                        geoStatus.innerHTML = `<i class="fas fa-check-circle"></i> <span>Lokasi berhasil dideteksi otomatis.</span>`;
                    } else {
                        locationInput.value = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                        geoStatus.innerHTML = `<i class="fas fa-check-circle"></i> <span>Titik didapatkan, lokasi diisi dengan koordinat.</span>`;
                    }
                    setTimeout(() => geoStatus.style.display = 'none', 4000);
                },
                function(error) {
                    geoStatus.className = "geo-status error";
                    let errMsg = "Gagal memverifikasi GPS.";
                    if(error.code === 1) errMsg = "Akses GPS ditolak oleh browser Anda. Mohon izinkan akses.";
                    else if (error.code === 2) errMsg = "Sinyal GPS tidak tersedia. Pastikan GPS menyala.";
                    else if (error.code === 3) errMsg = "Waktu pencarian lokasi habis (timeout).";
                    geoStatus.innerHTML = `<i class="fas fa-exclamation-triangle"></i> <span>${errMsg}</span>`;
                    locationInput.placeholder = "Gagal mendeteksi lokasi";
                    // If GPS really fails, allow manual typing as fallback
                    locationInput.readOnly = false;
                    locationInput.style.cursor = "text";
                    locationInput.style.background = "var(--bg-light)";
                    locationInput.style.color = "var(--text-primary)";
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        } else {
            geoStatus.style.display = 'block';
            geoStatus.className = "geo-status error";
            geoStatus.innerHTML = `<i class="fas fa-times-circle"></i> <span>Perangkat tidak mendukung GPS.</span>`;
            locationInput.placeholder = "Ketik lokasi manual";
            locationInput.readOnly = false;
        }
    }

    // Auto run on load
    document.addEventListener("DOMContentLoaded", fetchLocation);

    // Manual Retry Button
    document.getElementById('btnGetLocation').addEventListener('click', fetchLocation);

        // 4. Real Form Submission — show loading spinner, let the POST go through
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            // Validate at least one photo
            if (!photoBase64.value || photoBase64.value === '' || photoBase64.value === '[]') {
                e.preventDefault();
                alert('Harap ambil minimal 1 foto sebelum mengirim laporan.');
                return;
            }

            const btn = document.getElementById('submitBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            btn.disabled = true;
            // Form submits normally to Laravel backend
        });

    // Tambah Siswa/Kelompok hanya bisa dilakukan oleh Admin
</script>
@endpush
