<html>
    <head>
        <title><?= $title ?? 'Prestasi Mahasiswa' ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            /* HERO SLIDER STYLE */
            .hero-slide img {
                height: 420px;
                object-fit: cover;
                border-radius: 12px;
            }

            /* CARD PRESTASI */
            .prestasi-card {
                border-radius: 12px;
                transition: 0.3s;
                box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            }

            .prestasi-card:hover {
                transform: translateY(-4px);
                box-shadow: 0px 8px 15px rgba(0,0,0,0.2);
            }

            /* Search + Filter Bar */
            .filter-box {
                background: #ffffff;
                padding: 15px;
                border-radius: 12px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            }

            .navbar {
                background: #154360 !important;
            }

            .navbar-brand, .nav-link {
                color: white !important;
            }
        </style>
    </head>
    <body>

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg px-4">
            <a class="navbar-brand" href="/">Prestasi FIK</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="nav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="/prestasi" class="nav-link">Prestasi</a></li>
                    <li class="nav-item"><a href="/login" class="nav-link">Login</a></li>
                </ul>
            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <div class="container mt-4">
            <?= $this->renderSection('content') ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>