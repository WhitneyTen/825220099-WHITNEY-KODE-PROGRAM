<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Pekerjaan - Karir Bersama Kami</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">



    <style>
        html,
        body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            padding-top: 80px;
            background: #fff3cd !important;
        }

        .main-wrapper {
            flex: 1;
        }

        /* === Fixed Header === */
        .header-area {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 80px;
            background: #16A34A;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .navbar {
            height: 100%;
        }

        .navbar-brand {
            color: #fff !important;
            font-size: 24px;
            font-weight: 600;
        }

        .navbar-nav .nav-link {
            color: #fff;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .header-area .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .navbar-toggler {
            border: none;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 6px 10px;
        }

        .navbar-collapse {
            background: #16A34A;
            border-radius: 12px;
            margin-top: 0px 0px 12px 12px;
            padding: 10px 0;
        }



        /* === Carousel === */
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #16A34A;
            border-radius: 50%;
            width: 45px;
            height: 45px;
        }

        .carousel-indicators [data-bs-target] {
            background-color: #16A34A;
        }

        /* === About Us Section === */
        .about-us {
            position: relative;
            margin: 60px 0;
            overflow: hidden;
            border-radius: 50px;
            background: #fff;
        }

        .about-us::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(135deg, #16A34A, #10B981);
            border-radius: 0 50px 50px 0;
            z-index: 0;
        }

        .about-us .section-heading,
        .about-us .accordion-container {
            position: relative;
            z-index: 1;
            padding: 60px 40px;
        }

        .about-us .section-heading {
            text-align: center;
        }

        .about-us .section-heading h1 {
            color: #16A34A;
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .about-us .section-heading p {
            color: #495057;
            font-size: 1.1rem;
            line-height: 1.8;
            max-width: 500px;
            margin: 0 auto;
        }

        .about-us .accordion {
            max-width: 500px;
            margin: 0 auto;
        }

        .about-us .accordion-item {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .about-us .accordion-item:hover {
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.15);
            transform: translateY(-2px);
        }

        .about-us .accordion-button {
            background: #fff;
            color: #16A34A;
            font-weight: 600;
            padding: 15px 20px;
        }

        .about-us .accordion-button:not(.collapsed) {
            background: #16A34A;
            color: #fff;
        }

        .about-us .accordion-body {
            background: #f8f9fa;
            padding: 20px;
        }

        /* === Responsive === */
        @media (max-width: 991px) {
            body {
                padding-top: 70px;
            }

            .header-area {
                height: 70px;
            }

            .navbar-brand {
                font-size: 20px;
            }

            .navbar-nav .nav-link {
                padding: 8px 15px;
                font-size: 13px;
            }

            .about-us::after {
                width: 100%;
                height: 50%;
                top: auto;
                bottom: 0;
                border-radius: 0 0 50px 50px;
            }
        }

        /* === Job Listing Section === */
        .list-group-item {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 15px !important;
            transition: all 0.3s ease;
            padding: 25px;
        }

        .list-group-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(22, 163, 74, 0.15);
        }

        /* Job title */
        .list-group-item h5 {
            color: #16A34A;
            font-weight: 700;
        }

        /* Lokasi dan gaji */
        .list-group-item p i {
            width: 18px;
            text-align: center;
        }

        .list-group-item .badge {
            background: #10B981 !important;
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 12px;
        }

        /* Tombol Lamar Sekarang */
        .list-group-item .btn-warning {
            background: linear-gradient(135deg, #FACC15, #EAB308);
            border: none;
            color: #000;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 12px;
            /* Tambahkan bulatan */
            padding: 10px 18px;
            /* Tambahkan padding lebih besar */
        }

        .list-group-item .btn-warning:hover {
            background: linear-gradient(135deg, #EAB308, #CA8A04);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Tombol Lihat Detail */
        .list-group-item .btn-outline-primary {
            border-color: #16A34A;
            color: #16A34A;
            font-weight: 600;
            border-radius: 12px;
            /* Tambahkan bulatan */
            padding: 9px 16px;
            /* Tambahkan padding */
            transition: all 0.3s ease;
        }

        .list-group-item .btn-outline-primary:hover {
            background-color: #16A34A;
            color: #fff;
        }

        /* Collapse detail styling */
        .collapse .border-top {
            border-color: #d1d5db !important;
        }

        .collapse p {
            color: #374151;
        }


        /* Contact Section Styling */
        #contact-us {
            padding: 60px 0;
            /* warna latar belakang lembut */
        }

        #contact-us .container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Wrapper untuk Map */
        .map-wrapper {
            width: 100%;
            height: 350px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        /* map-container harus mengisi wrapper, ini kalau gaada mapsnya kayak cuma setengah aja  */
        .map-container {
            height: 100%;
            width: 100%;
        }

        /* Card Kontak & Alamat */
        .contact-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }

        .contact-card {
            flex: 1 1 45%;
            background: linear-gradient(135deg, #16A34A 0%, #10B981 100%);
            color: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .contact-card h2 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .contact-card p {
            margin: 0;
            line-height: 1.6;
        }

        /* Link WhatsApp */
        .whatsapp-link {
            color: #fff;
            text-decoration: underline;
            transition: 0.3s;
        }

        .whatsapp-link:hover {
            color: #d1fae5;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .contact-cards {
                flex-direction: column;
            }

            .contact-card {
                flex: 1 1 100%;
            }
        }
    </style>

</head>

<body>
    <!-- ============================================ HEADER NAVIGATION ============================================ -->
    <header class="header-area" id="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand fw-bold fs-4" href="<?= base_url() ?>">
                    <i class="fas fa-briefcase me-2"></i>BUYMORE Karir
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- tambahin class dan id ini -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#beranda">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#informasi-perusahaan">Informasi Perusahaan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#lowongan">Lowongan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact-us">Hubungi Kami</a>
                        </li>

                    </ul>
                </div>
            </nav>
        </div>
    </header>



    <!-- ============================================ MAIN CONTENT ============================================ -->
    <div class="main-wrapper">
        <div class="container mb-5">
            <!-- Flash Message Handler -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <!-- error message untuk single message , tipe data string, ditampilin sebagai pesan error , cpntoh lowongan tidak ditemukan-->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- erros untuk multiple message , tipe data array, ditampilin sebagai list ul/li, error validasi dari Model dan bisa banyak field -->
            <!-- Contoh: Validasi Gagal: Judul lowongan harus diisi, tanggal buka tidak valid, dll-->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Validasi Gagal:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session()->getFlashdata('errors') as $field => $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>



            <div class="row mb-5">
                <!-- Carousel Gambar Perusahaan (Full Width) -->
                <section id="beranda" class="col-12">
                    <div id="companyCarousel" class="carousel slide shadow-lg rounded-3 overflow-hidden" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#companyCarousel" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#companyCarousel" data-bs-slide-to="1"></button>
                        </div>

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&h=500&fit=crop"
                                    class="d-block w-100"
                                    alt="Kantor Buymore"
                                    style="height: 400px; object-fit: cover;">
                            </div>
                            <div class="carousel-item">
                                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&h=500&fit=crop"
                                    class="d-block w-100"
                                    alt="Tim Buymore"
                                    style="height: 400px; object-fit: cover;">
                            </div>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#companyCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#companyCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </section>
            </div>

            <!-- ============================================ ABOUT SECTION ============================================ -->
            <section class="about-us" id="informasi-perusahaan">
                <div class="container">
                    <div class="row align-items-center">
                        <!-- About Text - Left Column -->
                        <div class="col-lg-6">
                            <div class="section-heading">
                                <h1>TENTANG</h1>
                                <p>
                                    <strong>PT BUYMORE INDONESIA TRADING</strong> adalah perusahaan e-commerce terkemuka di Indonesia yang berkomitmen memberikan pengalaman belanja terbaik bagi pelanggan.
                                    Selain menjual berbagai produk secara online, kami juga memproduksi tas berkualitas dengan desain inovatif.
                                    Bergabung dengan kami berarti menjadi bagian dari tim yang kreatif dan
                                    berdedikasi untuk menghadirkan masa depan ritel yang lebih baik.
                                </p>
                            </div>
                        </div>

                        <!-- Accordion - Right Column -->
                        <div class="col-lg-6">
                            <div class="accordion-container">
                                <div class="accordion" id="aboutAccordion">

                                    <!-- LOWONGAN -->
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseLuaran"
                                                aria-expanded="false"
                                                aria-controls="collapseLuaran">
                                                <strong> 💼 LOWONGAN</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseLuaran" class="accordion-collapse collapse"
                                            data-bs-parent="#aboutAccordion">
                                            <div class="accordion-body">
                                                <ol class="mb-0">
                                                    <li>
                                                        <b>Di mana saya dapat melihat lowongan yang tersedia?</b><br>
                                                        Semua lowongan tersedia di halaman <b>Karir</b> pada website, cukup klik menu <b>Karir</b>.<br><br>
                                                    </li>
                                                    <li>
                                                        <b>Apakah semua lowongan yang ditampilkan bisa dilamar?</b><br>
                                                        Ya, setiap lowongan yang ditampilkan adalah posisi yang sedang dibuka.<br><br>
                                                    </li>
                                                </ol>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Rekrutmen-->
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseTopik"
                                                aria-expanded="false"
                                                aria-controls="collapseTopik">
                                                <strong>🧾 PROSES REKRUTMEN</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseTopik" class="accordion-collapse collapse"
                                            data-bs-parent="#aboutAccordion">
                                            <div class="accordion-body">
                                                <ol class="mb-0">
                                                    <li>
                                                        <b>Bagaimana tahapan proses rekrutmen di perusahaan ini?</b><br>
                                                        Proses rekrutmen meliputi seleksi administrasi, tes/wawancara, dan tahap percobaan (Bila diperlukan).<br><br>
                                                    </li>
                                                    <li>
                                                        <b>Berapa lama proses seleksi berlangsung?</b><br>
                                                        Umumnya 1–3 minggu tergantung posisi.<br><br>
                                                    </li>
                                                    <li>
                                                        <b>Apakah pelamar akan diberi tahu jika tidak lolos?</b><br>
                                                        Ya, seluruh pelamar akan menerima pemberitahuan melalui email.<br><br>
                                                    </li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- LAMARAN -->
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapsePengiriman"
                                                aria-expanded="false"
                                                aria-controls="collapsePengiriman">
                                                <strong>📝 PENDAFTARAN</strong>
                                            </button>
                                        </h2>
                                        <div id="collapsePengiriman" class="accordion-collapse collapse"
                                            data-bs-parent="#aboutAccordion">
                                            <div class="accordion-body">
                                                <ol class="mb-0">
                                                    <li><b>Bagaimana cara mengirim lamaran?</b><br>
                                                        Lamaran dikirim langsung melalui <b>formulir online</b> di lowongan yang dipilih.</li><br>

                                                    <li><b>Apakah saya bisa melamar lebih dari satu posisi?</b><br>
                                                        Ya, pelamar diperbolehkan melamar lebih dari satu posisi selama memenuhi kualifikasi yang dibutuhkan.</li><br>

                                                    <li><b>Format file apa yang diterima untuk CV atau dokumen pendukung?</b><br>
                                                        Umumnya PDF, maksimal 2MB.</li><br>

                                                    <li><b>Apakah saya bisa mengubah data lamaran setelah dikirim?</b><br>
                                                        Data yang sudah dikirim biasanya tidak bisa diubah, jadi pastikan semua informasi sudah benar sebelum mengirim.</li><br>

                                                    <li><b>ID Lamaran digunakan untuk apa?</b><br>
                                                        ID Lamaran memudahkan Anda menanyakan status proses rekrutmen ke HRD.</li>
                                                </ol>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- BIAYA REGISTRASI -->
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseBiaya"
                                                aria-expanded="false"
                                                aria-controls="collapseBiaya">
                                                <strong>🎓 KUALIFIKASI & PERSYARATAN</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseBiaya" class="accordion-collapse collapse"
                                            data-bs-parent="#aboutAccordion">
                                            <div class="accordion-body">
                                                <ol class="mb-0">
                                                    <li><b>Apakah perusahaan menerima pelamar fresh graduate?</b><br>
                                                        Ya, fresh graduate diterima untuk beberapa posisi tertentu.</li><br>

                                                    <li><b>Apakah latar belakang pendidikan harus sesuai posisi?</b><br>
                                                        Disarankan sesuai, tapi pengalaman dan kemampuan relevan juga dipertimbangkan.</li><br>

                                                    <li><b>Apakah ada batasan usia pelamar?</b><br>
                                                        Tidak ada batasan khusus, selama memenuhi persyaratan posisi.</li>
                                                </ol>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </section>
            <!--  $lowongan adalah array data hasil query,
  $lowongan dari function posting() di controller di bagian ambil lowongan yang sudah diposting menggunakan method model, 
     $builder = $lowonganModel->getLowonganPosted();  // ← DARI SINI!
    $lowongan = $builder->findAll();                  // ← EKSEKUSI QUERY
     -->
            <section id="lowongan" class="mb-5">
                <?php if (empty($lowongan)): ?>
                    <!-- Alert jika tidak ada lowongan yang tersedia -->
                    <div class="alert alert-info text-center" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        Saat ini belum ada lowongan yang tersedia. Silakan cek kembali nanti.
                    </div>
                <?php else: ?>
                    <!-- List semua lowongan pekerjaan yang tersedia -->
                    <h2 class="h3 fw-bold mb-4 mt-5 text-center">SEMUA LOWONGAN TERSEDIA</h2>
                    <div class="list-group">
                        <?php foreach ($lowongan as $job): ?>
                            <div class="list-group-item mb-3 border rounded shadow-sm">
                                <!-- Header Info -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-2"><?= esc($job['judul_lowongan']) ?></h5>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-building me-2"></i><?= esc($job['nama_posisi']) ?>
                                            <span class="badge bg-success ms-2"><?= esc($job['level_posisi']) ?></span>
                                        </p>
                                        <p class="mb-2">
                                            <i class="fas fa-map-marker-alt text-danger me-2"></i><?= esc($job['lokasi_kerja']) ?>
                                        </p>
                                        <p class="mb-0">
                                            <i class="fas fa-money-bill-wave text-success me-2"></i>
                                            <span class="fw-bold text-success">Rp <?= number_format($job['gaji_awal'], 0, ',', '.') ?></span>
                                        </p>
                                    </div>
                                    <div class="text-end ms-3">
                                        <p class="text-muted small mb-2">
                                            <i class="far fa-calendar me-1"></i>
                                            Tutup: <?= date('d M Y', strtotime($job['tanggal_ditutup'])) ?>
                                        </p>
                                        <!-- Tombol Lamar Sekarang -->
                                        <button type="button" class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#jobApplyModal"
                                            onclick="setLowonganId(<?= $job['id_lowongan'] ?>, '<?= esc($job['judul_lowongan'], 'js') ?>', '<?= esc($job['nama_posisi'], 'js') ?>')">
                                            <i class="fas fa-paper-plane me-2"></i>Lamar Sekarang
                                        </button>
                                    </div>
                                </div>

                                <!-- Tombol Toggle Detail -->
                                <button class="btn btn-outline-primary btn-sm mt-2" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#detail-<?= $job['id_lowongan'] ?>"
                                    aria-expanded="false"
                                    aria-controls="detail-<?= $job['id_lowongan'] ?>">
                                    <i class="fas fa-chevron-down me-2"></i>Lihat Detail
                                </button>

                                <!-- Collapse Detail -->
                                <div class="collapse mt-3" id="detail-<?= $job['id_lowongan'] ?>">
                                    <div class="border-top pt-3">
                                        <?php
                                        // Ambil kualifikasi saja (deskripsi_posisi tidak perlu)
                                        $content = $job['kualifikasi'] ?? '';
                                        ?>

                                        <?php if (!empty($content)): ?>
                                            <h6 class="fw-bold text-success mb-2">
                                                <i class="fas fa-file-alt me-2"></i>Deskripsi Pekerjaan dan Kualifikasi
                                            </h6>
                                            <p class="mb-0"><?= nl2br(esc($content)) ?></p>
                                        <?php else: ?>
                                            <p class="text-muted mb-0">Informasi detail belum tersedia.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Contact Section -->
        <section id="contact-us">
            <div class="container">
                <div class="map-wrapper">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.8867233401543!2d106.69964947498981!3d-6.145913593841104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f91cb0daee47%3A0xe83af246799b0c32!2sRuko%20Oasis%20Blok%20A8%20No.23!5e0!3m2!1sen!2sid!4v1763569173451!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="contact-cards">
                    <div class="contact-card">
                        <h2>KONTAK</h2>
                        <p>
                            <strong>Wilberten</strong>
                            <a href="https://wa.me/6281234567890" target="_blank" class="whatsapp-link">(+6281234567890)</a><br>
                            <a href="mailto:Buymoreindonesia@gmail.com" class="email-link" style="color: white; text-decoration: none;">
                                Email: Buymoreindonesia@gmail.com
                            </a>
                        </p>
                    </div>
                    <div class="contact-card">
                        <h2>Alamat Perusahaan</h2>
                        <p>Ruko Oasis A08-26, Kalideres, Kec. Kalideres, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11840</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- ============================================ MODAL FORM LAMARAN ============================================ -->
    <div class="modal fade" id="jobApplyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                    <div>
                        <h5 class="modal-title fw-bold" id="applyJobTitle">Lamar Pekerjaan</h5>
                        <p class="mb-0 small" id="applyPosisi"></p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <!-- 
input type hidden adalah input yang tidak ditampilkan di form tapi dikirim ke server, biasanya digunakan untuk menyimpan data yang tidak perlu ditampilkan di form.
- Menyimpan `id_lowongan` yang dipilih user
- Diisi otomatis via JavaScript saat tombol "Lamar Sekarang" diklik
- Dikirim ke Controller saat form submit
- Digunakan untuk insert ke tabel `lamaran` -->
                <div class="modal-body p-4">
                    <form id="formLamar" action="<?= base_url('kandidat/store') ?>" method="post" enctype="multipart/form-data" class="row g-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_lowongan" id="applyLowonganId">

                        <!-- Nama Depan & Nama Belakang -->
                        <div class="col-md-6">
                            <label for="namadepan" class="form-label">Nama Depan</label>
                            <input type="text" class="form-control" id="namadepan" name="namadepan" required>
                        </div>
                        <div class="col-md-6">
                            <label for="namabelakang" class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control" id="namabelakang" name="namabelakang" required>
                        </div>

                        <!-- Email & Telepon -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" placeholder="08123456789" required>
                        </div>

                        <!-- Jenis Kelamin & Tanggal Lahir -->
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="lakiLaki" value="Laki-laki" required>
                                    <label class="form-check-label" for="lakiLaki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" required>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>

                        <!-- Domisili -->
                        <div class="col-12">
                            <label for="domisili" class="form-label">Domisili</label>
                            <textarea class="form-control" id="domisili" name="domisili" rows="2" required></textarea>
                        </div>

                        <!-- Pendidikan Terakhir & Sumber Rekrutmen -->
                        <div class="col-md-6">
                            <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                            <input type="text" class="form-control" id="pendidikan_terakhir" name="pendidikan_terakhir" placeholder="S1 Teknik Informatika" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sumber_rekrutmen" class="form-label">Dari Mana Anda Tahu Lowongan Ini?</label>
                            <select id="sumber_rekrutmen" name="sumber_rekrutmen" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="Referensi">Referensi Teman/Keluarga</option>
                                <option value="LinkedIn">LinkedIn</option>
                                <option value="JobStreet">JobStreet</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Keahlian -->
                        <div class="col-12">
                            <label for="keahlian" class="form-label">Keahlian</label>
                            <textarea class="form-control" id="keahlian" name="keahlian" rows="2" placeholder="PHP, JavaScript, MySQL, dll" required></textarea>
                        </div>

                        <!-- Pengalaman Kerja (Sederhana - Textarea) -->
                        <div class="col-12">
                            <label for="pengalaman_kerja" class="form-label">Pengalaman Kerja</label>
                            <small class="text-muted d-block mb-2">Contoh: Software Developer di PT ABC (2020-2023) | Web Developer di PT XYZ (2018-2020)</small>
                            <textarea class="form-control" id="pengalaman_kerja" name="pengalaman_kerja" rows="4"
                                placeholder="Tuliskan pengalaman kerja Anda, pisahkan dengan | jika lebih dari satu" required></textarea>
                        </div>

                        <!-- Upload CV -->
                        <div class="col-12">
                            <label for="dokumen_cv" class="form-label">Upload CV (PDF Only, Max 2MB)</label>
                            <input type="file" class="form-control" id="dokumen_cv" name="dokumen_cv" accept=".pdf,application/pdf" required>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" form="formLamar" class="btn btn-warning">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Lamaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ FOOTER ============================================ -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> BUYMORE. All rights reserved.</p>
        </div>
    </footer>

    <!-- ============================================ JAVASCRIPT ============================================ -->
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript Sederhana untuk Form Lamaran -->
    <script>
        // Fungsi untuk set ID lowongan ke form lamaran
        function setLowonganId(id, judul, posisi) {
            document.getElementById('applyLowonganId').value = id;
            document.getElementById('applyJobTitle').textContent = 'Lamar: ' + judul;
            document.getElementById('applyPosisi').textContent = posisi;
        }
    </script>
</body>

</html>