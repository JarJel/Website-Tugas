@extends('layouts.app')

@section('content')

<h3 class="mb-4">Manajemen Tugas</h3>

<div id="alertTugas"></div>

<div class="card mb-4">
    <div class="card-body">
        <form id="formTugas">
            @csrf
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="small text-muted">Mata Kuliah</label>
                    <select id="id_matkul" class="form-select">
                        @foreach($matkul as $m)
                        {{-- Simpan nama dosen di atribut data-dosen --}}
                        <option value="{{ $m->id_matkul }}" data-dosen="{{ $m->dosen->nama_dosen ?? '-' }}">
                            {{ $m->nama_matkul }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">Judul Tugas</label>
                    <input type="text" id="judul_tugas" class="form-control" placeholder="Judul">
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">Deadline</label>
                    <input type="datetime-local" id="deadline" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="small text-muted">Deskripsi</label>
                    <textarea id="deskripsi" class="form-control" rows="1" placeholder="Detail tugas..."></textarea>
                </div>

                <div class="col-md-12 mt-2">
                    <button class="btn btn-primary w-100">Tambah Tugas</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Matkul</th>
                    <th>Dosen</th>
                    <th>Deskripsi</th>
                    <th>Deadline</th>
                </tr>
            </thead>
            <tbody id="tableTugas">
                @foreach($tugas as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t->judul_tugas }}</td>
                    <td>{{ $t->mataKuliah->nama_matkul }}</td>
                    <td>{{ $t->mataKuliah->dosen->nama_dosen ?? '-' }}</td>
                    <td>{{ $t->deskripsi }}</td>
                    <td>{{ $t->deadline }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('formTugas').addEventListener('submit', function(e) {
        e.preventDefault();

        let judul = document.getElementById('judul_tugas').value;
        let deskripsi = document.getElementById('deskripsi').value;
        let deadline = document.getElementById('deadline').value;

        let matkulSelect = document.getElementById('id_matkul');
        let selectedOption = matkulSelect.options[matkulSelect.selectedIndex];

        let matkulText = selectedOption.text;
        let dosenText = selectedOption.getAttribute('data-dosen'); // Ambil nama dosen dari atribut data

        fetch('/api/tugas', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    judul_tugas: judul,
                    id_matkul: matkulSelect.value,
                    deskripsi: deskripsi,
                    deadline: deadline
                })
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('alertTugas').innerHTML =
                    `<div class="alert alert-success">${data.message}</div>`;

                let tableBody = document.getElementById('tableTugas');
                let nomorBaru = tableBody.rows.length + 1;

                // Masukkan dosenText ke dalam kolom tabel
                let row = `
            <tr>
                <td>${nomorBaru}</td>
                <td>${judul}</td>
                <td>${matkulText}</td>
                <td>${dosenText}</td> 
                <td>${deskripsi}</td>
                <td>${deadline}</td>
            </tr>
        `;

                tableBody.insertAdjacentHTML('beforeend', row);
                document.getElementById('formTugas').reset();
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi kesalahan.");
            });
    });
</script>
@endsection