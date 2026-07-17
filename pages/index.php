<?php 
include 'header.php';
include 'fetchclass.php';


$fetch = new Fetch();

$served = $fetch->servedToday();
$waiting = $fetch->waitingToday();
$cancel = $fetch->cancelToday();
$user = $fetch->countUser();
$patients = $fetch->countPatients();
?>

<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index1.php">Home</a>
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
								Dashboard
								
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
                            <?php

                                    if(isset($_SESSION['welcome'])){

                                    ?>

                                    <div class="alert alert-block alert-success">
									<button type="button" class="close" data-dismiss="alert">
										<i class="ace-icon fa fa-times"></i>
									</button>

									<i class="ace-icon fa fa-check green"></i>

                                        <?php 
                                            echo $_SESSION['welcome']." ".$encrypt->decrypt($_SESSION['name'])." ".$encrypt->decrypt($_SESSION['sname']);
                                            unset($_SESSION['welcome']);
                                        ?>	
                                    

                                    <?php
                                        
                                    }

                                    ?></div>
							<div class="col-xs-9">
								<!-- PAGE CONTENT BEGINS -->
								
									<div class="space-6"></div>
                                    

                                    


                                    <div class="col-sm-6 col-lg-4 mb-4 ">
                                        <div class="card p-3 bg-primary">
                                            <figure class="mb-0 bg-primary">
                                            <blockquote class="blockquote">
                                                <p class="h3"> Patients</p>
                                                <?php 
                                                echo "<h2><center>$patients</center></h2>"; 
                                                ?>
                                            </blockquote>
                                            </figure>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-lg-4 mb-4 ">
                                        <div class="card p-3 bg-primary">
                                            <figure class="mb-0 bg-primary">
                                            <blockquote class="blockquote">
                                                <p class="h3"> Users</p>
                                                <?php 
                                                echo "<h2><center>$user</center></h2>"; 
                                                ?>
                                            </blockquote>
                                            </figure>
                                        </div>
                                    </div>

                                     <div class="col-sm-6 col-lg-4 mb-4 ">
                                        <div class="card p-3 bg-primary">
                                            <figure class="mb-0 bg-primary">
                                            <blockquote class="blockquote">
                                                <p class="h3">Patients Served</p>
                                                <?php 
                                                echo "<h2><center>$served</center></h2>"; 
                                                ?>
                                            </blockquote>
                                            </figure>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-lg-4 mb-4 ">
                                        <div class="card p-3 bg-primary">
                                            <figure class="mb-0 bg-primary">
                                            <blockquote class="blockquote">
                                                <p class="h3">Patients Waiting</p>
                                                <?php 
                                                echo "<h2><center>$waiting</center></h2>"; 
                                                ?>
                                            </blockquote>
                                            </figure>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-lg-4 mb-4 ">
                                        <div class="card p-3 bg-primary">
                                            <figure class="mb-0 bg-primary">
                                            <blockquote class="blockquote">
                                                <p class="h3">Cancelled</p>
                                                <?php 
                                                echo "<h2><center>$cancel</center></h2>"; 
                                                ?>
                                            </blockquote>
                                            </figure>
                                        </div>
                                    </div>

                                    


	
									
								
										
											
									

								
								<div class="hr hr32 hr-dotted"></div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
	
<?php include 'footer.php'?>

			