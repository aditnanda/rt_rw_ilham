<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>About</title>
    <link rel="shorcut icon" href="<?php echo base_url().'theme/images/smk.png'?>">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/bootstrap.min.css'?>">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/font-awesome.min.css'?>">
    <!-- Simple Line Font -->
    <link rel="stylesheet" href="<?php echo base_url().'theme/css/simple-line-icons.css'?>">
    <!-- Owl Carousel -->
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
                        
                        <a href="<?php echo site_url('');?>" class="navbar-brand nav-brand2"><img class="img img-responsive" width="50px;" src="<?php echo base_url().'theme/images/smk.png'?>"></a>
                        <p style="margin-left: 10px;font-size: 12px;margin-top: 16px;">RT RW (Kabupaten)</p>

                        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
                        <?php
                          $this->load->view('depan/v_nav');
                          ?>
                    </div>
                  </nav>
                </div>
              </div>
            </div>
          </div>
      <section>
</section>
<!--//END HEADER -->
<!--//END ABOUT IMAGE -->
<!--============================= WELCOME TITLE =============================-->
<section class="welcome_about">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
				<div>
					<h2 style="text-align:center;margin-bottom:100px;" >VISI DAN MISI</h2>
					</div>
			</div>
			
			<div class="col-md-7">
                <h2>VISI</h2>
                <p style="font-size:20px;">Unggul, cerdas, mandiri, berhaluan Ahlussunnah Wal Jama'ah.
                </p>
                
            </div>
			
			<div class="col-md-12">
			<br>
			</br>
				<br>
                <h2>MISI</h2>
                <p style="font-size:20px;">1. Menanamkan keimanan dan ketaqwaan melalui pembelajaran pendidikan agama.
				</p>
				<p style="font-size:20px;">2. Menyelenggarakan proses pembelajaran yang berorientasi pada peserta didik dan penguasaan kompetensi yang sesuai dengan kebutuhan DU/DI.
				</p>
				<p style="font-size:20px;">3. Menyelenggarakan pembelajaran aktif, inovatif, kreatif, efektif, dan menyenangkan.
				</p>
				<p style="font-size:20px;">4. Menyiapkan pendidik dan sumber daya pendidikan yang berkualitas dan bermanfaat bagi pengembangan potensi peserta didik.
				</p>
				<p style="font-size:20px;">5. Membina kemandirian peserta didik melalui kegiatan pembiasaan, kewirausahaan, dan pengembangan diri yang terencana dan berkesinambungan.
                </p>
                
            </div>
			   
        </div>
    </div>
</section>
        <!--============================= FOOTER =============================-->
        <footer style="background-color:#27665c;" >>
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="foot-logo">
                            <a href="<?php echo site_url();?>">
                                <img src="<?php echo base_url().'theme/images/smk.png'?>" class="img-fluid" alt="footer_logo">
                            </a>
                            <p><a href="http://www.smkwachidhasyim.sch.id/" target="_blank"></a><br>RT RW (Kabupaten)</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sitemap">
                                <h3>Menu Utama</h3>
                                <ul>
                                    <li><a href="<?php echo site_url();?>">Home</a></li>
                                    <li><a href="<?php echo site_url('programstudi');?>">Program Studi</a></li>
                                    <li><a href="<?php echo site_url('artikel');?>">Blog </a></li>
                                    <li><a href="<?php echo site_url('galeri');?>">Gallery</a></li>
                                    <li><a href="<?php echo site_url('contact');?>">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                          <div class="sitemap">
                              <h3>Akademik</h3>
                              <ul>
                                  <li><a href="<?php echo site_url('guru');?>">Guru</a></li>
                                  <li><a href="<?php echo site_url('visimisi');?>">Visi Misi </a></li>
                                  <li><a href="<?php echo site_url('pengumuman');?>">Pengumuman</a></li>
                                  <li><a href="<?php echo site_url('agenda');?>">Agenda</a></li>
                                  <li><a href="<?php echo site_url('download');?>">Download</a></li>
                              </ul>
                          </div>
                        </div>
                        <div class="col-md-3">
                            <div class="address">
                                <h3>Hubungi Kami</h3>
                                <p><span>Alamat: </span>Jl. Sidotopo Wetan Baru No. 37 Surabaya, 60128</p>
                                <p>Email : rtrwkabupaten@gmail.com 
                                    <br> Phone : 0313764757</p>
                                    <ul class="footer-social-icons">
                                        <li><a href="#"><i class="fa fa-facebook fa-fb" aria-hidden="true"></i></a></li>
                                        <li><a href="#"><i class="fa fa-linkedin fa-in" aria-hidden="true"></i></a></li>
                                        <li><a href="#"><i class="fa fa-twitter fa-tw" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!--//END FOOTER -->
                <!-- jQuery, Bootstrap JS. -->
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
