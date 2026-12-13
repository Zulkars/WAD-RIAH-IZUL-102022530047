
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $mobil->nama_mobil }}</title>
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

    <main class="detail-container">

        <a href="{{ route('armada.index') }}" class="back-link">
            ← Kembali ke Armada
        </a>

        <section class="detail-card">

            <div class="detail-image">
                @if ($mobil->foto)
                    <img src="{{ asset('storage/' . $mobil->foto) }}"
                        alt="{{ $mobil->nama_mobil }}">
                @else
                    <div class="no-image">Foto belum tersedia</div>
                @endif
            </div>

            <div class="detail-info">

                <span class="eyebrow">VEHICLE DETAILS</span>

                <div class="detail-title">
                    <div>
                        <span class="car-brand">{{ $mobil->merek }}</span>
                        <h1>{{ $mobil->nama_mobil }}</h1>
                    </div>

                    <span class="status {{ strtolower($mobil->status) }}">
                        {{ $mobil->status }}
                    </span>
                </div>

                <p class="detail-description">
                    {{ $mobil->deskripsi ?: 'Belum ada deskripsi kendaraan.' }}
                </p>

                <div class="detail-specs">

                    <div class="spec-item">
                        <span>Tahun</span>
                        <strong>{{ $mobil->tahun }}</strong>
                    </div>

                    <div class="spec-item">
                        <span>Nomor Polisi</span>
                        <strong>{{ $mobil->nomor_polisi }}</strong>
                    </div>

                    <div class="spec-item">
                        <span>Transmisi</span>
                        <strong>{{ $mobil->transmisi }}</strong>
                    </div>

                    <div class="spec-item">
                        <span>Kapasitas</span>
                        <strong>{{ $mobil->kapasitas }} Penumpang</strong>
                    </div>

                    <div class="spec-item">
                        <span>Status</span>
                        <strong>{{ $mobil->status }}</strong>
                    </div>

                </div>

                <div class="detail-price">
                    <span>Harga Sewa</span>
                    <h2>
                        Rp{{ number_format($mobil->harga_per_hari, 0, ',', '.') }}
                        <small>/ hari</small>
                    </h2>
                </div>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('armada.edit', $mobil->id) }}"
                        class="btn-primary detail-edit">
                        Edit Kendaraan
                    </a>
                @endif

            </div>

        </section>

    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} Sistem Informasi Rental Mobil.</p>
    </footer>

</body>
</html>
