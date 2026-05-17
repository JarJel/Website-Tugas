@extends('layouts.app')

@section('content')

<h3 class="mb-4">Manajemen Mata Kuliah</h3>

<div id="alertMatkul"></div>

<!-- FORM -->
<div class="card mb-4">
    <div class="card-body">
        <form id="formMatkul">
            @csrf

            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" id="nama_matkul" class="form-control" placeholder="Nama Mata Kuliah">
                </div>

                <div class="col-md-5">
                    <select id="id_dosen" class="form-select">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosen as $d)
                        <option value="{{ $d->id_dosen }}">{{ $d->nama_dosen }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- TABLE -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover m-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-3">No</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableMatkul">
                @foreach($matkul as $index => $m)
                <tr id="row-matkul-{{ $m->id_matkul }}">
                    <th class="ps-3 row-number">{{ $index + 1 }}</th>
                    <td>{{ $m->nama_matkul }}</td>
                    <td>{{ $m->dosen->nama_dosen ?? '-' }}</td>
                    <td class="text-center">
                        <button onclick="deleteMatkul({{ $m->id_matkul }})" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
// FUNGSI TAMBAH DATA
document.getElementById('formMatkul').addEventListener('submit', function(e) {
    e.preventDefault();

    let nama = document.getElementById('nama_matkul').value;
    let dosenSelect = document.getElementById('id_dosen');
    
    if (dosenSelect.value === "" || nama === "") {
        alert("Mohon isi nama mata kuliah dan pilih dosen");
        return;
    }
    
    let dosenText = dosenSelect.options[dosenSelect.selectedIndex].text;

    fetch('/api/mata-kuliah', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify({
            nama_matkul: nama,
            id_dosen: dosenSelect.value
        })
    })
    .then(res => res.json())
    .then(data => {
        // Tampilkan Notifikasi
        showAlert(data.message, 'success');

        let tableBody = document.getElementById('tableMatkul');
        let nomorBaru = tableBody.rows.length + 1;

        // Tambah Baris Baru (Gunakan ID dari response database)
        let row = `
            <tr id="row-matkul-${data.data.id_matkul}">
                <th class="ps-3 row-number">${nomorBaru}</th>
                <td>${nama}</td>
                <td>${dosenText}</td>
                <td class="text-center">
                    <button onclick="deleteMatkul(${data.data.id_matkul})" class="btn btn-sm btn-outline-danger">
                        Hapus
                    </button>
                </td>
            </tr>
        `;

        tableBody.insertAdjacentHTML('beforeend', row);
        document.getElementById('formMatkul').reset();
    });
});

// FUNGSI HAPUS DATA
function deleteMatkul(id) {
    if (!confirm('Hapus mata kuliah ini?')) return;

    fetch(`/api/mata-kuliah/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(res => res.json())
    .then(data => {
        showAlert(data.message, 'success');
        
        // Hapus baris dari tabel tanpa reload
        const row = document.getElementById(`row-matkul-${id}`);
        row.style.transition = "0.3s";
        row.style.opacity = "0";
        
        setTimeout(() => {
            row.remove();
            updateNumbers(); // Perbaiki urutan nomor
        }, 300);
    })
    .catch(error => alert("Gagal menghapus data"));
}

// Fungsi Update Nomor Urut
function updateNumbers() {
    let numbers = document.querySelectorAll('.row-number');
    numbers.forEach((el, index) => {
        el.innerText = index + 1;
    });
}

// Fungsi Alert agar rapi
function showAlert(message, type) {
    let alertDiv = document.getElementById('alertMatkul');
    alertDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    setTimeout(() => { alertDiv.innerHTML = ''; }, 3000);
}
</script>
@endsection