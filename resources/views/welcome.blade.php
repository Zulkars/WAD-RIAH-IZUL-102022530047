<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil - Home</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="logo">
            <span class="logo-icon">R</span>
            <span>RENTAL<span class="logo-light">MOBIL</span></span>
        </a>

        <div class="nav-links">
            <a href="/" class="active">Home</a>
            <a href="/armada">Armada</a>
            <a href="{{ route('rental.index') }}">Paket Rental</a>
            <a href="{{ route('drivers.index') }}">Driver</a>
            <a href="{{ route('bengkel.index') }}">Bengkel</a>
        </div>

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
    </nav>

    <!-- HERO -->
    <main>
        <section class="hero">

            <div class="hero-label">
                <span class="status-dot"></span>
                YOUR JOURNEY STARTS HERE
            </div>

            <h1>
                Find Your Perfect
                <span>Ride.</span>
            </h1>

            <p class="hero-description">
                Temukan kendaraan terbaik untuk menemani setiap perjalananmu.
                Nikmati pengalaman rental mobil yang nyaman, mudah, dan terpercaya.
            </p>

            <div class="hero-buttons">
                <a href="/armada" class="primary-btn">
                    Jelajahi Armada <span>↗</span>
                </a>
                <a href="{{ route('rental.index') }}" class="secondary-btn">
                    Lihat Paket Rental
                </a>
            </div>

            <!-- DECORATIVE CAR CARDS -->
            <div class="car-showcase">

                <div class="floating-tag tag-left">
                    <span class="tag-icon">✦</span>
                    <div>
                        <strong>Premium Cars</strong>
                        <small>Quality vehicles</small>
                    </div>
                </div>

                <div class="car-card card-left">
                    <div class="card-top">
                        <span>01 / SPORT</span>
                        <span>↗</span>
                    </div>
                    <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=900&q=85"
                        alt="Mobil sport">
                    <div class="car-card-info">
                        <strong>Sport Collection</strong>
                        <span>Experience the thrill</span>
                    </div>
                </div>

                <div class="car-card card-center">
                    <div class="card-top">
                        <span>02 / LUXURY</span>
                        <span>↗</span>
                    </div>
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=85"
                        alt="Mobil luxury">
                    <div class="car-card-info">
                        <strong>Luxury Collection</strong>
                        <span>Drive with elegance</span>
                    </div>
                </div>

                <div class="car-card card-right">
                    <div class="card-top">
                        <span>03 / DAILY</span>
                        <span>↗</span>
                    </div>
                    <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=85"
                        alt="Mobil harian">
                    <div class="car-card-info">
                        <strong>Daily Collection</strong>
                        <span>Comfort every day</span>
                    </div>
                </div>

                <div class="floating-tag tag-right">
                    <span class="tag-icon">✧</span>
                    <div>
                        <strong>Easy Rental</strong>
                        <small>Start your journey</small>
                    </div>
                </div>

            </div>

            <div class="hero-bottom">
                <span>DRIVE YOUR WAY</span>
                <span>SCROLL TO EXPLORE ↓</span>
            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">
            <div class="section-heading">
                <div>
                    <span class="section-label">OUR SERVICES</span>
                    <h2>Everything You Need.</h2>
                </div>
                <p>Kelola layanan rental mobil melalui satu sistem yang terintegrasi.</p>
            </div>

            <div class="service-grid">

                <a href="/armada" class="service-card">
                    <span class="service-number">01</span>
                    <div class="service-icon">🚘</div>
                    <h3>Data Armada</h3>
                    <p>Kelola dan lihat daftar kendaraan rental.</p>
                    <span class="service-arrow">↗</span>
                </a>

                <a href="{{ route('rental.index') }}" class="service-card">
                    <span class="service-number">02</span>
                    <div class="service-icon">📋</div>
                    <h3>Paket Rental</h3>
                    <p>Kelola paket dan pemesanan rental mobil.</p>
                    <span class="service-arrow">↗</span>
                </a>

                <a href="{{ route('drivers.index') }}" class="service-card">
                    <span class="service-number">03</span>
                    <div class="service-icon">👤</div>
                    <h3>Data Driver</h3>
                    <p>Kelola informasi pengemudi kendaraan.</p>
                    <span class="service-arrow">↗</span>
                </a>

                <a href="{{ route('bengkel.index') }}" class="service-card">
                    <span class="service-number">04</span>
                    <div class="service-icon">🔧</div>
                    <h3>Layanan Bengkel</h3>
                    <p>Kelola perawatan dan pemeliharaan kendaraan.</p>
                    <span class="service-arrow">↗</span>
                </a>

            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer>
        <a href="/" class="logo">
            <span class="logo-icon">R</span>
            <span>RENTAL<span class="logo-light">MOBIL</span></span>
        </a>
        <p>© {{ date('Y') }} Sistem Informasi Rental Mobil.</p>
        <span>DRIVE YOUR WAY.</span>
    </footer>

</body>
</html>
