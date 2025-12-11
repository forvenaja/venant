<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panggilan Antrian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .card-stat { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-big { font-size: 3rem; }
        .btn-control {
            width: 80px; height: 80px; border-radius: 50%; font-size: 28px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25); transition: all 0.3s; border: none;
        }
        .btn-control:hover { transform: translateY(-4px) scale(1.05); box-shadow: 0 12px 30px rgba(0,0,0,0.35); }
        .btn-prev { background: #6c757d; color: white; }
        .btn-next { background: #28a745; color: white; }
        .btn-add { background: #007bff; color: white; }
        .badge-dipanggil { background:#fff3cd; color:#856404; padding:6px 12px; border-radius:50px; }
        .badge-menunggu { background:#d1ecf1; color:#0c5460; padding:6px 12px; border-radius:50px; }
        .badge-selesai { background:#d4edda; color:#155724; padding:6px 12px; border-radius:50px; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white rounded-3 shadow-sm p-3">
    <h4 class="mb-0 text-success">Panggilan Antrian</h4>
    <div class="d-flex align-items-center gap-3">
        <span class="text-success fw-bold">Dashboard Admin</span>

        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm px-3">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</div>


    <!-- Kartu Statistik -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-stat border-0 bg-warning text-dark">
                <div class="card-body text-center">
                    <i class="bi bi-people icon-big"></i>
                    <h2 class="mt-3 mb-0" id="totalAntrian">0</h2>
                    <p class="mb-0 fw-bold">Total Antrian</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat border-0 bg-info text-white">
                <div class="card-body text-center">
                    <i class="bi bi-person-check icon-big"></i>
                    <h2 class="mt-3 mb-0 fw-bold" id="sedangDipanggil">-</h2>
                    <p class="mb-0">Sedang Dipanggil</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat border-0 bg-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-person-plus icon-big"></i>
                    <h2 class="mt-3 mb-0 fw-bold" id="antrianSelanjutnya">-</h2>
                    <p class="mb-0">Antrian Selanjutnya</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat border-0 bg-danger text-white">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history icon-big"></i>
                    <h2 class="mt-3 mb-0" id="sisaAntrian">0</h2>
                    <p class="mb-0 fw-bold">Sisa Antrian</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Kontrol -->
    <div class="d-flex justify-content-center gap-5 my-5">
        <button class="btn btn-control btn-prev" onclick="prevAntrian()" title="Kembali">
            <i class="bi bi-skip-backward-fill"></i>
        </button>
        <button class="btn btn-control btn-add" data-bs-toggle="modal" data-bs-target="#tambahAntrianModal" title="Tambah Antrian">
            <i class="bi bi-person-plus-fill"></i>
        </button>
        <button class="btn btn-control btn-next" onclick="nextAntrian()" title="Panggil Selanjutnya">
            <i class="bi bi-skip-forward-fill"></i>
        </button>
    </div>

    <!-- Tabel Antrian -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Daftar Antrian Hari Ini</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nomor</th>
                            <th>Nama Pasien</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th>Waktu Daftar</th>
                        </tr>
                    </thead>
                    <tbody id="antrianTable">
                        <tr><td colspan="6" class="text-center py-5 text-muted">Memuat data antrian...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Antrian -->
<div class="modal fade" id="tambahAntrianModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Antrian Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambahAntrian">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg" name="nama" required placeholder="Masukkan nama pasien">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keperluan</label>
                        <input type="text" class="form-control" name="keperluan" placeholder="Contoh: Konsultasi, Ambil Obat">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-lg px-4">Simpan & Cetak Nomor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// CSRF Token
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Load data antrian realtime
function loadAntrian() {
    fetch('/antrian-terkini?t=' + Date.now())
        .then(r => r.json())
        .then(data => {
            const q = data.queues || [];
            const called = data.called;

            document.getElementById('totalAntrian').textContent = q.length;
            document.getElementById('sedangDipanggil').textContent = called ? called.nomor_antrian : '-';
            document.getElementById('antrianSelanjutnya').textContent = q.find(x => x.status === 'menunggu')?.nomor_antrian || '-';
            document.getElementById('sisaAntrian').textContent = q.filter(x => x.status === 'menunggu').length;

            let rows = '';
            q.forEach((item, i) => {
                const badgeClass = item.status === 'dipanggil' ? 'badge-dipanggil' :
                                  item.status === 'menunggu' ? 'badge-menunggu' : 'badge-selesai';

                const statusText = item.status === 'dipanggil' ? 'SEDANG DIPANGGIL' :
                                  item.status === 'menunggu' ? 'MENUNGGU' : 'SELESAI';

                rows += `
                    <tr>
                        <td class="fw-bold">${i + 1}</td>
                        <td class="fw-bold fs-5 text-primary">${item.nomor_antrian}</td>
                        <td>${item.nama || '-'}</td>
                        <td>${item.keperluan || '-'}</td>
                        <td><span class="badge ${badgeClass} fw-bold">${statusText}</span></td>
                        <td>${new Date(item.waktu_daftar).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</td>
                    </tr>
                `;
            });

            document.getElementById('antrianTable').innerHTML =
                rows || '<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada antrian hari ini</td></tr>';
        })
        .catch(() => {
            document.getElementById('sedangDipanggil').textContent = 'OFFLINE';
        });
}

// Tombol Next & Prev
function nextAntrian() {
    fetch('/admin/call-next', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken }
    }).then(() => loadAntrian());
}

function prevAntrian() {
    fetch('/admin/call-prev', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken }
    }).then(() => loadAntrian());
}

// Form Tambah Antrian
document.addEventListener('DOMContentLoaded', function () {

    const formTambah = document.getElementById('formTambahAntrian');

    formTambah.addEventListener('submit', function (e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        const oldText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
        submitBtn.disabled = true;

        const formData = new FormData(this);

        fetch('/admin/tambah-antrian', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                alert(`Antrian berhasil ditambahkan!\n\nNomor Antrian: ${res.nomor_antrian}\nNama: ${res.nama}`);

                // Tutup modal
                bootstrap.Modal.getInstance(document.getElementById('tambahAntrianModal')).hide();

                // Reset form
                this.reset();

                loadAntrian();
            } else {
                alert('Gagal menambah antrian!');
            }
        })
        .catch(() => alert('Error koneksi!'))
        .finally(() => {
            submitBtn.innerHTML = oldText;
            submitBtn.disabled = false;
        });
    });

    // Load awal + auto refresh
    loadAntrian();
    setInterval(loadAntrian, 2000);
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>