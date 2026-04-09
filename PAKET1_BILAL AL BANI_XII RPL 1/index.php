<?php
session_start();
// Koneksi Database
$conn = mysqli_connect("localhost", "root", "", "peminjaman_alat");
if (!$conn) { die("Koneksi gagal!"); }
function tulis_log($conn, $id_u, $pesan) {
    $pesan_aman = mysqli_real_escape_string($conn, $pesan);
    mysqli_query($conn, "INSERT INTO log_aktivitas (id_user, kejadian) VALUES ('$id_u', '$pesan_aman')");
}
// --- LOGIKA AUTH ---
if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = md5($_POST['password']);
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($q) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($q);
        header("Location:index.php"); exit;
    } else { $error = "Username atau Password salah!"; }
}
if (isset($_GET['logout'])) { session_destroy(); header("Location:index.php"); exit; }

if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    $menu = isset($_GET['menu']) ? $_GET['menu'] : 'dashboard';
    $uid = $_SESSION['user']['id_user'];

    if ($role == 'admin') {
        // CRUD USER
        if (isset($_POST['tambah_user'])) {
            $pass = md5($_POST['password']);
            mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$_POST[username]', '$pass', '$_POST[role]')");
            tulis_log($conn, $uid, "Menambahkan user baru: $_POST[username]");
            header("Location:?menu=user"); exit;
        }
        if (isset($_GET['hapus_user'])) {
            mysqli_query($conn, "DELETE FROM users WHERE id_user='$_GET[hapus_user]'");
            tulis_log($conn, $uid, "Menghapus user ID: $_GET[hapus_user]");
            header("Location:?menu=user"); exit;
        }

        // CRUD KATEGORI
        if (isset($_POST['tambah_kategori'])) {
            mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$_POST[nama_kategori]')");
            tulis_log($conn, $uid, "Menambahkan kategori: $_POST[nama_kategori]");
            header("Location:?menu=kategori"); exit;
        }
        if (isset($_GET['hapus_kategori'])) {
            mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$_GET[hapus_kategori]'");
            tulis_log($conn, $uid, "Menghapus kategori ID: $_GET[hapus_kategori]");
            header("Location:?menu=kategori"); exit;
        }

        // CRUD ALAT
if (isset($_POST['tambah_alat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kat  = $_POST['id_kategori'];
    $stok = $_POST['stok'];
    
    // Logika Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    $path = "img/" . $foto;

    if (move_uploaded_file($tmp, $path)) {
        mysqli_query($conn, "INSERT INTO alat (nama_alat, id_kategori, stok, foto) VALUES ('$nama', '$kat', '$stok', '$foto')");
    } else {
        // Jika gagal upload, pakai default
        mysqli_query($conn, "INSERT INTO alat (nama_alat, id_kategori, stok, foto) VALUES ('$nama', '$kat', '$stok', 'default.jpg')");
    }
    
    tulis_log($conn, $uid, "Menambahkan alat: $nama");
    header("Location:?menu=alat"); exit;
    
}
if (isset($_POST['simpan_edit'])) {
    $id_a = $_POST['id_alat'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $stok = $_POST['stok'];
    
    // Jika user upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name']; // Nama file unik
        $tmp  = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "img/" . $foto);
        
        // Update data beserta fotonya
        mysqli_query($conn, "UPDATE alat SET nama_alat='$nama', stok='$stok', foto='$foto' WHERE id_alat='$id_a'");
    } else {
        // Update data saja tanpa ganti foto
        mysqli_query($conn, "UPDATE alat SET nama_alat='$nama', stok='$stok' WHERE id_alat='$id_a'");
    }
    
    tulis_log($conn, $uid, "Mengedit alat ID: $id_a");
    header("Location:?menu=alat"); exit;
}
// --- END: KODE BARU (SIMPAN EDIT) ---

if (isset($_GET['hapus_alat'])) {
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$_GET[hapus_alat]'");
    tulis_log($conn, $uid, "Menghapus alat ID: $_GET[hapus_alat]");
    header("Location:?menu=alat"); exit;
}
        if (isset($_GET['hapus_alat'])) {
            mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$_GET[hapus_alat]'");
            tulis_log($conn, $uid, "Menghapus alat ID: $_GET[hapus_alat]");
            header("Location:?menu=alat"); exit;
        }
    }

    // 1. Ajukan Pinjam (Peminjam)
    if (isset($_POST['ajukan_pinjam'])) {
        mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, tgl_pinjam, tgl_kembali, status) 
                            VALUES('$uid', '$_POST[id_alat]', CURDATE(), '$_POST[tgl_kembali_rencana]', 'pending')");
        header("Location:?menu=status_pinjam"); exit;
    }
     if ($role == 'admin') {
        // CRUD USER
        if (isset($_POST['tambah_user'])) {
            $pass = md5($_POST['password']);
            mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$_POST[username]', '$pass', '$_POST[role]')");
            tulis_log($conn, $uid, "Menambahkan user baru: $_POST[username]");
            header("Location:?menu=user"); exit;
        }
        if (isset($_GET['hapus_user'])) {
            mysqli_query($conn, "DELETE FROM users WHERE id_user='$_GET[hapus_user]'");
            tulis_log($conn, $uid, "Menghapus user ID: $_GET[hapus_user]");
            header("Location:?menu=user"); exit;
        }

        // CRUD KATEGORI
        if (isset($_POST['tambah_kategori'])) {
            mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$_POST[nama_kategori]')");
            tulis_log($conn, $uid, "Menambahkan kategori: $_POST[nama_kategori]");
            header("Location:?menu=kategori"); exit;
        }
        if (isset($_GET['hapus_kategori'])) {
            mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$_GET[hapus_kategori]'");
            tulis_log($conn, $uid, "Menghapus kategori ID: $_GET[hapus_kategori]");
            header("Location:?menu=kategori"); exit;
        }

        // CRUD ALAT
        // CRUD ALAT (Gunakan yang ini saja)
if (isset($_POST['tambah_alat'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_alat']);
    $kat  = $_POST['id_kategori'];
    $stok = $_POST['stok'];
    
    // Logika Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    
    // Beri nama unik agar tidak bentrok
    $nama_foto_baru = time() . "_" . $foto;
    $path = "img/" . $nama_foto_baru;

    if (move_uploaded_file($tmp, $path)) {
        mysqli_query($conn, "INSERT INTO alat (nama_alat, id_kategori, stok, foto) VALUES ('$nama', '$kat', '$stok', '$nama_foto_baru')");
    } else {
        mysqli_query($conn, "INSERT INTO alat (nama_alat, id_kategori, stok, foto) VALUES ('$nama', '$kat', '$stok', 'default.jpg')");
    }
    
    tulis_log($conn, $uid, "Menambahkan alat: $nama");
    header("Location:?menu=alat"); exit;
}
        if (isset($_GET['hapus_alat'])) {
            mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$_GET[hapus_alat]'");
            tulis_log($conn, $uid, "Menghapus alat ID: $_GET[hapus_alat]");
            header("Location:?menu=alat"); exit;
        }
    }

    // 2. Setujui/Tolak (Petugas)
    if (isset($_GET['setujui'])) {
        $id_p = $_GET['setujui'];
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_alat FROM peminjaman WHERE id_pinjam='$id_p'"));
        mysqli_query($conn, "UPDATE peminjaman SET status='disetujui' WHERE id_pinjam='$id_p'");
        mysqli_query($conn, "UPDATE alat SET stok = stok - 1 WHERE id_alat='".$data['id_alat']."'");
        header("Location:?menu=verifikasi"); exit;
    }
    if (isset($_GET['tolak'])) {
        mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id_pinjam='$_GET[tolak]'");
        header("Location:?menu=verifikasi"); exit;
    }

    // 3. Proses Pengembalian (Peminjam) -> Masuk ke Laporan & Update Stok
    if (isset($_GET['proses_kembali'])) {
        $id_p = $_GET['proses_kembali'];
        $q = mysqli_query($conn, "SELECT id_alat, DATEDIFF(CURDATE(), tgl_kembali) AS telat FROM peminjaman WHERE id_pinjam='$id_p'");
        $d = mysqli_fetch_assoc($q);
        
        $denda = ($d['telat'] > 0) ? $d['telat'] * 5000 : 0;
        
        mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan', denda='$denda' WHERE id_pinjam='$id_p'");
        mysqli_query($conn, "UPDATE alat SET stok = stok + 1 WHERE id_alat='".$d['id_alat']."'");
        header("Location:?menu=status_pinjam"); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EquipFlow | UKK 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
<style>
    :root { 
        /* Palet Blackpink */
        --primary: #ff2d75; /* Pink Neon */
        --primary-dark: #bc1c55; 
        --dark-bg: #0a0a0a; /* Hitam Latar */
        --dark-card: #141414; /* Hitam Kartu */
        --border-color: #27272a;
        
        /* Warna Font */
        --text-main: #ffffff; /* Putih bersih untuk teks utama */
        --text-muted: #a1a1aa; /* Abu-abu untuk teks sekunder */
        --text-on-pink: #ffffff; /* Teks di atas tombol pink */
        
        /* Khusus Equip Flow */
        --equip-flow-color: #ff2d75; 
        /* Mengubah lingkaran background icon dari biru menjadi pink */
.bg-primary.rounded-circle {
    background-color: var(--primary) !important;
    box-shadow: 0 0 20px rgba(255, 45, 117, 0.4) !important;
}

/* Memastikan icon petir di dalamnya tetap putih */
.bg-primary i {
    color: white !important;
}
    }

    body { 
        font-family: 'Inter', sans-serif; 
        background-color: var(--dark-bg); 
        color: var(--text-main); /* Memastikan font utama putih/terang */
    }

    /* --- LOGIN PAGE STYLE --- */
    .login-wrapper {
        background: linear-gradient(135deg, #000000 0%, #330c1a 50%, #ff2d75 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        background: rgba(20, 20, 20, 0.95); /* Sedikit lebih pekat agar solid */
        backdrop-filter: blur(15px);
        border-radius: 24px;
        border: 1px solid var(--primary);
        box-shadow: 0 0 30px rgba(255, 45, 117, 0.2);
        padding: 40px;
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    /* Memperbaiki Header EquipFlow */
    .login-card h2 {
        color: #ffffff !important;
        font-weight: 800;
        margin-bottom: 5px;
    }

    /* Memperbaiki teks "Silahkan masuk ke akun Anda" */
    .login-card p, .login-card .text-muted {
        color: #a1a1aa !important; /* Abu-abu terang agar terbaca */
        margin-bottom: 25px;
    }

    /* SOLUSI UTAMA: Warna Label Username & Password */
    .login-card label {
        color: #ffffff !important; /* Putih terang agar kontras */
        display: block;
        text-align: left;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 1px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    /* Mengubah Ikon Biru jadi Pink Blackpink */
    /* Ganti '.logo-icon' dengan class yang kamu pakai untuk lingkaran biru itu */
    .login-card i, .login-card .icon-placeholder, .blue-circle-icon {
        background-color: var(--primary) !important;
        color: white !important;
    }

    /* Opsional: Biar inputannya nggak terlalu polos putih */
    .login-card .form-control {
        background: #f8fafc;
        border: 2px solid transparent;
        transition: 0.3s;
    }

    .login-card .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 10px rgba(255, 45, 117, 0.2);
    }
    /* --- SIDEBAR STYLE --- */
    .sidebar { 
        width: 280px; 
        height: 100vh; 
        position: fixed; 
        background: #000000; 
        color: white;
        padding: 30px 20px;
        border-right: 1px solid var(--border-color);
    }

    /* EQUIP FLOW BRAND STYLE */
    .equip-flow {
        color: var(--equip-flow-color);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        background: linear-gradient(to right, #ff2d75, #ff85b2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sidebar .nav-link { 
        color: var(--text-muted); 
        padding: 14px 20px; 
        border-radius: 12px; 
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }

    .sidebar .nav-link:hover { 
        background: rgba(255, 45, 117, 0.1);
        color: var(--primary);
    }

    .sidebar .nav-link.active { 
        background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%); 
        color: var(--text-on-pink) !important; 
        font-weight: 600;
        box-shadow: 0 10px 15px -3px rgba(255, 45, 117, 0.3);
    }

    /* --- MAIN CONTENT --- */
    .main { 
        margin-left: 280px; 
        padding: 40px 50px; 
    }

    /* --- CARD & TABLE STYLE --- */
    .card-stat { 
        background: var(--dark-card); 
        border-radius: 20px; 
        border: 1px solid var(--border-color); 
        padding: 25px;
        transition: 0.3s;
    }
    
    .card-stat:hover {
        border-color: var(--primary);
    }

    /* KODE BARU */
.card-stat .text-muted { 
    color: #ffffff !important; /* Memaksa tulisan judul (Total Stok, dll) jadi putih */
    opacity: 0.8; 
}
.card-stat h2 { 
    color: #ffffff !important; /* Memaksa angka menjadi putih terang */
    font-weight: 800;
}
    .table {
        background: var(--dark-card);
        border-radius: 15px;
        overflow: hidden;
        color: var(--text-main);
        border: 1px solid var(--border-color);
    }

    .table thead th {
        background: #1a1a1a;
        border-bottom: 2px solid var(--border-color);
        color: var(--primary); /* Header tabel pink agar kontras */
        padding: 15px 20px;
    }

    .table tbody td {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-muted); /* Data tabel sedikit lebih redup agar nyaman di mata */
    }

    /* --- BUTTONS --- */
    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border: none;
        color: var(--text-on-pink);
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(255, 45, 117, 0.3);
    }
    .card-img-top, .img-katalog { 
    width: 100%;
    height: 200px; /* Sesuaikan dengan tinggi yang kamu mau */
    object-fit: contain; /* INI KUNCINYA: Gambar akan mengecil agar muat semua */
    background-color: #1a1a1a; /* Tambahkan background gelap agar sisa ruang tidak putih mencolok */
    padding: 10px; /* Memberi ruang napas agar gambar tidak menempel ke pinggir */
}

    @media print { 
        .sidebar, .btn, .no-print { display: none !important; } 
        .main { margin-left: 0; padding: 0; } 
    }
</style>
</head>
<body>

<?php if (!isset($_SESSION['user'])): ?>
    <div class="login-wrapper"> <div class="login-card"> <div class="text-center mb-4">
        <div class="logo-container"></div>
                <div class="bg-primary d-inline-block p-3 rounded-circle mb-3 shadow">
                    <i class="fas fa-bolt text-white fa-2x"></i>
                </div>
                <h4 class="fw-bold">EquipFlow</h4>
                <p class="text-muted small">Silahkan masuk ke akun Anda</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2 small text-center mb-3">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1">USERNAME</label>
                    <input name="username" class="form-control bg-light border-0" style="padding: 12px;" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                    <input type="password" name="password" class="form-control bg-light border-0" style="padding: 12px;" required>
                </div>
                <button name="login" class="btn btn-primary w-100 py-3 shadow">MASUK KE DASHBOARD</button>
            </form>
        </div>
    </div>
<?php else: ?>

    <div class="sidebar">
        <h4 class="fw-bold text-primary mb-5"><i class="fas fa-bolt"></i> EquipFlow</h4>
<nav class="nav flex-column">
    <a href="index.php" class="nav-link <?= $menu=='dashboard'?'active':'' ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
    
    <?php if($role=='admin'): ?>
        <a href="?menu=user" class="nav-link <?= $menu=='user'?'active':'' ?>"><i class="fas fa-users me-2"></i> CRUD User</a>
        <a href="?menu=alat" class="nav-link <?= $menu=='alat'?'active':'' ?>"><i class="fas fa-toolbox me-2"></i> CRUD Alat</a>
        <a href="?menu=kategori" class="nav-link <?= $menu=='kategori'?'active':'' ?>"><i class="fas fa-tags me-2"></i> CRUD Kategori</a>
        <a href="?menu=log" class="nav-link <?= $menu=='log'?'active':'' ?>"><i class="fas fa-history me-2"></i> Log Aktivitas</a>
    
    <?php elseif($role=='petugas'): ?>
        <a href="?menu=verifikasi" class="nav-link <?= $menu=='verifikasi'?'active':'' ?>"><i class="fas fa-check-circle me-2"></i> Verifikasi</a>
        <a href="?menu=laporan" class="nav-link <?= $menu=='laporan'?'active':'' ?>"><i class="fas fa-file-alt me-2"></i> Cetak Laporan</a>
    
    <?php elseif($role=='peminjam'): ?>
        <a href="?menu=katalog" class="nav-link <?= $menu=='katalog'?'active':'' ?>"><i class="fas fa-box me-2"></i> Katalog Alat</a>
        <a href="?menu=status_pinjam" class="nav-link <?= $menu=='status_pinjam'?'active':'' ?>"><i class="fas fa-history me-2"></i> Pinjaman Saya</a>
    <?php endif; ?>
    
    <a href="?logout" class="nav-link text-danger mt-5"><i class="fas fa-power-off me-2"></i> Logout</a>
</nav>
    </div>

    <div class="main">
        <?php if($menu=='dashboard'): 
            $s1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as t FROM alat"))['t'] ?? 0;
            $s2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM peminjaman WHERE status='disetujui'"))['t'];
            $s3 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as t FROM peminjaman WHERE id_user='$uid'"))['t'] ?? 0;
        ?>
            <h3 class="fw-bold mb-4">Dashboard</h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-stat p-4">
                        <div class="text-muted small fw-bold">TOTAL STOK ALAT</div>
                        <h2 class="fw-bold m-0"><?= $s1 ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stat p-4">
                        <div class="text-muted small fw-bold">ALAT SEDANG DIPINJAM</div>
                        <h2 class="fw-bold m-0 text-warning"><?= $s2 ?></h2>
                    </div>
                </div>
            </div>
           <?php elseif($menu=='user' && $role=='admin'): ?>
            <div class="d-flex justify-content-between mb-4"><h4>Manajemen User</h4><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mUser">+ Tambah User</button></div>
            <table class="table card card-stat">
                <thead><tr><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php $q=mysqli_query($conn,"SELECT * FROM users"); while($u=mysqli_fetch_array($q)): ?>
                    <tr><td><?= $u['username'] ?></td><td><?= strtoupper($u['role']) ?></td><td><a href="?menu=user&hapus_user=<?= $u['id_user'] ?>" class="text-danger" onclick="return confirm('Hapus?')"><i class="fa fa-trash"></i></a></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php elseif($menu=='kategori' && $role=='admin'): ?>
            <div class="d-flex justify-content-between mb-4"><h4>Manajemen Kategori</h4><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mKat">+ Tambah Kategori</button></div>
            <table class="table card card-stat">
                <thead><tr><th>Nama Kategori</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php $q=mysqli_query($conn,"SELECT * FROM kategori"); while($k=mysqli_fetch_array($q)): ?>
                    <tr><td><?= $k['nama_kategori'] ?></td><td><a href="?menu=kategori&hapus_kategori=<?= $k['id_kategori'] ?>" class="text-danger"><i class="fa fa-trash"></i></a></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

       <?php elseif($menu=='alat' && $role=='admin'): ?>
    <div class="d-flex justify-content-between mb-4">
        <h4>Manajemen Alat</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#mAlat">+ Tambah Alat</button>
    </div>
    <table class="table card card-stat">
        <thead>
            <tr>

                <th style="width: 50%;">Nama Alat</th>
                <th style="width: 80%;">Stok</th>
                <th style="width: 60%;" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $q=mysqli_query($conn,"SELECT * FROM alat"); while($a=mysqli_fetch_array($q)): ?>
            <tr class="align-middle">
                <td>
                    <img src="img/<?= $a['foto'] ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--primary);">
                </td>
                <td><?= $a['nama_alat'] ?></td>
                <td><?= $a['stok'] ?></td>
                <td>
                    <a href="?menu=alat&hapus_alat=<?= $a['id_alat'] ?>" class="text-danger" onclick="return confirm('Hapus alat ini?')">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

        <?php elseif($menu=='log' && $role=='admin'): ?>
            <h4 class="mb-4">Log Aktivitas Sistem</h4>
            <table class="table card card-stat">
                <thead><tr>
                    <th>Waktu</th>   <th>User</th><th>Kejadian</th></tr></thead>
                <tbody>
                    <?php $q=mysqli_query($conn,"SELECT * FROM log_aktivitas JOIN users USING(id_user) ORDER BY id_log DESC"); 
                    while($l=mysqli_fetch_array($q)): ?>
                    <tr><td><?= $l['waktu'] ?></td><td><b><?= $l['username'] ?></b></td><td><?= $l['kejadian'] ?></td></tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php elseif($role=='petugas' && $menu=='verifikasi'): ?>
            <div class="card border-0 shadow-sm p-0 overflow-hidden">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php $q=mysqli_query($conn,"SELECT * FROM peminjaman JOIN users USING(id_user) JOIN alat USING(id_alat) WHERE status='pending'"); 
                        while($p=mysqli_fetch_array($q)): ?>
                        <tr>
                            <td><?= $p['username'] ?></td><td><?= $p['nama_alat'] ?></td>
                            <td><?= $p['tgl_pinjam'] ?></td><td class="text-danger"><?= $p['tgl_kembali'] ?></td>
                            <td class="text-center">
                                <a href="?menu=verifikasi&setujui=<?= $p['id_pinjam'] ?>" class="btn btn-success btn-sm">Setujui</a>
                                <a href="?menu=verifikasi&tolak=<?= $p['id_pinjam'] ?>" class="btn btn-danger btn-sm">Tolak</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif($role=='petugas' && $menu=='laporan'): ?>
            <div class="d-flex justify-content-between mb-4">
                <h4 class="fw-bold">Laporan Riwayat Peminjaman</h4>
                <button onclick="window.print()" class="btn btn-dark"><i class="fas fa-print me-2"></i> Cetak</button>
            </div>
            <div class="card border-0 shadow-sm p-0 overflow-hidden">
                <table class="table mb-0">
                    <thead class="table-dark">
                        <tr><th>ID</th><th>User</th><th>Alat</th><th>Status</th><th>Denda</th></tr>
                    </thead>
                    <tbody>
                        <?php $q=mysqli_query($conn,"SELECT * FROM peminjaman JOIN users USING(id_user) JOIN alat USING(id_alat) ORDER BY id_pinjam DESC"); 
                        while($p=mysqli_fetch_array($q)): ?>
                        <tr>
                            <td>#<?= $p['id_pinjam'] ?></td><td><?= $p['username'] ?></td><td><?= $p['nama_alat'] ?></td>
                            <td>
                                <span class="badge <?= $p['status']=='dikembalikan'?'bg-success':'bg-warning' ?>">
                                    <?= strtoupper($p['status']) ?>
                                </span>
                            </td>
                            <td class="fw-bold">Rp <?= number_format($p['denda'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif($role=='peminjam' && $menu=='status_pinjam'): ?>
            <div class="card border-0 shadow-sm p-0 overflow-hidden">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Alat</th><th>Batas Kembali</th><th>Denda Berjalan</th><th>Status</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q=mysqli_query($conn,"SELECT *, DATEDIFF(CURDATE(), tgl_kembali) as selisih FROM peminjaman JOIN alat USING(id_alat) WHERE id_user='$uid' ORDER BY id_pinjam DESC"); 
                        while($p=mysqli_fetch_array($q)): 
                            $telat = ($p['status'] == 'disetujui' && $p['selisih'] > 0) ? $p['selisih'] * 5000 : 0;
                        ?>
                        <tr>
                            <td class="fw-bold"><?= $p['nama_alat'] ?></td>
                            <td><?= $p['tgl_kembali'] ?></td>
                            <td class="text-danger fw-bold">Rp <?= number_format($p['status']=='dikembalikan' ? $p['denda'] : $telat, 0, ',', '.') ?></td>
                            <td><span class="badge bg-secondary"><?= strtoupper($p['status']) ?></span></td>
                            <td class="text-center">
                                <?php if($p['status']=='disetujui'): ?>
                                    <a href="?menu=status_pinjam&proses_kembali=<?= $p['id_pinjam'] ?>" class="btn btn-primary btn-sm" onclick="return confirm('Kembalikan alat?')">Kembalikan Sekarang</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif($role=='peminjam' && $menu=='katalog'): ?>
    <div class="row g-4">
        <?php 
        $q = mysqli_query($conn, "SELECT * FROM alat"); 
        while($a = mysqli_fetch_array($q)): 
            // Cek jika foto kosong, gunakan gambar default
            $gambar = !empty($a['foto']) ? $a['foto'] : 'default.jpg';
        ?>
        <div class="col-md-4">
            <div class="card card-stat p-0 overflow-hidden"> <div style="height: 200px; overflow: hidden; background: #222;">
                    <img src="img/<?= $gambar ?>" class="card-img-top" alt="<?= $a['nama_alat'] ?>" 
                         style="width: 100%; height: 100%; object-fit: cover; opacity: 0.8;">
                </div>
                
                <div class="p-4">
                    <h5 class="fw-bold mb-1"><?= $a['nama_alat'] ?></h5>
                    <p class="text-muted small mb-3">Stok: <span class="text-white"><?= $a['stok'] ?> Unit</span></p>
                    
                    <button class="btn btn-primary w-100 py-2" 
                            data-bs-toggle="modal" 
                            data-bs-target="#m<?= $a['id_alat'] ?>" 
                            <?= $a['stok'] <= 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-shopping-cart me-2"></i> Pinjam Alat
                    </button>
                </div>
            </div>
        </div>

        <div class="modal fade" id="m<?= $a['id_alat'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-4 bg-dark border-primary">
                    <h5 class="fw-bold mb-3 text-white">Form Peminjaman</h5>
                    <form method="post">
                        <input type="hidden" name="id_alat" value="<?= $a['id_alat'] ?>">
                        <div class="mb-4">
                            <label class="small fw-bold text-muted">Kapan Akan Dikembalikan?</label>
                            <input type="date" name="tgl_kembali_rencana" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <button name="ajukan_pinjam" class="btn btn-primary w-100 py-2">Kirim Pengajuan</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>
    </div>

</div> <div class="modal fade" id="mUser" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">
                <h5 class="fw-bold mb-3">Tambah User Baru</h5>
                <form method="post">
                    <div class="mb-2"><label class="small fw-bold">USERNAME</label><input name="username" class="form-control" required></div>
                    <div class="mb-2"><label class="small fw-bold">PASSWORD</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-3"><label class="small fw-bold">ROLE</label>
                        <select name="role" class="form-select">
                            <option value="peminjam">Peminjam</option>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button name="tambah_user" class="btn btn-primary w-100">Simpan User</button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mKat" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">
                <h5 class="fw-bold mb-3">Tambah Kategori</h5>
                <form method="post">
                    <div class="mb-3"><label class="small fw-bold">NAMA KATEGORI</label><input name="nama_kategori" class="form-control" required></div>
                    <button name="tambah_kategori" class="btn btn-primary w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

  <div class="modal fade" id="mAlat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 bg-dark text-white border-primary">
            <h5 class="fw-bold mb-3">Tambah Alat Baru</h5>
            <form method="post" enctype="multipart/form-data"> <div class="mb-2">
                    <label class="small fw-bold">NAMA ALAT</label>
                    <input name="nama_alat" class="form-control bg-secondary text-white border-0" required>
                </div>
                <div class="mb-2">
                    <label class="small fw-bold">KATEGORI</label>
                    <select name="id_kategori" class="form-select bg-secondary text-white border-0">
                        <?php $qk = mysqli_query($conn, "SELECT * FROM kategori"); 
                              while($k = mysqli_fetch_assoc($qk)): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="small fw-bold">STOK</label>
                    <input type="number" name="stok" class="form-control bg-secondary text-white border-0" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">FOTO ALAT</label>
                    <input type="file" name="foto" class="form-control bg-secondary text-white border-0">
                </div>
                <button name="tambah_alat" class="btn btn-primary w-100">Simpan Alat</button>
            </form>
        </div>
    </div>
</div>

<?php endif; ?> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>