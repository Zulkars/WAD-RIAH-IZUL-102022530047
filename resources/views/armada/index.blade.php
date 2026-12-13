
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada Mobil - Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('css/armada.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">
            RENTAL<span class="logo-light">MOBIL.</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('armada.index') }}" class="active">Armada</a>
            <a href="{{ route('rental.index') }}">Paket Rental</a>
            <a href="{{ route('drivers.index') }}">Driver</a>
            <a href="{{ route('bengkel.index') }}">Bengkel</a>
        </nav>

        <div class="user-area">
            <div class="user-info">
                <span class="user-name">{{ Auth::user()->username }}</span>
                <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </header>

    <main class="armada-container">

        <section class="armada-heading">
            <div>
                <span class="eyebrow">OUR COLLECTION</span>
                <h1>Jelajahi Armada <span>Kami.</span></h1>
                <p>Pilih kendaraan terbaik untuk menemani perjalananmu.</p>
            </div>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('armada.create') }}" class="btn-primary">
                    + Tambah Mobil
                </a>
            @endif
        </section>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="car-grid">

            @forelse ($mobils as $mobil)

                <article class="car-card">

                    <div class="car-image">
                        @if ($mobil->foto)
                            <img src="{{ asset('storage/' . $mobil->foto) }}"
                                alt="{{ $mobil->nama_mobil }}">
                        @else
                            <div class="no-image">Foto belum tersedia</div>
                        @endif

                        <span class="status {{ strtolower($mobil->status) }}">
                            {{ $mobil->status }}
                        </span>
                    </div>

                    <div class="car-info">

                        <div class="car-title">
                            <div>
                                <span class="car-brand">{{ $mobil->merek }}</span>
                                <h2>{{ $mobil->nama_mobil }}</h2>
                            </div>

                            <span class="car-year">{{ $mobil->tahun }}</span>
                        </div>

                        <div class="car-specs">
                            <span>⚙ {{ $mobil->transmisi }}</span>
                            <span>♙ {{ $mobil->kapasitas }} Penumpang</span>
                        </div>

                        <p class="car-price">
                            Rp{{ number_format($mobil->harga_per_hari, 0, ',', '.') }}
                            <small>/ hari</small>
                        </p>

                        <div class="car-actions">

                            <a href="{{ route('armada.show', $mobil->id) }}"
                                class="btn-detail">
                                Detail
                            </a>

                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('armada.edit', $mobil->id) }}"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('armada.destroy', $mobil->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus {{ $mobil->nama_mobil }} dengan nomor polisi {{ $mobil->nomor_polisi }}? Data mobil dan foto yang tersimpan akan dihapus secara permanen.')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>
                </article>

            @empty

                <div class="empty-state">
                    <h2>Belum Ada Armada</h2>
                    <p>Data mobil yang ditambahkan akan muncul di halaman ini.</p>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('armada.create') }}" class="btn-primary">
                            Tambahkan Mobil Pertama
                        </a>
                    @endif
                </div>

            @endforelse

        </section>

    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} Sistem Informasi Rental Mobil.</p>
    </footer>

</body>
</html>
