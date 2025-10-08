<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tentang • RT/RW (Kabupaten)</title>
    <link rel="shorcut icon" href="<?php echo base_url().'theme/images/smk.png'?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/bootstrap.min.css'?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/font-awesome.min.css'?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/simple-line-icons.css'?>">
    <!-- Owl / Slick -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/slick.css'?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/slick-theme.css'?>">
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/owl.carousel.min.css'?>">
    <!-- Main CSS -->
    <link href="<?php echo base_url().'theme/css/style.css'?>" rel="stylesheet">
</head>

<body>
    <!--============================= HEADER =============================-->
    <div data-toggle="affix" style="border-bottom:solid 1px #f2f2f2;">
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
                        <p style="margin-left:10px;font-size:12px;margin-top:16px;">RT RW (Kabupaten)</p>

                        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                            <?php $this->load->view('depan/v_nav'); ?>
                        </div>
                  </nav>
                </div>
              </div>
        </div>
    </div>

    <!--============================= ABOUT / WELCOME TITLE =============================-->
    <section class="welcome_about">
        <div class="container">
            <div class="row">
                <!-- Profil singkat -->
                <div class="col-md-7">
                    <h2>Profil RT/RW (Kabupaten)</h2>
                    <p style="text-align:justify;">
                        Portal RT/RW (Kabupaten) adalah pusat informasi warga, layanan administrasi, dan publikasi kegiatan.
                        Melalui laman ini, warga dapat mengetahui prosedur layanan, jadwal kegiatan lingkungan, serta pengumuman
                        resmi dari pengurus RT/RW.
                    </p>
                </div>
                <div class="col-md-3">
                    <!-- Biarkan path gambar lama agar tidak 404; ganti file di server bila sudah punya gambar baru -->
                    <img src="<?php echo base_url().'theme/images/program studi.jpg'?>" 
                         style="margin-left:20px;border-radius:50%;" class="img-fluid" alt="Ilustrasi layanan warga">
                </div>

                <!-- Layanan 1 -->
                <div class="col-md-4">
                    <br>
                    <img src="<?php echo base_url().'theme/images/adm kantor.jpg'?>" style="margin-right:20px" class="img-fluid" alt="Administrasi warga">
                </div>
                <div class="col-md-7">
                    <br>
                    <h2>Layanan Administrasi Warga</h2>
                    <p style="text-align:justify;">
                        Pengurus menyediakan layanan administrasi seperti:
                        Surat Pengantar RT/RW, Surat Keterangan Domisili, SKTM, pengantar SKCK, dan pendataan warga (KK/KTP).
                        Teknis pengajuan: siapkan berkas pendukung, ajukan ke ketua RT, lalu verifikasi ke RW bila diperlukan.
                    </p>
                </div>

                <!-- Layanan 2 -->
                <div class="col-md-7">
                    <br>
                    <h2>Layanan Izin & Rekomendasi</h2>
                    <p style="text-align:justify;">
                        Layanan rekomendasi/izin meliputi: Izin keramaian lingkungan, rekomendasi usaha (SKU),
                        pengantar nikah, serta surat keterangan lainnya sesuai kebutuhan warga. Proses mengikuti ketentuan pemerintah daerah.
                    </p>
                </div>
                <div class="col-md-4">
                    <br>
                    <img src="<?php echo base_url().'theme/images/akuntansi.jpg'?>" style="margin-left:20px;" class="img-fluid" alt="Izin keramaian dan rekomendasi">
                </div>

                <!-- Layanan 3 -->
                <div class="col-md-4">
                    <br>
                    <img src="<?php echo base_url().'theme/images/mulmed.jpg'?>" style="margin-right:20px" class="img-fluid" alt="Informasi kegiatan warga">
                </div>
                <div class="col-md-7">
                    <br>
                    <h2>Informasi & Kegiatan Warga</h2>
                    <p style="text-align:justify;">
                        Informasi jadwal kerja bakti, siskamling/ronda, musyawarah warga, serta program lingkungan
                        akan diumumkan melalui portal ini agar partisipasi warga semakin mudah dan transparan.
                    </p>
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
                            <img src="<?php echo base_url().'theme/images/smk.png'?>" class="img-fluid" alt="footer_logo">
                        </a>
                        <p><br>RT RW (Kabupaten)</p>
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
                            <li><a href="<?php echo site_url('guru');?>">Pengurus</a></li>
                            <li><a href="<?php echo site_url('visimisi');?>">Visi Misi</a></li>
                            <li><a href="<?php echo site_url('pengumuman');?>">Pengumuman</a></li>
                            <li><a href="<?php echo site_url('agenda');?>">Agenda</a></li>
                            <li><a href="<?php echo site_url('download');?>">Unduhan</a></li>
                        </ul>
                    </div>
                </div>
                <!-- Kontak -->
                <div class="col-md-3">
                    <div class="address">
                        <h3>Hubungi Kami</h3>
                        <p><span>Alamat: </span>Jl. Sidotopo Wetan Baru No. 37 Surabaya, 60128</p>
                        <p>Email : rtrwkabupaten@gmail.com<br> Phone : 0313764757</p>
                        <ul class="footer-social-icons">
                            <li><a href="#"><i class="fa fa-facebook fa-fb" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin fa-in" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter fa-tw" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram fa-ins" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div><!-- row -->
        </div><!-- container -->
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
