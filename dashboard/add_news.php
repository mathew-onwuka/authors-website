<?php 
// ob_start();
// session_start();
$page_title = "Add News Update | Hattus Books";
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
								<h4 style="text-align: center; font-weight: bold;">ADD NEWS UPDATE</h4>
								</div>
			
	
		<div class="panel-body no-padding">
		<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this);">

			<div class="form-group col-md-7">
              <center><label>News Headline</label></center>
              <input type="text" class="form-control" placeholder="Enter news heading..." name=""><br>

              <center><label>Introductory Paragraph</label></center>
              <textarea class="form-control" rows="2"></textarea><br>

              <center><label>Last Paragraph</label></center>
              <textarea class="form-control" rows="2"></textarea><br>

              <center><label>Posted By</label></center>
              <input type="text" class="form-control" name=""><br>
            </div>

            <div class="form-group col-md-5">
              <center><label><span style="color: red; font-weight: bold;">Upload Image (Max 2MB)</span></label>
              <input type="file" required="true" id="image" name="image"><img src="" id="preview" style="border: 1px solid #ddd; box-shadow: 2px 1px 1px #000; border-radius: 2px;" alt="No File Chosen" width="120" height="120"></center><br>

              <center><label>Main-Body Paragraph</label></center>
              <textarea class="form-control" rows="11"></textarea><br>

              <button type="submit" class="btn btn-primary" name="submit">Submit</button>
              <button type="reset" class="btn btn-default">Reset</button>
            </div>

             

		</form>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		<!-- END MAIN -->
<?php require 'includes/footer.php'; ?>

