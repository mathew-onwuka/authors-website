<?php 
// ob_start();
// session_start();
$page_title = "Dashboard | Hattus Books";
require("includes/header.php");
// require 'functions.inc.php';
// require 'db.inc.php';

// // var_dump($_SESSION);

// if (isset($_SESSION['admin_id'])) {
//     $admin_id = $_SESSION['admin_id'];
//     $email =  $_SESSION['email'];
// } else {
//     header("Location:index.php");
// }
 ?>
					<div class="row">
						<div class="col-md-12">
							<!-- RECENT PURCHASES -->
							<div class="panel">
								<div class="panel-heading">
								<h4 style="text-align: center; text-transform: uppercase;">Click on any of the links below to proceed.</h4>
								</div>
			
	
		<div class="panel-body no-padding">
			<table class='table table-striped'>
										<thead>
											<tr>
												<th style="border: 3px solid skyblue; background-color: #ddd; font-family: tahoma; box-shadow: 2px 2px 1px #000;  text-align: center;"><a href="add_book.php"><span>Add New Book</span></a></th>

												<th style="border: 3px solid skyblue; box-shadow: 2px 2px 1px #000;font-family: tahoma; text-align: center;"><a href="add_news.php"><span>Add News Update</span></a></th>

												<th style="border: 3px solid skyblue; box-shadow: 2px 2px 1px #000; background-color: #ddd; font-family: tahoma; text-align: center;"><a href="message.php"><span>Messages</span></a></th>
											</tr>
											<tr>
												<th style="border: 3px solid skyblue; box-shadow: 2px 2px 1px #000;background-color: #ddd; font-family: tahoma; text-align: center;"><a href="all_books.php"><span>View All Books</span></a></th>

												<th style="border: 3px solid skyblue; box-shadow: 2px 2px 1px #000; font-family: tahoma;text-align: center;"><a href="all_news.php"><span>View All News </span></a></th>

												<th style="border: 3px solid skyblue; box-shadow: 2px 2px 1px #000; font-family: tahoma; background-color: #ddd; text-align: center;"><a href="logout.php"><span>Logout</span></a></th>
											</tr>
										</thead>									
									</table>
								</div>						
							</div>							
						</div>
					</div>
				</div>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		<!-- END MAIN -->
<?php require 'includes/footer.php'; ?>

