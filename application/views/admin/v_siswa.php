<!--Counter Inbox-->
<?php
    $query      = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
    $query2     = $this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
    $jum_comment= $query2->num_rows();
    $jum_pesan  = $query->num_rows();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>RT RW (Kabupaten) | Data Penduduk</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shorcut icon" type="text/css" href="<?php echo base_url().'assets/images/favicon.png'?>">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url().'assets/bootstrap/css/bootstrap.min.css'?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url().'assets/font-awesome/css/font-awesome.min.css'?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url().'assets/plugins/datatables/dataTables.bootstrap.css'?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url().'assets/dist/css/AdminLTE.min.css'?>">
  <link rel="stylesheet" href="<?php echo base_url().'assets/dist/css/skins/_all-skins.min.css'?>">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'assets/plugins/toast/jquery.toast.min.css'?>"/>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php $this->load->view('admin/v_header'); ?>
  <?php $this->load->view('admin/v_aside'); ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <section class="content-header">
      <h1>Data Penduduk <small></small></h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Penduduk</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">

            <div class="box">
              <div class="box-header">
                <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal">
                  <span class="fa fa-plus"></span> Add Penduduk
                </a>
              </div>

              <div class="box-body">
                <table id="example1" class="table table-striped" style="font-size:13px;">
                  <thead>
                    <tr>
                      <th>Photo</th>
                      <th>Nama</th>
                      <th>Jenis Kelamin</th>
                      <th>Status</th>
                      <th style="text-align:right;">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                    foreach ($data->result_array() as $i) :
                      $id     = $i['siswa_id'];
                      $nama   = $i['siswa_nama'];
                      $jenkel = $i['siswa_jenkel']; // 'L' / 'P'
                      $status = isset($i['siswa_status']) && $i['siswa_status'] !== '' ? $i['siswa_status'] : 'WNI'; // default
                      $photo  = $i['siswa_photo'];
                  ?>
                    <tr>
                      <?php if (empty($photo)): ?>
                        <td><img width="40" height="40" class="img-circle" src="<?php echo base_url().'assets/images/user_blank.png';?>"></td>
                      <?php else: ?>
                        <td><img width="40" height="40" class="img-circle" src="<?php echo base_url().'assets/images/'.$photo;?>"></td>
                      <?php endif; ?>

                      <td><?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?></td>

                      <?php if ($jenkel === 'L'): ?>
                        <td>Laki-Laki</td>
                      <?php else: ?>
                        <td>Perempuan</td>
                      <?php endif; ?>

                      <td><?php echo ($status === 'WNA') ? 'WNA' : 'WNI'; ?></td>

                      <td style="text-align:right;">
                        <a class="btn" data-toggle="modal" data-target="#ModalEdit<?php echo $id;?>"><span class="fa fa-pencil"></span></a>
                        <a class="btn" data-toggle="modal" data-target="#ModalHapus<?php echo $id;?>"><span class="fa fa-trash"></span></a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div><!-- /.box-body -->
            </div><!-- /.box -->

          </div><!-- /.box wrapper -->
        </div><!-- /.col -->
      </div><!-- /.row -->
    </section><!-- /.content -->
  </div><!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs"><b>Version</b> 1.0</div>
    <strong>Copyright &copy; 2021 <a href="https://nand.cloud">NAND</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>
              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>
                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-user bg-yellow"></i>
              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>
                <p>New phone +1(800)555-1234</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>
              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>
                <p>nora@example.com</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-file-code-o bg-green"></i>
              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>
                <p>Execution time 5 seconds</p>
              </div>
            </a>
          </li>
        </ul>

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="label label-danger pull-right">70%</span>
              </h4>
              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Update Resume
                <span class="label label-success pull-right">95%</span>
              </h4>
              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-success" style="width: 95%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Laravel Integration
                <span class="label label-warning pull-right">50%</span>
              </h4>
              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Back End Framework
                <span class="label label-primary pull-right">68%</span>
              </h4>
              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
              </div>
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>

      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>
            <p>Some information about this general settings option</p>
          </div>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Allow mail redirect
              <input type="checkbox" class="pull-right" checked>
            </label>
            <p>Other sets of options are available</p>
          </div>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Expose author name in posts
              <input type="checkbox" class="pull-right" checked>
            </label>
            <p>Allow the user to show his name in blog posts</p>
          </div>

          <h3 class="control-sidebar-heading">Chat Settings</h3>
          <div class="form-group">
            <label class="control-sidebar-subheading">
              Show me as online
              <input type="checkbox" class="pull-right" checked>
            </label>
          </div>
          <div class="form-group">
            <label class="control-sidebar-subheading">
              Turn off notifications
              <input type="checkbox" class="pull-right">
            </label>
          </div>
          <div class="form-group">
            <label class="control-sidebar-subheading">
              Delete chat history
              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
            </label>
          </div>
        </form>
      </div>
    </div>
  </aside>
  <div class="control-sidebar-bg"></div>
</div><!-- ./wrapper -->

<!-- Modal Add Penduduk -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><span class="fa fa-close"></span></span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Add Penduduk</h4>
      </div>
      <form class="form-horizontal" action="<?php echo base_url().'admin/siswa/simpan_siswa'?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">

          <div class="form-group">
            <label class="col-sm-4 control-label">Nama</label>
            <div class="col-sm-7">
              <input type="text" name="xnama" class="form-control" placeholder="Nama" required>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Jenis Kelamin</label>
            <div class="col-sm-7">
              <div class="radio radio-info radio-inline">
                <input type="radio" id="addJenkelL" value="L" name="xjenkel" checked>
                <label for="addJenkelL"> Laki-Laki </label>
              </div>
              <div class="radio radio-info radio-inline">
                <input type="radio" id="addJenkelP" value="P" name="xjenkel">
                <label for="addJenkelP"> Perempuan </label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Status</label>
            <div class="col-sm-7">
              <div class="radio radio-info radio-inline">
                <input type="radio" id="addStatusWNI" value="WNI" name="siswa_status" checked>
                <label for="addStatusWNI"> WNI </label>
              </div>
              <div class="radio radio-info radio-inline">
                <input type="radio" id="addStatusWNA" value="WNA" name="siswa_status">
                <label for="addStatusWNA"> WNA </label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Photo</label>
            <div class="col-sm-7">
              <input type="file" name="filefoto"/>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-flat" id="simpan">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Penduduk -->
<?php foreach ($data->result_array() as $i) :
  $id     = $i['siswa_id'];
  $nama   = $i['siswa_nama'];
  $jenkel = $i['siswa_jenkel'];
  $status = isset($i['siswa_status']) && $i['siswa_status'] !== '' ? $i['siswa_status'] : 'WNI';
  $photo  = $i['siswa_photo'];
?>
<div class="modal fade" id="ModalEdit<?php echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><span class="fa fa-close"></span></span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Edit Penduduk</h4>
      </div>
      <form class="form-horizontal" action="<?php echo base_url().'admin/siswa/update_siswa'?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="kode" value="<?php echo $id;?>"/>
          <input type="hidden" value="<?php echo $photo;?>" name="gambar">

          <div class="form-group">
            <label class="col-sm-4 control-label">Nama</label>
            <div class="col-sm-7">
              <input type="text" name="xnama" value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');?>" class="form-control" placeholder="Nama" required>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Jenis Kelamin</label>
            <div class="col-sm-7">
              <div class="radio radio-info radio-inline">
                <input type="radio" id="editJenkelL_<?php echo $id;?>" value="L" name="xjenkel" <?php echo ($jenkel==='L'?'checked':'');?>>
                <label for="editJenkelL_<?php echo $id;?>"> Laki-Laki </label>
              </div>
              <div class="radio radio-info radio-inline">
                <input type="radio" id="editJenkelP_<?php echo $id;?>" value="P" name="xjenkel" <?php echo ($jenkel==='P'?'checked':'');?>>
                <label for="editJenkelP_<?php echo $id;?>"> Perempuan </label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Status</label>
            <div class="col-sm-7">
              <div class="radio radio-info radio-inline">
                <input type="radio" id="editStatusWNI_<?php echo $id;?>" value="WNI" name="siswa_status" <?php echo ($status==='WNI'?'checked':'');?>>
                <label for="editStatusWNI_<?php echo $id;?>"> WNI </label>
              </div>
              <div class="radio radio-info radio-inline">
                <input type="radio" id="editStatusWNA_<?php echo $id;?>" value="WNA" name="siswa_status" <?php echo ($status==='WNA'?'checked':'');?>>
                <label for="editStatusWNA_<?php echo $id;?>"> WNA </label>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-4 control-label">Photo</label>
            <div class="col-sm-7">
              <input type="file" name="filefoto"/>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-flat" id="simpan">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach;?>

<!-- Modal Hapus Penduduk -->
<?php foreach ($data->result_array() as $i) :
  $id    = $i['siswa_id'];
  $nama  = $i['siswa_nama'];
  $photo = $i['siswa_photo'];
?>
<div class="modal fade" id="ModalHapus<?php echo $id;?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><span class="fa fa-close"></span></span>
        </button>
        <h4 class="modal-title" id="myModalLabel">Hapus Penduduk</h4>
      </div>
      <form class="form-horizontal" action="<?php echo base_url().'admin/siswa/hapus_siswa'?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="kode" value="<?php echo $id;?>"/>
          <input type="hidden" value="<?php echo $photo;?>" name="gambar">
          <p>Apakah Anda yakin mau menghapus <b><?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');?></b> ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-flat" id="simpan">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach;?>

<!-- Scripts -->
<script src="<?php echo base_url().'assets/plugins/jQuery/jquery-2.2.3.min.js'?>"></script>
<script src="<?php echo base_url().'assets/bootstrap/js/bootstrap.min.js'?>"></script>
<script src="<?php echo base_url().'assets/plugins/datatables/jquery.dataTables.min.js'?>"></script>
<script src="<?php echo base_url().'assets/plugins/datatables/dataTables.bootstrap.min.js'?>"></script>
<script src="<?php echo base_url().'assets/plugins/slimScroll/jquery.slimscroll.min.js'?>"></script>
<script src="<?php echo base_url().'assets/plugins/fastclick/fastclick.js'?>"></script>
<script src="<?php echo base_url().'assets/dist/js/app.min.js'?>"></script>
<script src="<?php echo base_url().'assets/dist/js/demo.js'?>"></script>
<script type="text/javascript" src="<?php echo base_url().'assets/plugins/toast/jquery.toast.min.js'?>"></script>

<script>
  $(function () {
    $("#example1").DataTable();
  });
</script>

<?php if($this->session->flashdata('msg')=='error'):?>
<script type="text/javascript">
  $.toast({
    heading: 'Error',
    text: "Terjadi kesalahan.",
    showHideTransition: 'slide',
    icon: 'error',
    hideAfter: false,
    position: 'bottom-right',
    bgColor: '#FF4859'
  });
</script>

<?php elseif($this->session->flashdata('msg')=='success'):?>
<script type="text/javascript">
  $.toast({
    heading: 'Success',
    text: "Penduduk berhasil disimpan.",
    showHideTransition: 'slide',
    icon: 'success',
    hideAfter: false,
    position: 'bottom-right',
    bgColor: '#7EC857'
  });
</script>

<?php elseif($this->session->flashdata('msg')=='info'):?>
<script type="text/javascript">
  $.toast({
    heading: 'Info',
    text: "Penduduk berhasil diupdate.",
    showHideTransition: 'slide',
    icon: 'info',
    hideAfter: false,
    position: 'bottom-right',
    bgColor: '#00C9E6'
  });
</script>

<?php elseif($this->session->flashdata('msg')=='success-hapus'):?>
<script type="text/javascript">
  $.toast({
    heading: 'Success',
    text: "Penduduk berhasil dihapus.",
    showHideTransition: 'slide',
    icon: 'success',
    hideAfter: false,
    position: 'bottom-right',
    bgColor: '#7EC857'
  });
</script>
<?php endif;?>

</body>
</html>
