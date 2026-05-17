<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TugasKu - Portal Tugas Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>

    <style>
        #loader {
            position: fixed;
            width: 100%;
            height: 100vh;
            background: #ffffff;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: 0.6s;
        }

        .spinner-grow {
            width: 3rem;
            height: 3rem;
            color: #4f46e5;
        }

        body {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.15) 0px, transparent 50%);
            background-attachment: fixed;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            color: #1e293b;
        }

        .dark-mode {
            background-color: #0f172a;
            color: #f1f5f9;
        }

        .dark-mode .card {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }

        .deadline-soon {
            border-top: 8px solid #ef4444;
        }

        .deadline-normal {
            border-top: 8px solid #4f46e5;
        }

        .matkul-tag {
            background: #f1f5f9;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 10px;
        }

        .dosen-pill {
            background: rgba(79, 70, 229, 0.08);
            color: #4f46e5;
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
        }

        .main-container {
            padding-top: 40px;
            padding-bottom: 120px;
        }

        .fade-in {
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Toast Notif Custom */
        .custom-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            background: #4f46e5;
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            display: none;
            animation: slideIn 0.5s ease forwards;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body id="body">

    <div id="loader">
        <div class="spinner-grow mb-3" role="status"></div>
        <h5 class="fw-bold text-primary">TugasKu</h5>
    </div>

    <div id="new-task-toast" class="custom-toast">
        <i class="bi bi-bell-fill me-2"></i> Ada tugas baru masuk!
    </div>

    <nav class="navbar sticky-top py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-800 fs-4 text-primary" href="#"><i class="bi bi-stack me-2"></i>TugasKu</a>
            <button onclick="toggleDark()" class="btn btn-light shadow-sm border-0" style="border-radius: 15px; width: 45px; height: 45px;">
                <i id="theme-icon" class="bi bi-moon-stars-fill text-primary"></i>
            </button>
        </div>
    </nav>

    <div class="container main-container">
        <header class="mb-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="fw-800 display-5 mb-2">Halo, Mahasiswa! 👋</h1>
                    <p class="text-muted fs-5">Sistem memantau tugas baru secara real-time.</p>
                </div>
                <div class="col-lg-5">
                    <div class="card p-3 border-0 shadow-sm">
                        <div class="row g-2">
                            <div class="col-7"><input type="text" id="search" class="form-control border-0 bg-light" placeholder="Cari judul..."></div>
                            <div class="col-5">
                                <select id="filterMatkul" class="form-select border-0 bg-light">
                                    <option value="">Semua MK</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="row g-4" id="listTugas">
        </div>
    </div>

    <script>
        const API_URL = '/api/tugas-data';
        let loadedIds = new Set();

        // --- 1. INISIALISASI LARAVEL ECHO ---
        window.Pusher = Pusher;
        window.EchoInstance = new Echo({
            broadcaster: 'pusher',
            key: 'f0929c05c62283ee354c', // sesuaikan dengan key Pusher kamu
            cluster: 'ap1',
            forceTLS: true
        });

        // --- 2. LISTEN KE CHANNEL (websocket real-time) ---
        window.EchoInstance.channel('tugas-channel')
            .listen('.tugas.created', (e) => {
                console.log('Event diterima via .tugas.created:', e);

                // payload bisa berupa e.tugas (jika di-wrap) atau langsung e
                const dataTugas = e.tugas || e;
                addNewCard(dataTugas);
            });

        // --- 3. AMBIL DATA AWAL SAAT BUKA HALAMAN ---
        async function fetchInitialData() {
            try {
                const res = await fetch(API_URL);
                if (!res.ok) throw new Error('Gagal mengambil data: ' + res.status);

                const data = await res.json();
                const container = document.getElementById('listTugas');
                container.innerHTML = '';

                if (data.length === 0) {
                    container.innerHTML = '<div class="col-12 text-center text-muted py-5"><i class="bi bi-inbox fs-1"></i><p class="mt-3">Belum ada tugas.</p></div>';
                    return;
                }

                data.forEach(t => {
                    // FIX BUG #1: gunakan id_tugas (primary key di model), bukan t.id
                    const idTugas = t.id_tugas || t.id;
                    if (idTugas) {
                        loadedIds.add(String(idTugas));
                        container.innerHTML += generateCard(t);
                    }
                });

                updateFilterOptions(data);
                runCountdown();

            } catch (err) {
                console.error('Gagal load data awal:', err);
                document.getElementById('listTugas').innerHTML =
                    '<div class="col-12 text-center text-danger py-5"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-3">Gagal memuat data. Coba refresh halaman.</p></div>';
            }
        }

        // --- 4. INJECT KARTU BARU DARI WEBSOCKET (tanpa reload) ---
        function addNewCard(t) {
            // FIX BUG #2: gunakan id_tugas, bukan t.id
            const idTugas = t.id_tugas || t.id;
            if (!t || !idTugas) {
                console.warn('addNewCard: data tidak valid atau id tidak ditemukan', t);
                return;
            }

            if (!loadedIds.has(String(idTugas))) {
                loadedIds.add(String(idTugas));

                const container = document.getElementById('listTugas');

                // hapus placeholder "belum ada tugas" jika ada
                const placeholder = container.querySelector('.text-muted.py-5');
                if (placeholder) placeholder.closest('.col-12')?.remove();

                // sisipkan di posisi paling atas agar langsung terlihat
                container.insertAdjacentHTML('afterbegin', generateCard(t));

                // tambahkan ke filter options jika matkul belum ada
                const dataMatkul = t.mataKuliah || t.mata_kuliah;
                if (dataMatkul?.nama_matkul) {
                    const select = document.getElementById('filterMatkul');
                    const sudahAda = [...select.options].some(o => o.value === dataMatkul.nama_matkul);
                    if (!sudahAda) {
                        select.innerHTML += `<option value="${dataMatkul.nama_matkul}">${dataMatkul.nama_matkul}</option>`;
                    }
                }

                // tampilkan toast notifikasi
                showToast();

                runCountdown();
                filter();
            }
        }

        // --- 5. TEMPLATE KARTU ---
        function generateCard(t) {
            const idTugas = t.id_tugas || t.id;

            // handle timezone: Laravel mengembalikan datetime string, pastikan diparsing benar
            const deadline = new Date(t.deadline);
            const now = new Date();
            const diffMs = deadline - now;
            const diffDays = diffMs / (1000 * 60 * 60 * 24);
            const isSoon = diffDays <= 2 && diffMs > 0;
            const isOverdue = diffMs <= 0;

            // FIX BUG #3: handle camelCase (dari Laravel JSON) dan snake_case (dari broadcast)
            const dataMatkul = t.mataKuliah || t.mata_kuliah;
            const namaMatkul = dataMatkul?.nama_matkul || 'Umum';
            const namaDosen = dataMatkul?.dosen?.nama_dosen || '-';

            let borderClass = 'deadline-normal';
            if (isOverdue) borderClass = 'deadline-soon';
            else if (isSoon) borderClass = 'deadline-soon';

            let badgeHtml = '';
            if (isOverdue) badgeHtml = '<span class="badge bg-secondary rounded-pill">Lewat Deadline</span>';
            else if (isSoon) badgeHtml = '<span class="badge bg-danger rounded-pill">Mendesak</span>';

            return `
        <div class="col-md-6 col-lg-4 tugas-item fade-in"
             data-id="${idTugas}"
             data-judul="${(t.judul_tugas || '').toLowerCase()}"
             data-matkul="${namaMatkul}">
            <div class="card h-100 p-4 ${borderClass}">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="matkul-tag">${namaMatkul}</span>
                    ${badgeHtml}
                </div>
                <h4 class="fw-bold mb-3">${t.judul_tugas || '-'}</h4>
                <p class="text-muted small mb-4">${t.deskripsi || 'Cek instruksi lengkap di portal.'}</p>
                <div class="mb-4">
                    <div class="dosen-pill">
                        <i class="bi bi-person-check-fill me-2"></i>${namaDosen}
                    </div>
                </div>
                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="fw-bold ${isOverdue ? 'text-secondary' : isSoon ? 'text-danger' : 'text-dark'}">
                        ${deadline.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}
                    </span>
                    <span class="countdown text-primary fw-bold" data-deadline="${t.deadline}"></span>
                </div>
            </div>
        </div>`;
        }

        // --- 6. FILTER PENCARIAN & MATA KULIAH ---
        function filter() {
            const q = document.getElementById('search').value.toLowerCase().trim();
            const m = document.getElementById('filterMatkul').value;

            document.querySelectorAll('.tugas-item').forEach(el => {
                const judulCocok = el.dataset.judul.includes(q);
                const matkulCocok = m === '' || el.dataset.matkul === m;
                el.style.display = (judulCocok && matkulCocok) ? 'block' : 'none';
            });
        }

        // --- 7. ISI DROPDOWN FILTER MATKUL ---
        function updateFilterOptions(data) {
            const select = document.getElementById('filterMatkul');

            // FIX BUG #3: handle camelCase (mataKuliah) maupun snake_case (mata_kuliah)
            const unique = [...new Set(
                data
                .map(t => t.mataKuliah || t.mata_kuliah)
                .filter(mk => mk?.nama_matkul)
                .map(mk => mk.nama_matkul)
            )];

            let html = '<option value="">Semua MK</option>';
            unique.forEach(mk => {
                html += `<option value="${mk}">${mk}</option>`;
            });
            select.innerHTML = html;
        }

        // --- 8. COUNTDOWN TIMER ---
        function runCountdown() {
            document.querySelectorAll('.countdown').forEach(el => {
                const target = new Date(el.dataset.deadline);
                const diff = target - new Date();

                if (diff <= 0) {
                    el.innerHTML = '<span class="text-secondary">Selesai</span>';
                    return;
                }

                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);

                if (d > 0) el.innerHTML = `${d}h ${h}j lagi`;
                else if (h > 0) el.innerHTML = `${h}j ${m}m lagi`;
                else el.innerHTML = `${m}m lagi`;
            });
        }

        // --- 9. TOAST NOTIFIKASI ---
        function showToast() {
            const toast = document.getElementById('new-task-toast');
            toast.style.display = 'block';
            // reset animasi agar muncul ulang jika dipanggil berkali-kali
            toast.style.animation = 'none';
            void toast.offsetWidth; // reflow trick
            toast.style.animation = 'slideIn 0.5s ease forwards';

            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => {
                toast.style.display = 'none';
            }, 4000);
        }

        // --- 10. DARK MODE ---
        function toggleDark() {
            const isDark = document.body.classList.toggle('dark-mode');
            document.getElementById('theme-icon').className = isDark ?
                'bi bi-sun-fill text-warning' :
                'bi bi-moon-stars-fill text-primary';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }

        // --- START ---
        window.onload = () => {
            if (localStorage.getItem('theme') === 'dark') toggleDark();
            fetchInitialData();
            setInterval(runCountdown, 60000);
            setTimeout(() => {
                document.getElementById('loader').style.display = 'none';
            }, 800);
        };

        document.getElementById('search').addEventListener('keyup', filter);
        document.getElementById('filterMatkul').addEventListener('change', filter);
    </script>
</body>

</html>