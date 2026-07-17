<?php 
include 'header.php';
include 'fetchclass.php';
include 'queueclass.php';
$id = $_SESSION['user_id'];

$fetch = new Fetch();
$queue = new Queue();
$patients = $fetch->getQueueHistory($id);

$message = "";

if(isset($_POST['request'])){
	

    $result = $queue->requestNumber($id);

    if(is_numeric($result))
    {
        $message = "<div class='alert alert-success'>
                        Your Queue Number is <strong>$result</strong>
                    </div>";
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
							<li class="active">Queue History</li>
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
								Queue History
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								
									<div class="space-6"></div> 
									
									<div class="space-6"></div>
									
										<table class="table table-stripped">
											<thead>
											<tr>
												<th>#No</th>
												<th>Queue Number</th>
												<th>Date</th>
												<th>Status</th>
												
												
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

			