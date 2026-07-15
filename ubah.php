<?php
    session_start();
    include 'konfigurasi/koneksi.php';
    $nik = $_GET['nik'];

    if (!isset($nik))
    {
        header('Location: warga.php');
    }
    else
    {
        $sql = "SELECT `nik`, `nama`, `ttl`, `kelamin`, `pekerjaan` FROM `biodata` WHERE `nik` = '$nik'";
        $kueri = mysqli_query($mysqli, $sql);

        if (mysqli_num_rows($kueri) === 1)
        {
            while($data = mysqli_fetch_assoc($kueri))
            {
                $nik = $data['nik'];
                $nama = $data['nama'];
                $ttl = json_decode($data['ttl'], true);
                $kelamin = $data['kelamin'];
                $pekerjaan = $data['pekerjaan'];
            }
        }
        else
        {
            header('Location: warga.php');
        }

        $mysqli->close();
    }

    $title = 'Detail Biodata';
    include 'template/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="warga.php" class="btn btn-md btn-secondary mb-3"><i class="bi bi-arrow-left"></i> KEMBALI KE HALAMAN UTAMA</a>

            <div class="classic-border mt-2 mb-5">
                <div class="pb-3 mb-4" style="border-bottom: 3px double #8c6239;">
                    <h3 class="mb-0 text-uppercase" style="color: #5c3d12; font-weight: bold;">
                        📝 PERUBAHAN BIODATA WARGA
                    </h3>
                    <small class="text-muted font-monospace">Nomor Induk Kependudukan (NIK): <?php echo $nik; ?></small>
                </div>

                <div>
                    <form action="konfigurasi/pengelolaan.php" method="post">
                        <input type="hidden" name="nik" value="<?php echo $nik; ?>">

                        <div class="mb-4">
                            <label for="" class="form-label fw-bold" style="color: #5c3d12;">Nama Lengkap</label>
                            <input type="text" class="form-control" id="" placeholder="" name="nama" value="<?php echo $nama; ?>" required autocomplete="off" style="font-size: 17px !important;">
                        </div>

                        <div class="mb-4">
                            <label for="" class="form-label fw-bold" style="color: #5c3d12;">Tempat dan Tanggal Lahir</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #f0e6d2; border: 2px solid #8c6239; font-weight: bold; color: #5c3d12;">Tempat</span>
                                <input type="text" class="form-control" id="" placeholder="" name="tempat" value="<?php echo $ttl['tempat']; ?>" required autocomplete="off" style="font-size: 17px !important;">
                                <span class="input-group-text" style="background-color: #f0e6d2; border: 2px solid #8c6239; font-weight: bold; color: #5c3d12;">Tanggal</span>
                                <input type="date" class="form-control" id="" placeholder="" name="tanggal" value="<?php echo $ttl['tanggal']; ?>" required autocomplete="off" style="font-size: 17px !important;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="" class="form-label fw-bold" style="color: #5c3d12;">Jenis Kelamin</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="kelamin-l" name="kelamin" value="L" <?php echo ($kelamin === 'L') ? 'checked' : false; ?> style="border-color: #8c6239;">
                                    <label class="form-check-label fw-bold" for="kelamin-l">Laki-laki (L)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="kelamin-p" name="kelamin" value="P" <?php echo ($kelamin === 'P') ? 'checked' : false; ?> style="border-color: #8c6239;">
                                    <label class="form-check-label fw-bold" for="kelamin-p">Perempuan (P)</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="" class="form-label fw-bold" style="color: #5c3d12;">Pekerjaan saat Ini</label>
                            <input type="text" class="form-control" id="" placeholder="" name="pekerjaan" value="<?php echo $pekerjaan; ?>" required autocomplete="off" style="font-size: 17px !important;">
                        </div>

                        <div class="vintage-divider"></div>

                        <div class="mb-3 text-end">
                            <a href="warga.php" class="btn btn-secondary me-2"><i class="bi bi-x-circle-fill"></i> BATAL</a>
                            <button type="submit" name="submit" value="ubah" class="btn btn-primary px-4"><i class="bi bi-save"></i> SIMPAN PERUBAHAN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
