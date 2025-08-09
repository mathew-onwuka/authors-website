<?php 
// ob_start();
// session_start();
$page_title = "Messages | Hattus Books";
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
								<h4 style="text-align: center; font-weight: bold;">MESSAGES</h4>
								</div>
			
	
		<div class="panel-body no-padding">

			<div class="form-group col-md-12">
				<table class='table table-striped'>
										<thead>
											<tr>
												<th>Name</th>
												<th>Email</th>
												<th>Message</th>
												<th>Date</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td>Name(data)</td>
												<td>Email(data)</td>
												<td>Message(data)</td>
												<td>Date(data)</td>
											</tr>
										</tbody>
				</table>
            </div>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		<!-- END MAIN -->
<?php require 'includes/footer.php'; ?>

