<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
 
<?php
// ============================================================
//  FUNGSI HELPER
// ============================================================
 
/**
 * Sanitasi input dari user
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
 
/**
 * Hitung umur dari tanggal lahir (return int tahun)
 */
function hitung_umur($tanggal_lahir) {
    $tgl_lahir = new DateTime($tanggal_lahir);
    $sekarang  = new DateTime();
    $umur      = $sekarang->diff($tgl_lahir)->y;
    return $umur;
}
 
// ============================================================
//  VARIABEL AWAL
// ============================================================
$errors  = [];
$success = false;
 
// Keep value — semua diinisialisasi kosong dulu
$nama         = '';
$email        = '';
$telepon      = '';
$alamat       = '';
$jenis_kelamin = '';
$tanggal_lahir = '';
$pekerjaan    = '';
 
// ============================================================
//  PROSES FORM SAAT DI-SUBMIT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    // --- Ambil & sanitasi data ---
    $nama          = sanitize_input($_POST['nama']          ?? '');
    $email         = sanitize_input($_POST['email']         ?? '');
    $telepon       = sanitize_input($_POST['telepon']       ?? '');
    $alamat        = sanitize_input($_POST['alamat']        ?? '');
    $jenis_kelamin = sanitize_input($_POST['jenis_kelamin'] ?? '');
    $tanggal_lahir = sanitize_input($_POST['tanggal_lahir'] ?? '');
    $pekerjaan     = sanitize_input($_POST['pekerjaan']     ?? '');
 
    // --------------------------------------------------------
    //  VALIDASI — 1. Nama Lengkap
    // --------------------------------------------------------
    if (empty($nama)) {
        $errors['nama'] = "Nama lengkap wajib diisi.";
    } elseif (strlen($nama) < 3) {
        $errors['nama'] = "Nama minimal 3 karakter.";
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 2. Email
    // --------------------------------------------------------
    if (empty($email)) {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid. Contoh: nama@email.com";
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 3. Telepon
    //  Format: 08xxxxxxxxxx (10–13 digit total)
    // --------------------------------------------------------
    if (empty($telepon)) {
        $errors['telepon'] = "Nomor telepon wajib diisi.";
    } elseif (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        $errors['telepon'] = "Format telepon tidak valid. Gunakan format 08xxxxxxxxxx (10–13 digit).";
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 4. Alamat
    // --------------------------------------------------------
    if (empty($alamat)) {
        $errors['alamat'] = "Alamat wajib diisi.";
    } elseif (strlen($alamat) < 10) {
        $errors['alamat'] = "Alamat minimal 10 karakter.";
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 5. Jenis Kelamin
    // --------------------------------------------------------
    $valid_jk = ['Laki-laki', 'Perempuan'];
    if (empty($jenis_kelamin)) {
        $errors['jenis_kelamin'] = "Jenis kelamin wajib dipilih.";
    } elseif (!in_array($jenis_kelamin, $valid_jk)) {
        $errors['jenis_kelamin'] = "Pilihan jenis kelamin tidak valid.";
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 6. Tanggal Lahir (umur min 10 tahun)
    // --------------------------------------------------------
    if (empty($tanggal_lahir)) {
        $errors['tanggal_lahir'] = "Tanggal lahir wajib diisi.";
    } else {
        // Cek apakah format tanggal valid
        $tgl_check = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
        if (!$tgl_check || $tgl_check->format('Y-m-d') !== $tanggal_lahir) {
            $errors['tanggal_lahir'] = "Format tanggal lahir tidak valid.";
        } else {
            $umur = hitung_umur($tanggal_lahir);
            if ($umur < 10) {
                $errors['tanggal_lahir'] = "Umur minimal 10 tahun untuk mendaftar. Umur Anda saat ini: {$umur} tahun.";
            }
        }
    }
 
    // --------------------------------------------------------
    //  VALIDASI — 7. Pekerjaan
    // --------------------------------------------------------
    $valid_pekerjaan = ['Pelajar', 'Mahasiswa', 'Pegawai', 'Lainnya'];
    if (empty($pekerjaan)) {
        $errors['pekerjaan'] = "Pekerjaan wajib dipilih.";
    } elseif (!in_array($pekerjaan, $valid_pekerjaan)) {
        $errors['pekerjaan'] = "Pilihan pekerjaan tidak valid.";
    }
 
    // --------------------------------------------------------
    //  JIKA SEMUA VALID → set success = true
    // --------------------------------------------------------
    if (count($errors) === 0) {
        $success = true;
    }
}
 
// Hitung umur untuk ditampilkan di success card
$umur_display = '';
if ($success && !empty($tanggal_lahir)) {
    $umur_display = hitung_umur($tanggal_lahir);
}
?>
 
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
 
            <!-- ================================================
                 HEADER
            ================================================ -->
            <div class="text-center mb-4">
                <i class="bi bi-person-badge fs-1 text-primary"></i>
                <h2 class="fw-bold mt-2">Registrasi Anggota Perpustakaan</h2>
                <p class="text-muted">Isi data diri Anda dengan benar untuk mendaftar sebagai anggota.</p>
            </div>
 
            <!-- ================================================
                 SUCCESS CARD — tampil jika data valid
            ================================================ -->
            <?php if ($success): ?>
            <div class="card border-success mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-check-circle-fill"></i>
                        Registrasi Berhasil!
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Berikut adalah data anggota yang berhasil didaftarkan:</p>
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th width="180" class="table-light">Nama Lengkap</th>
                                <td><?php echo $nama; ?></td>
                            </tr>
                            <tr>
                                <th class="table-light">Email</th>
                                <td><?php echo $email; ?></td>
                            </tr>
                            <tr>
                                <th class="table-light">Telepon</th>
                                <td><?php echo $telepon; ?></td>
                            </tr>
                            <tr>
                                <th class="table-light">Alamat</th>
                                <td><?php echo nl2br($alamat); ?></td>
                            </tr>
                            <tr>
                                <th class="table-light">Jenis Kelamin</th>
                                <td><?php echo $jenis_kelamin; ?></td>
                            </tr>
                            <tr>
                                <th class="table-light">Tanggal Lahir</th>
                                <td>
                                    <?php
                                    // Format tanggal ke Indonesia
                                    $tgl_obj = new DateTime($tanggal_lahir);
                                    $bulan_id = [
                                        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
                                        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
                                        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                                    ];
                                    echo $tgl_obj->format('d') . ' ' .
                                         $bulan_id[(int)$tgl_obj->format('n')] . ' ' .
                                         $tgl_obj->format('Y');
                                    ?>
                                    <span class="badge bg-secondary ms-1"><?php echo $umur_display; ?> tahun</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="table-light">Pekerjaan</th>
                                <td><?php echo $pekerjaan; ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="form_anggota.php" class="btn btn-outline-success">
                        <i class="bi bi-person-plus"></i> Daftarkan Anggota Baru
                    </a>
                </div>
            </div>
            <?php endif; ?>
 
            <!-- ================================================
                 ERROR SUMMARY — tampil jika ada error
            ================================================ -->
            <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h6 class="alert-heading">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Terdapat <?php echo count($errors); ?> kesalahan pada form:
                </h6>
                <ul class="mb-0">
                    <?php foreach ($errors as $field => $pesan): ?>
                        <li><?php echo $pesan; ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
 
            <!-- ================================================
                 FORM REGISTRASI
                 - Selalu tampil (kecuali setelah sukses)
                 - Keep value setelah submit error
            ================================================ -->
            <?php if (!$success): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus-fill"></i> Form Registrasi Anggota
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="" novalidate>
 
                        <!-- ---- Nama Lengkap ---- -->
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : (!empty($nama) ? 'is-valid' : ''); ?>"
                                id="nama"
                                name="nama"
                                value="<?php echo $nama; ?>"
                                placeholder="Masukkan nama lengkap Anda"
                                maxlength="100"
                            >
                            <?php if (isset($errors['nama'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['nama']; ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Minimal 3 karakter.</small>
                        </div>
 
                        <!-- ---- Email ---- -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input
                                type="email"
                                class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : (!empty($email) ? 'is-valid' : ''); ?>"
                                id="email"
                                name="email"
                                value="<?php echo $email; ?>"
                                placeholder="contoh@email.com"
                            >
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                            <?php endif; ?>
                        </div>
 
                        <!-- ---- Telepon ---- -->
                        <div class="mb-3">
                            <label for="telepon" class="form-label fw-semibold">
                                Nomor Telepon <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control <?php echo isset($errors['telepon']) ? 'is-invalid' : (!empty($telepon) ? 'is-valid' : ''); ?>"
                                id="telepon"
                                name="telepon"
                                value="<?php echo $telepon; ?>"
                                placeholder="08xxxxxxxxxx"
                                maxlength="13"
                            >
                            <?php if (isset($errors['telepon'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['telepon']; ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Format: 08xxxxxxxxxx (10–13 digit).</small>
                        </div>
 
                        <!-- ---- Alamat ---- -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-semibold">
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea
                                class="form-control <?php echo isset($errors['alamat']) ? 'is-invalid' : (!empty($alamat) ? 'is-valid' : ''); ?>"
                                id="alamat"
                                name="alamat"
                                rows="3"
                                placeholder="Masukkan alamat lengkap Anda..."
                            ><?php echo $alamat; ?></textarea>
                            <?php if (isset($errors['alamat'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['alamat']; ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Minimal 10 karakter.</small>
                        </div>
 
                        <!-- ---- Jenis Kelamin & Pekerjaan (1 baris) ---- -->
                        <div class="row">
                            <!-- Jenis Kelamin -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <div class="mt-1">
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input <?php echo isset($errors['jenis_kelamin']) ? 'is-invalid' : ''; ?>"
                                            type="radio"
                                            name="jenis_kelamin"
                                            id="jk_laki"
                                            value="Laki-laki"
                                            <?php echo ($jenis_kelamin === 'Laki-laki') ? 'checked' : ''; ?>
                                        >
                                        <label class="form-check-label" for="jk_laki">
                                            <i class="bi bi-gender-male text-primary"></i> Laki-laki
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input <?php echo isset($errors['jenis_kelamin']) ? 'is-invalid' : ''; ?>"
                                            type="radio"
                                            name="jenis_kelamin"
                                            id="jk_perempuan"
                                            value="Perempuan"
                                            <?php echo ($jenis_kelamin === 'Perempuan') ? 'checked' : ''; ?>
                                        >
                                        <label class="form-check-label" for="jk_perempuan">
                                            <i class="bi bi-gender-female text-danger"></i> Perempuan
                                        </label>
                                    </div>
                                </div>
                                <?php if (isset($errors['jenis_kelamin'])): ?>
                                    <div class="text-danger small mt-1">
                                        <i class="bi bi-exclamation-circle"></i>
                                        <?php echo $errors['jenis_kelamin']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
 
                            <!-- Pekerjaan -->
                            <div class="col-md-6 mb-3">
                                <label for="pekerjaan" class="form-label fw-semibold">
                                    Pekerjaan <span class="text-danger">*</span>
                                </label>
                                <select
                                    class="form-select <?php echo isset($errors['pekerjaan']) ? 'is-invalid' : (!empty($pekerjaan) ? 'is-valid' : ''); ?>"
                                    id="pekerjaan"
                                    name="pekerjaan"
                                >
                                    <option value="">-- Pilih Pekerjaan --</option>
                                    <option value="Pelajar"   <?php echo ($pekerjaan === 'Pelajar')   ? 'selected' : ''; ?>>Pelajar</option>
                                    <option value="Mahasiswa" <?php echo ($pekerjaan === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                                    <option value="Pegawai"   <?php echo ($pekerjaan === 'Pegawai')   ? 'selected' : ''; ?>>Pegawai</option>
                                    <option value="Lainnya"   <?php echo ($pekerjaan === 'Lainnya')   ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <?php if (isset($errors['pekerjaan'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['pekerjaan']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
 
                        <!-- ---- Tanggal Lahir ---- -->
                        <div class="mb-4">
                            <label for="tanggal_lahir" class="form-label fw-semibold">
                                Tanggal Lahir <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                class="form-control <?php echo isset($errors['tanggal_lahir']) ? 'is-invalid' : (!empty($tanggal_lahir) ? 'is-valid' : ''); ?>"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                value="<?php echo $tanggal_lahir; ?>"
                                max="<?php echo date('Y-m-d', strtotime('-10 years')); ?>"
                            >
                            <?php if (isset($errors['tanggal_lahir'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['tanggal_lahir']; ?></div>
                            <?php endif; ?>
                            <small class="text-muted">Pendaftar harus berumur minimal 10 tahun.</small>
                        </div>
 
                        <!-- ---- Info wajib ---- -->
                        <div class="alert alert-info py-2">
                            <small>
                                <i class="bi bi-info-circle"></i>
                                Field bertanda <strong class="text-danger">*</strong> wajib diisi.
                            </small>
                        </div>
 
                        <!-- ---- Tombol ---- -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-check"></i> Daftarkan Sekarang
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Reset Form
                            </button>
                        </div>
 
                    </form>
                </div><!-- /.card-body -->
            </div><!-- /.card -->
            <?php endif; ?>
 
        </div><!-- /.col -->
    </div><!-- /.row -->
</div><!-- /.container -->
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>