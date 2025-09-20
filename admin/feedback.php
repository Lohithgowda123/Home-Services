<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['lssemsaid']==0)) {
header('location:logout.php');}
$sql="SELECT * from  tblfeedback ORDER BY id DESC";
$query = $dbh -> prepare($sql);
$query->execute();
$data=$query->fetchAll(PDO::FETCH_OBJ);
  ?>
<!DOCTYPE html>
<html>
<head>
  
  <title>Home services | Feedbacks</title>
    
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <?php include_once('includes/header.php');?>

 
<?php include_once('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>feedbacks</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">feedbacks</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
	
	<section class="content">
      <div class="container-fluid">
	  <table class="table table-bordered">
			<thead>
			<tr>
			<th>Person Name</th>
			<th>User Name</th>
			<th>Feedback</th>
			</tr>
			</thead>
	  <?php 
	  foreach($data as $value)
	  {$id=$value->pid; 
	  $s="SELECT * from  tblperson WHERE ID=:id";
$query1 = $dbh -> prepare($s);
$query1->bindParam(':id',$id,PDO::PARAM_STR);
$query1->execute();
$d=$query1->fetchAll(PDO::FETCH_OBJ);
foreach($d as $data1){
			?>
			<tbody>
			<tr>
			<td><?php echo $data1->Name;?></td>
			<td><?php echo $value->Name;?></td>
			<td><?php echo $value->feedback;?></td>
			</tr>
			</tbody>
<?php }
	  } ?>
	  </table>
	  </div>
	  </section>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- bs-custom-file-input -->
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<script type="text/javascript">
$(document).ready(function () {
  bsCustomFileInput.init();
});
</script>
</body>
</html>
