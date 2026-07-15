<?php
    session_start();
    include 'konfigurasi/koneksi.php';
    $title = 'Daftar Warga';
    include 'template/header.php';

    $sql = "SELECT `nik`, `nama`, `ttl`, `kelamin`, `pekerjaan` FROM `biodata` ORDER BY `nik` ASC";
    $kueri = mysqli_query($mysqli, $sql);
?>

<div class="p-3 pb-md-4 mx-auto text-center" style="max-width: 700px;">
    <h1 class="display-5 fw-bold" style="color: #5c3d12; letter-spacing: 0.5px;">📋 DAFTAR BIODATA WARGA 📋</h1>
    <p class="fs-5 text-dark font-monospace" style="font-style: italic; background-color: #f0e6d2; border: 1px dashed #8c6239; padding: 10px; border-radius: 4px;">
        "Aplikasi administrasi sederhana untuk mengelola arsip dan biodata penduduk secara teratur dan seksama."
    </p>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-md classic-border">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0" style="color: #5c3d12; font-weight: bold;"><i class="bi bi-journal-text"></i> TABEL ARSIP PENDUDUK</h4>
                <button type="button" class="btn btn-md btn-primary" data-bs-toggle="modal" data-bs-target="#tambah" style="padding: 6px 15px; font-size: 17px;">
                    <i class="bi bi-person-plus-fill"></i> TAMBAH WARGA BARU
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered data-warga border-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $nomor = 1; while($data = mysqli_fetch_assoc($kueri)): ?>
                        <tr>
                            <td><?php echo $nomor++; ?></td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo ($data['kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan'; ?></td>
                            <td><?php echo $data['pekerjaan']; ?></td>
                            <td class="text-center">
                                <a href="ubah.php?nik=<?php echo $data['nik']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <a href="hapus.php?nik=<?php echo $data['nik']; ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; $mysqli->close(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>Opsi</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-scrollable">
        <div class="modal-content classic-border" style="border-radius: 0;">
            <div class="modal-header" style="border-bottom: 3px double #8c6239;">
                <h5 class="modal-title fw-bold text-uppercase" id="exampleModalLabel" style="color: #5c3d12;"><i class="bi bi-person-plus-fill"></i> FORMULIR PENDAFTARAN WARGA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" style="background-color: #fffdfa;">
                <form action="konfigurasi/pengelolaan.php" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label fw-bold" style="color: #5c3d12;">1. Nomor Induk Kependudukan (NIK)</label>
                        <input type="number" min="0" class="form-control" id="" placeholder="Masukkan 16 digit NIK..." name="nik" required maxlength="16" autocomplete="off" style="font-size: 16px !important;">
                        <small class="form-text text-danger" style="font-style: italic;">* NIK wajib diisi dengan angka lengkap.</small>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label fw-bold" style="color: #5c3d12;">2. Nama Lengkap</label>
                        <input type="text" class="form-control" id="" placeholder="Masukkan nama sesuai KTP..." name="nama" required autocomplete="off" style="font-size: 16px !important;">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label fw-bold" style="color: #5c3d12;">3. Tempat & Tanggal Lahir</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: #f0e6d2; border: 2px solid #8c6239; font-weight: bold; color: #5c3d12;">Tempat</span>
                            <input type="text" class="form-control" id="" placeholder="Kota/Kabupaten..." name="tempat" required autocomplete="off" style="font-size: 16px !important;">
                            <span class="input-group-text" style="background-color: #f0e6d2; border: 2px solid #8c6239; font-weight: bold; color: #5c3d12;">Tanggal</span>
                            <input type="date" class="form-control" id="" name="tanggal" required autocomplete="off" style="font-size: 16px !important;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label fw-bold" style="color: #5c3d12;">4. Jenis Kelamin</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="kelamin-l" name="kelamin" value="L" required checked style="border-color: #8c6239;">
                                <label class="form-check-label fw-bold" for="kelamin-l">Laki-laki (L)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="kelamin-p" name="kelamin" value="P" style="border-color: #8c6239;">
                                <label class="form-check-label fw-bold" for="kelamin-p">Perempuan (P)</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label fw-bold" style="color: #5c3d12;">5. Pekerjaan saat Ini</label>
                        <input type="text" class="form-control" id="" placeholder="Contoh: Pegawai Negeri, Wiraswasta..." name="pekerjaan" required autocomplete="off" style="font-size: 16px !important;">
                    </div>
                    <div class="vintage-divider"></div>
                    <div class="mb-3 text-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal"><i class="bi bi-x-circle-fill"></i> BATAL</button>
                        <button type="submit" name="submit" value="tambah" class="btn btn-primary px-4"><i class="bi bi-save"></i> SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>