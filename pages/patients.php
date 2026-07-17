<?php 
include 'header.php';
include 'fetchclass.php';


$fetch = new Fetch();

$patients = $fetch->getAll("patients");

?>

<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index.php">Home</a>
							</li>
							<li class="active">Dashboard</li>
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
								Patients
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<?php
                                    if(isset($_SESSION['patient'])){
                                    ?>
                                    <div class="alert alert-block alert-success">
									<button type="button" class="close" data-dismiss="alert">
										<i class="ace-icon fa fa-times"></i>
									</button>

									<i class="ace-icon fa fa-check green"></i>
                                        <?php 
                                            echo $_SESSION['patient'];
                                            unset($_SESSION['patient']);
                                        ?>	
                                    <?php                                       
                                    }
                                    ?></div>
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								 
								
									<div class="space-6"></div>
									<button class="btn btn-sm btn-info no-radius" name="add" type="submit">
													<i class="ace-icon fa fa-share"></i>
																		 <a href="add_patient.php">ADD PATIENTS</a>
												</button>
									<div class="space-6"></div>
									
										<table class="table table-stripped">
											<thead>
											<tr>
												<th>#No</th>
												<th>Firstname</th>
												<th>Lastname</th>
												<th>Gender</th>
												
												<th colspan="2">Action</th>
											</tr>
											</thead>
											<tbody>

											<?php
											$no = 1;
											if($patients)
												{
													while($row = $patients->fetch_assoc())
													{
														?>
														<tr>
															<td><?php echo $no?></td>
															<td><?php echo $encrypt->decrypt($row['firstname'])?></td>
															<td><?php echo $encrypt->decrypt($row['lastname'])?></td>
															<td><?php echo $encrypt->decrypt($row['gender'])?></td>
															<td><a href="update_patient.php?patient=<?php echo $encrypt->encrypt($row['patient_id'])?>">Edit</a></td>
															<td><a href="delete_patient.php?patient_id=<?php echo $encrypt->encrypt($row['patient_id'])?>">Delete</a></td>
															
														</tr>

														<?php
														$no++;
														
													
													}
												}
												else
												{
													?>
													<tr>
														<td><?php echo "Hakuna data."?></td>
													</tr>
													<?php
												}
											?>

											
											
											
											</tbody>
										</table>

								<div class="hr hr32 hr-dotted"></div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
	
<?php include 'footer.php'?>

			