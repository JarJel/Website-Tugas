@extends('layouts.app')

@section('content')
<style>
    /* Custom Minimalist CSS */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .form-control,
    .btn {
        border-radius: 8px;
        padding: 0.6rem 1rem;
    }

    .form-control:focus {
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        border-color: #0d6efd;
    }

    .table thead th {
        background-color: #f8f9fa;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border-top: none;
    }

    .table tbody td {
        vertical-align: middle;
        color: #495057;
    }

    .avatar-circle {
        width: 35px;
        height: 35px;
        background-color: #e9ecef;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        margin-right: 10px;
    }

    #alertBox {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Manajemen Dosen</h3>
        <span class="badge bg-primary-soft text-primary px-3 py-2" style="background: rgba(13,110,253,0.1)">
            {{ count($dosen) }} Total Dosen
        </span>
    </div>

    <div id="alertBox"></div>

    <div class="card mb-4">
        <div class="card-body p-4">
            <form id="formDosen">
                @csrf
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_dosen" id="nama_dosen" class="form-control border-light-subtle" placeholder="Contoh: Dr. Aris Setiawan" required>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-muted">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control border-light-subtle" placeholder="nama@kampus.ac.id" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover m-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Dosen</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableDosen">
                        @foreach($dosen as $index => $d)
                        <tr id="row-{{ $d->id_dosen }}">
                            <td class="ps-4 text-muted row-number">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle small text-uppercase">
                                        {{ substr($d->nama_dosen, 0, 1) }}
                                    </div>
                                    <span class="fw-semibold">{{ $d->nama_dosen }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $d->email }}</td>
                            <td class="text-center">
                                <button onclick="editDosen({{$d->id_dosen}}, '{{$d->nama_dosen}}', '{{$d->email}}')"
                                    class="btn btn-sm btn-light text-primary border-0 me-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                            </td>
                            <td class="text-center">
                                <button onclick="deleteDosen({{ $d->id_dosen }})" class="btn btn-sm btn-light text-danger border-0">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Data Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-4">
                    <form action="" id="formEdit">
                        @csrf

                        <input type="hidden" id="edit_id">

                        <div class="mb-3">
                            <label for="" class="form-label small fw-bold text-muted">Nama Lengkap</label>
                            <input type="text" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label small fw-bold text-muted">Alamat Email</label>
                            <input type="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-bold" id="btnSimpan">
                                <i class="bi bi-check-lg"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // --- FUNGSI TAMBAH DATA (Sudah Diperbarui) ---
    document.getElementById('formDosen').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = e.submitter;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm"></span>`;

        let nama = document.getElementById('nama_dosen').value;
        let email = document.getElementById('email').value;

        fetch('/api/dosen', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    nama_dosen: nama,
                    email: email
                })
            })
            .then(res => res.json())
            .then(data => {
                showAlert(data.message, 'success');

                let table = document.getElementById('tableDosen');
                let rowCount = table.rows.length + 1;
                let initial = nama.charAt(0).toUpperCase();

                // New Row dengan Tombol Delete (Gunakan ID dari data yang baru disimpan)
                let newRow = `
            <tr id="row-${data.data.id_dosen}" class="animate__animated animate__fadeIn">
                <td class="ps-4 text-muted row-number">${rowCount}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar-circle small">${initial}</div>
                        <span class="fw-semibold">${nama}</span>
                    </div>
                </td>
                <td class="text-muted">${email}</td>
                <td class="text-center">
                    <button onclick="deleteDosen(${data.data.id_dosen})" class="btn btn-sm btn-light text-danger border-0">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            </tr>
        `;

                table.insertAdjacentHTML('beforeend', newRow);
                document.getElementById('formDosen').reset();
            })
            .catch(err => showAlert("Gagal menambahkan data", "danger"))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
    });

    function editDosen(id, nama, email) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_email').value = email;

        const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
        modal.show();


    }

    document.getElementById('formEdit').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('edit_id').value;
        const nama = document.getElementById('edit_nama').value;
        const email = document.getElementById('edit_email').value;

        const btn = document.getElementById('btnSimpan');
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Menyimpan...`;

        fetch(`/api/dosen/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    nama_dosen: nama,
                    email: email
                })
            })
            .then(res => res.json())
            .then(data => {
                bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();

                const row = document.getElementById(`row-${id}`);
                const initial = nama.charAt(0).toUpperCase();

                row.cells[1].innerHTML = `
            <div class="d-flex align-items-center">
                <div class="avatar-circle small">${initial}</div>
                <span class="fw-semibold">${nama}</span>
            </div>
        `;
                row.cells[2].innerHTML = `<span class="text-muted">${email}</span>`;
                row.cells[3].innerHTML = `
            <button onclick="editDosen(${id}, '${nama}', '${email}')" 
                    class="btn btn-sm btn-light text-primary border-0 me-1">
                <i class="bi bi-pencil"></i> Edit
            </button>
        `;

                showAlert(data.message, 'success');
            })
            .catch(err => showAlert('Gagal Menyimpan Perubahan', "danger"))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = `<i class="bi bi-check-lg"></i> Simpan Perubahan`;

            })

    })

    // --- FUNGSI HAPUS DATA ---
    function deleteDosen(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) return;

        fetch(`/api/dosen/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(res => res.json())
            .then(data => {
                showAlert(data.message, 'success');

                // Hapus baris dari tabel
                const row = document.getElementById(`row-${id}`);
                row.classList.add('animate__animated', 'animate__fadeOutLeft');
                setTimeout(() => {
                    row.remove();
                    updateRowNumbers(); // Update nomor urut ulang
                }, 500);
            })
            .catch(err => showAlert("Gagal menghapus data", "danger"));
    }

    // Update nomor urut di tabel setelah hapus
    function updateRowNumbers() {
        const rows = document.querySelectorAll('.row-number');
        rows.forEach((td, index) => {
            td.innerText = index + 1;
        });
    }

    // Helper untuk notifikasi
    function showAlert(message, type) {
        document.getElementById('alertBox').innerHTML = `
        <div class="alert alert-${type} shadow-lg border-0 animate__animated animate__fadeInRight">
            <i class="bi bi-info-circle me-2"></i> ${message}
        </div>
    `;
        setTimeout(() => {
            const alert = document.querySelector('#alertBox .alert');
            if (alert) alert.remove();
        }, 3000);
    }
</script>
@endsection