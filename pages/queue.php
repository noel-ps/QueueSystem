<?php 
include 'header.php';
include 'fetchclass.php';

$fetch = new Fetch();
$queue = $fetch->doctorQueue();

$message = "";


?>

<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index.php">Home</a>
							</li>
							<li class="active">Queue</li>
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
								Queue
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								
									<div class="space-6"></div> 
									
									<div class="space-6"></div>
									
										<table class="table table-bordered table-striped">
											<thead>
												<tr>
													<th>No</th>
													<th>Queue Number</th>
													<th>Patient Name</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>

											<tbody>

											<?php
											$no = 1;

											if($queue)
											{
												foreach($queue as $row)
												{
													?>
													<tr>
														<td><?= $no++; ?></td>
														<td>A<?= str_pad($row['queue_number'],3,'0',STR_PAD_LEFT); ?></td>
														<td><?= $encrypt->decrypt($row['firstname']).' '.$encrypt->decrypt($row['lastname']); ?></td>
														<td><?= $row['status']; ?></td>
														<td>
															<a href="call.php?queue_id=<?= $row['queue_id']; ?>" class="btn btn-info btn-sm">Call</a>
															<a href="served.php?queue_id=<?= $row['queue_id']; ?>" class="btn btn-success btn-sm">Served</a>
															<a href="cancel.php?queue_id=<?= $row['queue_id']; ?>" class="btn btn-danger btn-sm">Cancel</a>
														</td>
													</tr>
													<?php
												}
											}
											else
											{
												?>
												<tr>
													<td colspan="5" class="text-center">No patients in queue.</td>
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
	
<?php include '../pages/footer.php'?>

			