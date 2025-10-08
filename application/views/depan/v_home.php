<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Portal RT/RW (Kabupaten)</title>
    <link rel="shorcut icon" href="<?php echo base_url().'theme/images/smk.png'?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/bootstrap.min.css'?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/font-awesome.min.css'?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/simple-line-icons.css'?>">
    <!-- Slider / Carousel -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/slick.css'?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/slick-theme.css'?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/owl.carousel.min.css'?>">
    <!-- Main CSS -->
    <link href="<?php echo base_url().'theme/css/style.css'?>" rel="stylesheet">
    <?php
        function limit_words($string, $word_limit){
            $words = explode(" ", trim(strip_tags($string)));
            return implode(" ", array_slice($words, 0, $word_limit));
        }
    ?>
</head>

<body>
    <!--============================= NAVBAR =============================-->
    <div data-toggle="affix">
        <div class="container nav-menu2" style="padding-right: 30px;">
            <div class="row">
                <div class="col-md-12">
                    <nav class="navbar navbar2 navbar-toggleable-md navbar-light bg-faded">
                        <button class="navbar-toggler navbar-toggler2 navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarNavDropdown">
                            <span class="icon-menu"></span>
                        </button>
                        <a href="<?php echo site_url('');?>" class="navbar-brand nav-brand2">
                            <img class="img img-responsive" width="50" src="<?php echo base_url().'theme/images/smk.png'?>" alt="Logo RT/RW">
                        </a>
                        <p style="margin-left:10px;font-size:12px;margin-top:16px;">Portal RT/RW (Kabupaten)</p>

                        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('');?>">Beranda</a></li>
                                <!-- Tetap pakai route lama agar tidak memutus routing, hanya labelnya yang RT/RW -->
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('programstudi');?>">Layanan Warga</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('artikel');?>">Berita</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('pengumuman');?>">Pengumuman</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('agenda');?>">Agenda</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('galeri');?>">Galeri</a></li>
                                <!-- route 'guru' dipakai untuk halaman Pengurus -->
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('guru');?>">Pengurus</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('download');?>">Unduhan</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?php echo site_url('contact');?>">Kontak</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!--============================= HERO / SLIDER =============================-->
    <section>
        <div class="slider_img layout_two">
            <div id="carousel" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carousel" data-slide-to="0" class="active"></li>
                    <li data-target="#carousel" data-slide-to="1"></li>
                    <li data-target="#carousel" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img class="d-block" style="opacity:0.2;" src="<?php echo base_url().'theme/images/slide.jpg'?>" alt="Slide 1">
                        <div class="carousel-caption d-md-block">
                            <div class="slider_title">
                                <h3 style="margin-bottom:10px">Selamat Datang di</h3>
                                <h2 style="margin-bottom:30px">Portal RT/RW (Kabupaten)</h2>
                                <p>Layanan administrasi warga, informasi kegiatan, dan kanal pengaduan.</p>
                                <div class="slider-btn" style="margin-top:20px">
                                    <a href="<?php echo site_url('programstudi');?>" class="btn btn-default" style="border:2px solid #ffffff;color:#FFFFFF;">Cek Layanan</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img class="d-block" style="opacity:0.2;" src="<?php echo base_url().'theme/images/slide-2.jpg'?>" alt="Slide 2">
                        <div class="carousel-caption d-md-block">
                            <h2> Layanan RT/RW: Surat Pengantar, Domisili, SKTM, dan lainnya </h2>
                            <br>
                            <div class="slider_title">
                                <div class="slider-btn">
                                    <a href="<?php echo site_url('programstudi');?>" class="btn btn-default" style="border:2px solid #ffffff;color:#FFFFFF;">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img class="d-block" style="opacity:0.2;" src="<?php echo base_url().'theme/images/slide-3.jpg'?>" alt="Slide 3">
                        <div class="carousel-caption d-md-block">
                            <div class="slider_title">
                                <h2> Pengumuman Penting untuk Warga RT/RW (Kabupaten) </h2>
                                <div class="slider-btn">
                                    <a href="<?php echo site_url('pengumuman');?>" class="btn btn-default" style="border:2px solid #ffffff;color:#FFFFFF;">Lihat Pengumuman</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
                    <i class="icon-arrow-left fa-slider" aria-hidden="true"></i>
                    <span class="sr-only">Sebelumnya</span>
                </a>
                <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
                    <i class="icon-arrow-right fa-slider" aria-hidden="true"></i>
                    <span class="sr-only">Berikutnya</span>
                </a>
            </div>
        </div>
    </section>

    <!--============================= ABOUT =============================-->
    <section class="clearfix about about-style2">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div>
                        <h2 style="text-align:center;">Tentang Portal RT/RW (Kabupaten)</h2>
                        <br>
                        <p style="text-align:center;">
                            Portal resmi RT/RW (Kabupaten) sebagai pusat informasi warga, layanan administrasi,
                            publikasi kegiatan, serta transparansi program kerja pengurus.
                        </p>
                        <br>
                        <img src="<?php echo base_url().'theme/images/sekolah.jpg'?>" class="img-fluid about-img" alt="Kantor Sekretariat">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--============================= BERITA / ARTIKEL =============================-->
    <section class="our_courses" style="background-color:#27665c;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 style="color:#fff;">Berita Terbaru</h2>
                </div>
            </div>
            <div class="row">
                <?php foreach ($berita->result() as $row) :?>
                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <div class="courses_box mb-4" style="background-color:#e2e1e2;">
                            <div class="course-img-wrap">
                                <img src="<?php echo base_url().'assets/images/'.$row->tulisan_gambar;?>" class="img-fluid" alt="thumbnail-berita">
                            </div>
                            <a href="<?php echo site_url('artikel/'.$row->tulisan_slug);?>" class="course-box-content" style="background-color:#FFFFFF;border:3px solid #565656; display:block; padding:12px;">
                                <h3 style="color:#333;text-align:center; font-size:18px; line-height:1.3;">
                                    <?php echo $row->tulisan_judul;?>
                                </h3>
                            </a>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12 text-center">
                    <a href="<?php echo site_url('artikel');?>" class="btn btn-default btn-courses">Lihat Semua Berita</a>
                </div>
            </div>
        </div>
    </section>

    <!--============================= PENGUMUMAN & AGENDA =============================-->
    <section class="event">
        <div class="container">
            <div class="row">
                <!-- Pengumuman -->
                <div class="col-lg-6">
                    <div class="event-img2">
                        <?php foreach ($pengumuman->result() as $row) :?>
                            <div class="row">
                                <div class="col-sm-3">
                                    <img src="<?php echo base_url().'theme/images/announcement-icon.jpg'?>" class="img-fluid" alt="ikon-pengumuman">
                                </div>
                                <div class="col-sm-9">
                                    <h3><a href="<?php echo site_url('pengumuman');?>"><?php echo $row->pengumuman_judul;?></a></h3>
                                    <span><?php echo $row->tanggal;?></span>
                                    <p><?php echo limit_words($row->pengumuman_deskripsi, 12).'...';?></p>
                                </div>
                            </div>
                        <?php endforeach;?>
                    </div>
                </div>

                <!-- Agenda -->
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-md-12">
                            <?php foreach ($agenda->result() as $row):?>
                                <div class="event_date">
                                    <div class="event-date-wrap">
                                        <p><?php echo date("d", strtotime($row->agenda_tanggal));?></p>
                                        <span><?php echo date("M. y", strtotime($row->agenda_tanggal));?></span>
                                    </div>
                                </div>
                                <div class="date-description">
                                    <h3><a href="<?php echo site_url('agenda');?>"><?php echo $row->agenda_nama;?></a></h3>
                                    <p><?php echo limit_words($row->agenda_deskripsi, 12).'...';?></p>
                                    <hr class="event_line">
                                </div>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--============================= FOOTER =============================-->
    <footer style="background-color:#27665c;">
        <div class="container">
            <div class="row">
                <!-- Logo & deskripsi -->
                <div class="col-md-3">
                    <div class="foot-logo">
                        <a href="<?php echo site_url();?>">
                            <img src="<?php echo base_url().'theme/images/smk.png'?>" class="img-fluid" alt="Logo RT/RW">
                        </a>
                        <p style="margin-top:10px;">
                            Portal RT/RW (Kabupaten) — Informasi & Layanan Warga.
                        </p>
                    </div>
                </div>

                <!-- Menu -->
                <div class="col-md-3">
                    <div class="sitemap">
                        <h3>Menu Utama</h3>
                        <ul>
                            <li><a href="<?php echo site_url();?>">Beranda</a></li>
                            <li><a href="<?php echo site_url('programstudi');?>">Layanan Warga</a></li>
                            <li><a href="<?php echo site_url('artikel');?>">Berita</a></li>
                            <li><a href="<?php echo site_url('galeri');?>">Galeri</a></li>
                            <li><a href="<?php echo site_url('contact');?>">Kontak</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Informasi -->
                <div class="col-md-3">
                    <div class="sitemap">
                        <h3>Informasi</h3>
                        <ul>
                            <li><a href="<?php echo site_url('pengumuman');?>">Pengumuman</a></li>
                            <li><a href="<?php echo site_url('agenda');?>">Agenda Kegiatan</a></li>
                            <li><a href="<?php echo site_url('download');?>">Unduhan</a></li>
                            <li><a href="<?php echo site_url('guru');?>">Pengurus</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="col-md-3">
                    <div class="address">
                        <h3>Hubungi Kami</h3>
                        <p><span>Alamat:</span> Jl. Sidotopo Wetan Baru No. 37 Surabaya, 60128</p>
                        <p>Email : rtrwkabupaten@gmail.com<br>Phone : 031-3764757</p>
                        <ul class="footer-social-icons">
                            <li><a href="#"><i class="fa fa-facebook fa-fb" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin fa-in" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter fa-tw" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram fa-ig" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </footer>

    <!--============================= SCRIPTS =============================-->
    <script src="<?php echo base_url().'theme/js/jquery.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/tether.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/bootstrap.min.js'?>"></script>
    <!-- Plugins -->
    <script src="<?php echo base_url().'theme/js/slick.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/waypoints.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/counterup.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/owl.carousel.min.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/validate.js'?>"></script>
    <script src="<?php echo base_url().'theme/js/tweetie.min.js'?>"></script>
    <!-- Subscribe -->
    <script src="<?php echo base_url().'theme/js/subscribe.js'?>"></script>
    <!-- Script JS -->
    <script src="<?php echo base_url().'theme/js/script.js'?>"></script>
</body>
</html>
