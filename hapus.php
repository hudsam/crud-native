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
        $sql = "SELECT `nik`, `nama` FROM `biodata` WHERE `nik` = '$nik'";
        $kueri = mysqli_query($mysqli, $sql);

        if (mysqli_num_rows($kueri) === 1)
        {
            while($data = mysqli_fetch_assoc($kueri))
            {
                $nik = $data['nik'];
                $nama = $data['nama'];
            }
        }
        else
        {
            header('Location: warga.php');
        }

        $mysqli->close();
    }

    $title = 'Hapus Biodata';
    include 'template/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="warga.php" class="btn btn-md btn-secondary mb-3"><i class="bi bi-arrow-left"></i> KEMBALI KE HALAMAN UTAMA</a>

            <div class="classic-border mt-2 mb-5">
                <div class="pb-3 mb-4" style="border-bottom: 3px double #a30000;">
                    <h3 class="mb-0 text-uppercase text-danger" style="font-weight: bold;">
                        ⚠️ PERNYATAAN PENGHAPUSAN DATA
                    </h3>
                </div>

                <div class="py-2">
                    <form action="konfigurasi/pengelolaan.php" method="post">
                        <input type="hidden" name="nik" value="<?php echo $nik; ?>">
                        <p class="fs-5 text-dark mb-4 leading-relaxed">
                            Apakah Anda benar-benar yakin dan sadar ingin menghapus berkas data kependudukan atas nama:
                            <br><br>
                            Nama Lengkap: <strong class="fs-4" style="color: #a30000; text-decoration: underline;"><?php echo $nama; ?></strong>
                            <br>
                            Nomor Induk Kependudukan (NIK): <strong class="fs-4" style="color: #a30000;"><?php echo $nik; ?></strong>
                            <br><br>
                            <span class="text-danger fw-bold" style="font-style: italic;">* Tindakan ini bersifat permanen dan data tidak dapat dikembalikan lagi setelah dihapus.</span>
                        </p>

                        <div class="vintage-divider"></div>

                        <div class="mb-3 text-end">
                            <a href="warga.php" class="btn btn-secondary me-2"><i class="bi bi-x-circle-fill"></i> TIDAK, BATALKAN</a>
                            <button type="submit" name="submit" value="hapus" class="btn btn-danger px-4">
                                <i class="bi bi-check-lg"></i> IYA, SAYA SANGAT YAKIN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'template/footer.php'; ?>
