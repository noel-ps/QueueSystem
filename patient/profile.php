<?php 
include 'header.php';
include 'fetchclass.php';

$encrypt = new Encryption();
$fetch = new Fetch();
$id = $_SESSION['user_id'];

$patient = $fetch->getPatientProfile($id);
?>

<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index1.php">Home</a>
							</li>
							<li class="active">Profile</li>
						</ul><!-- /.breadcrumb -->

						<div class="nav-search" id="nav-search">
							<form class="form-search">
								<span class="input-icon">
									<input type="text" placeholder="Search ..." class="nav-search-input" id="nav-search-input" autocomplete="off" />
									<i class="ace-icon fa fa-search nav-search-icon"></i>
								</span>
							</form>
						</div><!-- /.nav-search -->
					</div>

					<div class="page-content">

						<div class="page-header">
							<h1>
								Profile
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								
									<div class="space-6"></div>

                                    <table class="table table-bordered">



                                    <tr>
                                        <th>Full Name</th>
                                        <td><?php echo $encrypt->decrypt($patient['firstname'])." ".$encrypt->decrypt($patient['secondname'])." ".$encrypt->decrypt($patient['lastname']); ?></td>
                                    </tr>

                                    <tr>
                                        <th>Gender</th>
                                        <td><?php echo $encrypt->decrypt($patient['gender']); ?></td>
                                    </tr>


                                    <tr>
                                        <th>Phone</th>
                                        <td><?php echo $encrypt->decrypt($patient['phone']); ?></td>
                                    </tr>

                                    <tr>
                                        <th>Email</th>
                                        <td><?php echo $patient['email']; ?></td>
                                    </tr>


                                    </table>
                                    

								
								<div class="hr hr32 hr-dotted"></div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
	
<?php include '../pages/footer.php'?>

			