<?php 
include 'header.php';
include 'fetchclass.php';
include 'queueclass.php';
$id = $_SESSION['user_id'];

$fetch = new Fetch();
$queue = new Queue();
$patients = $fetch->getById("queue_numbers",$id);

$message = "";

if(isset($_POST['request'])){
	

    $result = $queue->requestNumber($id);

    if(is_numeric($result))
    {

					$_SESSION['Request'] = "Congratuation for requesting a number";
					echo "<script>window.location='my_queue.php';</script>"; 
    }
    else
    {
        $message = "<div class='alert alert-warning'>
                        $result
                    </div>";
    }
}

?>

<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index.php">Home</a>
							</li>
							<li class="active">My Queue</li>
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
								My Queue
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<?php

                                    if(isset($_SESSION['Request'])){

                                    ?>

                                    <div class="alert alert-block alert-success">
									<button type="button" class="close" data-dismiss="alert">
										<i class="ace-icon fa fa-times"></i>
									</button>

									<i class="ace-icon fa fa-check green"></i>

                                        <?php 
                                            echo $message;
                                            unset($_SESSION['Request']);
											
                                        ?>	

                                    

                                    <?php
                                        
                                    }
									

                                    ?></div>
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								
									<div class="space-6"></div> 
									<form action="my_queue.php" method="POST">
									<button type="submit" name="request" class="btn btn-sm btn-info no-radius" >
													<i class="ace-icon fa fa-share"></i> REQUEST NUMBER</button>
										</form>
									<div class="space-6"></div>
									
										<table class="table table-stripped">
											<thead>
											<tr>
												<th>#No</th>
												<th>Queue Number</th>
												<th>Date</th>
												<th>Status</th>
												<th>Action</th>
												
												
											</tr>
											</thead>
											<tbody>

											<?php
											$no = 1;
											if($patients)
												{
													foreach($patients as $patient)
													{
														?>
														<tr>
															<td><?php echo $no; ?></td>
															<td><?php echo "A00".$patient['queue_number']; ?></td>
															<td><?php echo $patient['queue_date']; ?></td>
															<td><?php echo $patient['status']; ?></td>
															<td><a href="cancel.php?queue_id=<?php echo $patient['queue_id']; ?>" onclick="return confirm('Are you sure you want to cancel request?');" class="btn btn-danger">Cancel</a></td>
														</tr>
														<?php
														$no++;
													}
												}
												
												else
												{
													?>
													<tr>
														<td><?php echo "No queue infomation."?></td>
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

			