
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Armada</title>
    <link rel="stylesheet" href="{{ asset('css/armada.css') }}">
</head>

<body>

    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">RENTAL<span> MOBIL.</span></a>

        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('armada.index') }}" class="active">Armada</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </header>

    <main class="form-container">

        <div class="form-heading">
            <span class="eyebrow">MANAGE YOUR FLEET</span>
            <h1>Tambah <span>Mobil.</span></h1>
            <p>Lengkapi informasi kendaraan yang ingin ditambahkan ke armada.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('armada.store') }}" method="POST"
            enctype="multipart/form-data" class="car-form">

            @csrf

            <div class="form-section">
                <h2>Informasi Kendaraan</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Mobil</label>
                        <input type="text" name="nama_mobil"
                            value="{{ old('nama_mobil') }}"
                            placeholder="Contoh: Avanza Veloz" required>
                    </div>

                    <div class="form-group">
                        <label>Merek</label>
                        <input type="text" name="merek"
                            value="{{ old('merek') }}"
                            placeholder="Contoh: Toyota" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Polisi</label>
                        <input type="text" name="nomor_polisi"
                            value="{{ old('nomor_polisi') }}"
                            placeholder="Contoh: D 1234 ABC" required>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="number" name="tahun"
                            value="{{ old('tahun') }}"
                            min="1990" max="{{ date('Y') }}"
                            placeholder="Contoh: 2024" required>
                    </div>

                    <div class="form-group">
                        <label>Transmisi</label>
                        <select name="transmisi" required>
                            <option value="">Pilih Transmisi</option>
                            <option value="Manual" {{ old('transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Automatic" {{ old('transmisi') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Penumpang</label>
                        <input type="number" name="kapasitas"
                            value="{{ old('kapasitas') }}"
                            min="1" placeholder="Contoh: 7" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Sewa per Hari (Rp)</label>
                        <input type="number" name="harga_per_hari"
                            value="{{ old('harga_per_hari') }}"
                            min="0" placeholder="Contoh: 350000" required>
                    </div>

                    <div class="form-group">
                        <label>Status Mobil</label>
                        <select name="status" required>
                            <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Disewa" {{ old('status') == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label>Deskripsi Mobil</label>
                    <textarea name="deskripsi" rows="4"
                        placeholder="Tuliskan deskripsi kendaraan...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <h2>Foto Kendaraan</h2>

                <div class="form-group full-width">
                    <label>Upload Foto Mobil</label>

                    <input type="file" name="foto" id="foto"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                    <div class="image-preview" id="preview-container" style="display: none;">
                        <p>Preview Foto Mobil</p>
                        <img id="preview-image" src="" alt="Preview Foto Mobil">
                    </div>
                </div>
            </div>

            <div class="form-buttons">
                <a href="{{ route('armada.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Mobil
                </button>
            </div>

        </form>

    </main>

    <script>
        const inputFoto = document.getElementById('foto');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        let previewUrl = null;

        inputFoto.addEventListener('change', function () {
            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (file && file.type.startsWith('image/')) {
                previewUrl = URL.createObjectURL(file);
                previewImage.src = previewUrl;
                previewContainer.style.display = 'block';
            } else {
                previewImage.src = '';
                previewContainer.style.display = 'none';
            }
        });
    </script>

</body>
</html>
