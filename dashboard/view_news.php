<?php 
// ob_start();
// session_start();
$page_title = "View All News | Hattus Books";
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
								<h4 style="text-align: center; font-weight: bold;">VIEW NEWS</h4>
								<center><p style="color: red;">You can also modify this content or choose to delete it.</p></center>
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
<!-- Fetch Image from DB -->
             <center><div><img src="../img/news1.jpg" style="border: 1px solid #000; height: 250px; width: 300px; display: block;"></div></center><br>

              <center><label><span style="color: red; font-weight: bold;">Change News Image-Cover (Max 2MB)</span></label>
              <input type="file" required="true" id="image" name="image"><img src="" id="preview" style="border: 1px solid #ddd; box-shadow: 2px 1px 1px #000; border-radius: 2px;" alt="No File Chosen" width="120" height="120"></center><br>

              <center><label>Main-Body Paragraph</label></center>
              <textarea class="form-control" rows="11"></textarea><br>

              <button type="submit" class="btn btn-primary" name="submit">Update</button>
              <button type="submit2" class="btn btn-default">Delete</button>
            </div>

             

		</form>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		<!-- END MAIN -->
<?php require 'includes/footer.php'; ?>

