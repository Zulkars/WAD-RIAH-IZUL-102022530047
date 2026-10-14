<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diri Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Sistem Informasi Rental Mobil</h1>
    </header>

    <main>
        <div class="form-container">

            <h2>Data Diri Pelanggan</h2>

            <form action="simpanPelanggan.php" method="POST">

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" placeholder="Masukkan NIK" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="form-group">
                    <label for="no_sim">Nomor SIM</label>
                    <input type="text" id="no_sim" name="no_sim" placeholder="Masukkan nomor SIM" required>
                </div>

                <div class="form-button">
                    <a href="detailMobil.html" class="btn-kembali">Kembali</a>
                    <button type="submit" class="btn-simpan">Simpan Data</button>
                </div>

            </form>

        </div>
    </main>

    <footer>
        <span>Muhammad Dzulkarnain</span>
        <span>102022530047</span>
        <span>SI4906</span>
        <span>Kelompok 05</span>
        <span>Modul Armada Kendaraan</span>
    </footer>

</body>

</html>