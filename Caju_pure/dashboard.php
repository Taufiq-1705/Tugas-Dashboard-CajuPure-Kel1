<?php
session_start();
require_once 'koneksi.php';

if (
    !isset($_SESSION['login']) ||
    !in_array($_SESSION['role'], ['admin', 'pegawai'])
) {
    header("Location: login.php");
    exit;
}

?>




<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cajupure Admin Dashboard - Full Version</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        :root {
            --primary-green: #84b000;
            --sidebar-green: #2d5a00;
            --bg-gray: #e0e0e0;
            --white: #ffffff;
            --card-light: #a3c18c;
            --card-dark: #386100;
            --card-lime: #9cc14f;
            --insight-bg: #e1ecc8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: var(--bg-gray); display: flex; min-height: 100vh; }

        /* --- SIDEBAR --- */
        .sidebar { width: 250px; background-color: var(--sidebar-green); color: white; flex-shrink: 0; display: flex; flex-direction: column; }
        .sidebar-header { background-color: var(--primary-green); padding: 15px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .profile { padding: 20px; display: flex; align-items: center; gap: 10px; }
        .profile img { width: 50px; height: 50px; border-radius: 50%; border: 2px solid white; object-fit: cover; }
        .profile .status { color: #a2ff00; font-size: 11px; display: block; }

        .menu-list { list-style: none; flex-grow: 1; margin-top: 10px; }
        .menu-list li { padding: 12px 25px; display: flex; align-items: center; gap: 15px; cursor: pointer; transition: 0.3s; color: rgba(255,255,255,0.8); }
        .menu-list li:hover { background: rgba(255,255,255,0.1); color: white; }
        .menu-list li.active { background: var(--white); color: var(--sidebar-green); border-radius: 25px 0 0 25px; margin-left: 10px; font-weight: bold; }

        .sidebar-footer { padding: 20px; font-size: 13px; margin-top: auto; }
        .sidebar-footer div { margin-bottom: 8px; cursor: pointer; opacity: 0.8; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 25px; overflow-y: auto; height: 100vh; }
        .page-content { display: none; }
        .page-content.active { display: block; animation: fadeIn 0.3s ease; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .logo { font-size: 40px; color: var(--sidebar-green); font-family: 'Times New Roman', serif; font-weight: bold; }
        .search-container { width: 70%; position: relative; }
        .search-container input { width: 100%; padding: 12px 20px; border-radius: 25px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .search-container i { position: absolute; right: 20px; top: 15px; color: #aaa; }

        /* Shared UI Components */
        .filter-row { display: flex; align-items: center; gap: 10px; margin-bottom: 25px; }
        .date-box { background: white; padding: 8px 15px; border-radius: 10px; font-size: 13px; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .btn-filter { background: white; padding: 8px 15px; border-radius: 10px; font-size: 13px; cursor: pointer; border: none; display: flex; align-items: center; gap: 8px; }
        .btn-filter.dark { background: var(--sidebar-green); color: white; }
        .btn-pill { border-radius: 20px; padding: 8px 20px; border: 1px solid #ccc; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { padding: 20px; border-radius: 15px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .card h2 { font-size: 24px; margin-top: 5px; }
        .bg-1 { background: var(--card-light); }
        .bg-2 { background: var(--card-dark); }
        .bg-3 { background: var(--card-lime); }

        .grid-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .white-box { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .box-title { border-left: 5px solid var(--sidebar-green); padding-left: 10px; margin-bottom: 20px; font-size: 18px; font-weight: bold; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        th { background: #d1e2b3; padding: 12px; border: 1px solid #ddd; text-align: center; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }

        /* Insight Section */
        .insight-grid { display: grid; grid-template-columns: 1fr 1.2fr 0.8fr; gap: 20px; margin-top: 20px; }
        .insight-item { background: var(--insight-bg); padding: 15px; border-radius: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        .notes-box { background: var(--sidebar-green); color: white; padding: 20px; border-radius: 15px; }
        .notes-box ul { padding-left: 15px; font-size: 12px; line-height: 1.6; }

        .stock-chart-container { background-color: #d1e2b3; padding: 20px; border-radius: 20px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"></i> Admin Dashboard</div>
        <div class="profile">
            <img src="https://ui-avatars.com/api/?name=Alodia+Naya&background=random" alt="User">
            <div class="info">
                <strong><span><?= $_SESSION['nama']; ?></span></strong>
                <span class="status">● Online</span>
            </div>
        </div>
        <ul class="menu-list">
            <li id="m-home" class="active" onclick="switchPage('home')"><i class="fas fa-home"></i> Home</li>
            <li id="m-penjualan" onclick="switchPage('penjualan')"><i class="fas fa-chart-line"></i> Penjualan</li>
            <li id="m-barang" onclick="switchPage('barang')"><i class="fas fa-shopping-cart"></i> Barang dan Stock</li>
            <li id="m-pendapatan" onclick="switchPage('pendapatan')"><i class="fas fa-chart-area"></i> Pendapatan</li>
            <li id="m-gudang" onclick="switchPage('gudang')"><i class="fas fa-warehouse"></i> Gudang</li>
            
        </ul>
        <div class="sidebar-footer">
            <div><i class="fas fa-cog"></i><a style="text-decoration: none; color:white;" href="setting.php">Setting</div>
            <div><i class="fas fa-sign-out-alt"></i><a style="text-decoration: none; color:white;" href="logout.php"> Log Out</a></div>
        </div>
    </aside>

    <main class="main-content">
        <header class="header-top"> 
            <img src="assets/logofix.png" alt="Cajupure Logo" style="width:240px; margin:-40px 0px -35px 10px;" class="logo">
            <div class="search-container">
                <input type="text" placeholder="Search...">
                <i class="fas fa-search"></i>
            </div>
        </header>

        <div id="p-home" class="page-content active">
            <div class="filter-row">
                <div class="date-box"><i class="far fa-calendar-alt"></i> Sedang masa pengembangan <i class="fas fa-chevron-down"></i></div>
            </div>
            <section class="stats-grid">
                <div class="card bg-1"><div><p>Jenis Barang Tersedia</p><h2 id="cardProduk">0</h2></div><i class="fas fa-shopping-cart fa-2x"></i></div>
                <div class="card bg-2"><div><p>Barang Terjual</p><h2 id="cardTerjual">0</h2></div><i class="fas fa-shopping-bag fa-2x"></i></div>
                <div class="card bg-3"><div><p>Pendapatan</p><h2 id="cardPendapatan">0</h2></div><i class="fas fa-chart-line fa-2x"></i></div>
            </section>
            <div class="grid-layout">
                <div class="white-box"><h3 class="box-title">Grafik Penjualan</h3><canvas id="homeSalesChart"></canvas></div>
                
                <div class="white-box"><h3 class="box-title">Grafik Pendapatan</h3><canvas id="homeIncomeChart"></canvas></div>
            </div>
        </div>

        <div id="p-penjualan" class="page-content">
            <div class="filter-row">
                <h2 style="flex-grow:1; border-left: 5px solid var(--sidebar-green); padding-left:10px;">Statistik Penjualan</h2>
                <select id="filterTanggal" class="btn-filter">
        <option value="">Semua Bulan</option>
        <option value="2026-05">May 2026</option>
        <option value="2026-04">Apr 2026</option>
    </select>

    <select id="filterProduk" class="btn-filter dark">
        <option value="">Semua Produk</option>
        <option value="Eucalyptus">Eucalyptus</option>
        <option value="Lavender">Lavender</option>
        <option value="TeaTree">Tea Tree</option>
    </select>

    <select id="filterNegara" class="btn-filter dark">
        <option value="">Semua Negara</option>
        <option value="Singapore">Singapore</option>
        <option value="Jepang">Jepang</option>
        <option value="Belanda">Belanda</option>
    </select>
            </div>
            <div class="grid-layout" style="grid-template-columns: 1fr 1.3fr;">
                <div class="white-box"><canvas id="salesBarChart"></canvas></div>
                <div class="white-box" style="padding:0;">
    <div class="table-scroll">
        <table class="table-fixed">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Terjual</th>
                    <th>Pendapatan</th>
                </tr>
            </thead>

            
            <tbody id="tablePenjualan" class="table-body-scroll">
                <!-- data dari JS -->
            </tbody>
        </table>
    </div>
</div>

            </div>
            <div class="insight-grid">
                <div><h3 class="box-title" style="font-size: 16px;">Insight</h3>
                    <div class="insight-item"><span>Trend Penjualan</span><strong>Naik 12%</strong></div>
                    <div class="insight-item"><span>Produk Terlaris</span><strong>Eucalyptus Oil</strong></div>
                    <div class="insight-item"><span>Best Country</span><strong>Belanda</strong></div>
                </div>
                <div class="white-box"><h3 class="box-title" style="font-size: 16px;">Produk Terlaris</h3><canvas id="salesPieChart"></canvas></div>
                <div class="notes-box"><h4>Admin</h4><ul><li>Penjualan meningkat signifikan karena promo April.</li><li>Siapkan stok tambahan untuk Eucalyptus.</li></ul></div>
            </div>
        </div>

        <div id="p-barang" class="page-content">
            <div class="filter-row">
                <h2 style="flex-grow:1; border-left: 5px solid var(--sidebar-green); padding-left:10px;">Barang dan Stock</h2>
                <button class="btn-filter" style="background:var(--primary-green); color:white;" onclick="openModal()">+ Add New Stock</button>
            </div>
            <div class="white-box" style="padding:0; overflow:hidden; margin-bottom:20px;">
                <table>
    <thead>
        <tr>
            <th>No</th>
            <th>Oil</th>
            <th>Stok Tersedia</th>
            <th>Satuan</th>
            <th>Gudang</th>
            <th>Tgl Masuk</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_oil ASC");
while ($row = mysqli_fetch_assoc($query)):

    $status = ($row['stok'] <= 200)
        ? "<span class='text-warning fw-bold'>Hampir Habis</span>"
        : "<span class='text-success fw-bold'>Aman</span>";
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_oil']; ?></td>
    <td><?= number_format($row['stok'],0,',','.'); ?></td>
    <td><?= $row['satuan']; ?></td>
    <td><?= $row['gudang']; ?></td>
    <td><?= date('d M Y', strtotime($row['tanggal_masuk'])); ?></td>
    <td><?= $status; ?></td>
    <td>
        <!-- Button Edit -->
        <button type="button" style="background-color:#4CAF50; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>">
            Edit
        </button>

        <!-- Button Hapus -->
        <button type="button" style="background-color:#f44336; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal<?= $row['id']; ?>">
            Delete
        </button>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="editLabel<?= $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editLabel<?= $row['id']; ?>">Edit Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="edit_barang.php">
        <div class="modal-body">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <div class="mb-3">
                <label>Nama Oil</label>
                <input type="text" name="nama_oil" class="form-control" value="<?= $row['nama_oil']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="<?= $row['satuan']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Gudang</label>
                <input type="text" name="gudang" class="form-control" value="<?= $row['gudang']; ?>" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" style="background-color:#4CAF50; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-success">Simpan</button>
          <button type="button" style="background-color:#808080; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="hapusLabel<?= $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="hapusLabel<?= $row['id']; ?>">Hapus Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="hapus_barang.php">
        <div class="modal-body">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <p>Yakin ingin menghapus <b><?= $row['nama_oil']; ?></b>?</p>
        </div>
        <div class="modal-footer">
          <button type="submit" style="background-color:#f44336; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-danger">Ya, Hapus</button>
          <button type="button" style="background-color:#808080; color:#fff; border:none; border-radius:4px; padding:6px 10px;" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php endwhile; ?>

    </tbody>
</table>

<!-- MODAL ADD STOCK -->
<div id="modalStock" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>

    <h3>Add New Stock</h3>

    <form action="proses_tambah_stok.php" method="POST">
      <label>Nama Oil</label>
      <input type="text" name="nama_oil" required>

      <label>Stok</label>
      <input type="number" name="stok" required>

      <label>Satuan</label>
      <input type="text" name="satuan" value="botol" required>

      <label>Gudang</label>
      <input type="text" name="gudang" required>

      <label>Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" required>

      <button type="submit" class="btn-save">Simpan</button>
    </form>
  </div>
</div>



            </div>
            <div class="grid-layout" style="grid-template-columns: 1.5fr 1fr;">
                <div class="stock-chart-container">
                    <canvas id="chartProduk"></canvas>
                </div>
                <div class="insight-box">
                    <div class="insight-item"><span><i class="fas fa-shopping-cart"></i> Jenis Barang</span><strong>3</strong></div>
                    <div class="insight-item"><span><i class="fas fa-boxes"></i> Total Stok</span><strong>1.256.905</strong></div>
                    <div class="insight-item"><span><i class="fas fa-exclamation-triangle"></i> Hampir Habis</span><strong>-</strong></div>
                    <div class="insight-item"><span><i class="fas fa-times-circle"></i> Habis</span><strong>-</strong></div>
                </div>
            </div>
        </div>

        <div id="p-pendapatan" class="page-content">
            <div class="filter-row">
                <div style="flex-grow:1;"><h2 style="border-left: 5px solid var(--sidebar-green); padding-left:10px;">Pendapatan</h2><small>24 Mei 2026 - 24 Juni 2026</small></div>
                <button class="btn-pill btn-filter dark">All Sales</button>
                <button class="btn-pill btn-filter">Pending</button>
                <button class="btn-pill btn-filter">Completed</button>
            </div>
            <div class="grid-layout" style="grid-template-columns: 1.5fr 1fr; margin-bottom:20px;">
                <div class="white-box"><canvas id="incomeDetailChart"></canvas></div>
                <div>
                    <div class="insight-item" style="background:#a3c18c;"><span>Total Pendapatan</span><strong>Rp 791.000.000</strong></div>
                    <div class="insight-item"><span>Growth dari Bulan Lalu</span><strong>12.8%</strong></div>
                    <div class="insight-item"><span>Best Country</span><strong>Belanda (45.5%)</strong></div>
                </div>
            </div>
            <div class="white-box" style="padding:0; overflow:hidden;">
                <table>
  <thead>
    <tr>
      <th>Tanggal</th>
      <th>Negara</th>
      <th>Produk</th>
      <th>Qty</th>
      <th>Harga</th>
      <th>Total</th>
      <th>Metode</th>
    </tr>
  </thead>
  <tbody id="tablePendapatan">
    <!-- DATA MASUK DI SINI -->
  </tbody>
</table>


            </div>
        </div>

        <div id="p-gudang" class="page-content">
            <div class="filter-row">
                <h2 style="flex-grow:1; border-left: 5px solid var(--sidebar-green); padding-left:10px;">Gudang dan Distribusi</h2>
                <button class="btn-pill btn-filter dark" onclick="loadGudang('Gudang 1')">Gudang 1</button>
                    <button class="btn-pill btn-filter" onclick="loadGudang('Gudang 2')">Gudang 2</button>
                    <button class="btn-pill btn-filter" onclick="loadGudang('Gudang 3')">Gudang 3</button>

                <div style="font-size: 24px; margin-left: 10px; cursor: pointer;"><i class="fas fa-bars"></i></div>
            </div>
            <div class="white-box" style="padding:0; overflow:hidden;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Oil</th>
                            <th>Stok Tersedia</th>
                            <th>Satuan</th>
                            <th>Gudang</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Update</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tableGudang"></tbody>

                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('modalStock');

        if (!modal) {
            console.error('modalStock TIDAK DITEMUKAN');
            return;
        }

        window.openModal = function () {
            modal.style.display = 'block';
        }

        window.closeModal = function () {
            modal.style.display = 'none';
        }

    });


function loadGudang(gudang) {
    fetch(`api_gudang.php?gudang=${encodeURIComponent(gudang)}`)
        .then(res => res.json())
        .then(data => {

            const tbody = document.getElementById('tableGudang');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;">Data kosong</td></tr>`;
                return;
            }

            let no = 1;
            data.forEach(row => {

                let status = row.stok <= 200
                    ? `<span style="color:orange;font-weight:bold;">Hampir Habis</span>`
                    : `<span style="color:green;font-weight:bold;">Aman</span>`;

                tbody.innerHTML += `
                    <tr>
                        <td>${no++}</td>
                        <td>${row.nama_oil}</td>
                        <td>${Number(row.stok).toLocaleString('id-ID')}</td>
                        <td>${row.satuan}</td>
                        <td>${row.gudang}</td>
                        <td>${row.tanggal_masuk}</td>
                        <td>${row.updated_at ?? '-'}</td>
                        <td>${status}</td>
                    </tr>
                `;
            });
        })
        .catch(err => console.error(err));
}

// LOAD DEFAULT
loadGudang('Gudang 1');

        
        function switchPage(p) {
            document.querySelectorAll('.page-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.menu-list li').forEach(el => el.classList.remove('active'));
            document.getElementById('p-' + p).classList.add('active');
            document.getElementById('m-' + p).classList.add('active');
        }

        // --- HOME CHART: SALES (BAR) ---
        fetch('api_penjualan.php')
            .then(res => res.json())
            .then(result => {
                new Chart(document.getElementById('homeSalesChart'), {
                type: 'bar',
                data: {
                    labels: result.labels,
                    datasets: [{
                    label: 'Total Penjualan',
                    data: result.data,
                    backgroundColor: '#84b000',
                    borderRadius: 6
                    }]
                },
                options: {
                    plugins: {
                    legend: { display: false }
                    },
                    scales: {
                    y: { beginAtZero: true }
                    }
                }
                });
            });

        // --- HOME CHART: INCOME (3 LINES FIXED) ---
        fetch('api_pendapatan.php')
  .then(res => res.json())
  .then(result => {
    new Chart(document.getElementById('homeIncomeChart'), {
      type: 'line',
      data: {
        labels: result.labels,
        datasets: [{
          label: 'Pendapatan',
          data: result.data,
          borderColor: '#84b000',
          backgroundColor: 'rgba(132,176,0,0.15)',
          tension: 0.4,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: '#2d5a00'
        }]
      },
      options: {
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => 'Rp ' + value.toLocaleString('id-ID')
            }
          }
        }
      }
    });
  });

        // --- PAGE PENJUALAN CHARTS ---
        fetch('api_penjualan.php')
            .then(res => res.json())
            .then(result => {
                new Chart(document.getElementById('salesBarChart'), {
                type: 'bar',
                data: {
                    labels: result.labels,
                    datasets: [{
                    label: 'Total Penjualan',
                    data: result.data,
                    backgroundColor: '#84b000',
                    borderRadius: 6
                    }]
                },
                options: {
                    plugins: {
                    legend: { display: false }
                    },
                    scales: {
                    y: { beginAtZero: true }
                    }
                }
                });
            });
        new Chart(document.getElementById('salesPieChart'), { type: 'pie', data: { labels: ['Eucalyptus', 'Lavender', 'Tea Tree'], datasets: [{ data: [62.5, 25, 12.5], backgroundColor: ['#84b000', '#a3c18c', '#2d5a00'] }] } });

        // --- PAGE BARANG CHART (HORIZONTAL) ---
        new Chart(document.getElementById('stockBarChart'), { 
            type: 'bar', 
            data: { 
                labels: ['Eucalyptus', 'Lavender', 'Tea Tree'], 
                datasets: [{ 
                    data: [180, 550, 445], 
                    backgroundColor: ['#2d5a00', '#84b000', '#ffffff'], 
                    borderRadius: 5,
                    barThickness: 30
                }] 
            },
            options: { 
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { usePointStyle: true, pointStyle: 'circle' }
                    }
                },
                scales: {
                    x: { beginAtZero: true, max: 600, grid: { display: false } },
                    y: { grid: { display: false } }
                }
            } 
        });

        // --- PAGE PENDAPATAN CHART ---
    fetch('api_pendapatan.php')
  .then(res => res.json())
  .then(result => {
    new Chart(document.getElementById('incomeDetailChart'), {
      type: 'line',
      data: {
        labels: result.labels,
        datasets: [{
          label: 'Pendapatan',
          data: result.data,
          borderColor: '#84b000',
          backgroundColor: 'rgba(132,176,0,0.15)',
          tension: 0.4,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: '#2d5a00'
        }]
      },
      options: {
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => 'Rp ' + value.toLocaleString('id-ID')
            }
          }
        }
      }
    });
  });

  function loadTable() {
    const tanggal = document.getElementById('filterTanggal').value;
    const produk  = document.getElementById('filterProduk').value;
    const negara  = document.getElementById('filterNegara').value;

    fetch(`api_penjualan_table.php?tanggal=${tanggal}&produk=${produk}&negara=${negara}`)
        .then(res => res.json())
        .then(rows => {
            const tbody = document.getElementById('tablePenjualan');
            tbody.innerHTML = '';

            if (rows.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" style="text-align:center; padding:20px;">
                            Data tidak ditemukan
                        </td>
                    </tr>`;
                return;
            }

            rows.forEach(r => {
                tbody.innerHTML += `
                    <tr>
                        <td>${r.tanggal}</td>
                        <td>${r.terjual}</td>
                        <td>${r.pendapatan}</td>
                    </tr>
                `;
            });
        });
}

// event dropdown
document.getElementById('filterTanggal').addEventListener('change', loadTable);
document.getElementById('filterProduk').addEventListener('change', loadTable);
document.getElementById('filterNegara').addEventListener('change', loadTable);

// load awal
loadTable();


fetch('api_summary.php')
  .then(response => response.json())
  .then(data => {

    // CARD
    document.getElementById('cardProduk').innerText = data.total_produk;
    document.getElementById('cardTerjual').innerText =
      data.barang_terjual.toLocaleString('id-ID');
    document.getElementById('cardPendapatan').innerText =
      'Rp ' + data.pendapatan.toLocaleString('id-ID');

    // GRAFIK
    const ctx = document.getElementById('chartProduk').getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: data.produk,
        datasets: [{
          label: 'Total Qty',
          backgroundColor: ['#2d5a00', '#84b000', '#ffffff'],
          data: data.qty,
          borderRadius: 10
        }]
      },
      options: {
        indexAxis: 'y',
        scales: {
          x: { beginAtZero: true, max: 2000  }
          
        }
      }
    });

  })
  .catch(err => console.error(err));


  fetch('api_pendapatan_table.php')
  .then(res => res.json())
  .then(rows => {

    const tbody = document.getElementById('tablePendapatan');
    tbody.innerHTML = '';

    rows.forEach(row => {
      tbody.innerHTML += `
        <tr>
          <td>${row.tanggal}</td>
          <td>${row.negara}</td>
          <td>${row.produk}</td>
          <td>${row.qty}</td>
          <td>Rp ${Number(row.harga_satuan).toLocaleString('id-ID')}</td>
          <td>Rp ${Number(row.total).toLocaleString('id-ID')}</td>
          <td>${row.metode}</td>
        </tr>
      `;
    });

  })
  .catch(err => console.error(err));

    </script>
</body>
</html>