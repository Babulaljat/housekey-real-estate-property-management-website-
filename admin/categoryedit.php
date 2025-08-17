<?php
include("config.php");

// ----------------------------------------------
// 1️⃣  Get current category data (by id)
// ----------------------------------------------
if(!isset($_GET['id'])){
   die("Invalid Request");
}
$id   = $_GET['id'];
$data = mysqli_query($con,"SELECT * FROM categories WHERE id = '$id'");
$category = mysqli_fetch_assoc($data);

if(!$category){
   die("Category not found");
}

// ----------------------------------------------
// 2️⃣  Update logic when form is submitted
// ----------------------------------------------
if(isset($_POST['update'])){
    $category_name = mysqli_real_escape_string($con, $_POST['category_name']);

    // If new image selected
    if(!empty($_FILES['category_image']['name'])){
        $image_name = $_FILES['category_image']['name'];
        $tmp_name   = $_FILES['category_image']['tmp_name'];
        $folder     = "upload/categories/".$image_name;
        move_uploaded_file($tmp_name, $folder);
    } else {
        // keep old image if not uploading a new one
        $image_name = $category['category_image'];
    }

    $update_sql = "UPDATE categories 
                   SET category_name='$category_name', category_image='$image_name'
                   WHERE id='$id'";

    if(mysqli_query($con, $update_sql)){
        $msg = "Category updated successfully!";
        // refresh updated data to show in form
        $data = mysqli_query($con,"SELECT * FROM categories WHERE id = '$id'");
        $category = mysqli_fetch_assoc($data);
    } else {
        $msg = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Edit Category</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="assets/css/feathericon.min.css">

    <!-- Datatables CSS -->
    <link rel="stylesheet" href="assets/plugins/datatables/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/select.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/datatables/buttons.bootstrap4.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
</head>

<body>

    <!-- Main Wrapper -->


    <!-- Header -->
			<?php include("header.php");?>	
    <!-- /Sidebar -->

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">State</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Categories Add</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <!-- Categories add section -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="card-title mb-0">Edit Category</h1>
                                <small class="text-muted">Update category name and image</small>
                            </div>
                            <a href="CategoryManage.php" class="btn btn-light">
                                ⬅ Back to Manage
                            </a>
                        </div>

                        <?php if (isset($msg) && $msg !== ''): ?>
                        <div class="px-4 pt-3">
                            <div class="alert alert-info mb-0">
                                <?php echo $msg; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <form method="post" enctype="multipart/form-data" id="update_product">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-8">

                                        <h5 class="card-title">Category Details</h5>

                                        <!-- Category Name -->
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Category Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-9">
                                                <input class="form-control" type="text" name="category_name"
                                                    value="<?php echo htmlspecialchars($category['category_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                    required>
                                            </div>
                                        </div>

                                        <!-- Current Image -->
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Current Image</label>
                                            <div class="col-lg-9">
                                                <?php if (!empty($category['category_image'])): ?>
                                                <img src="upload/categories/<?php echo htmlspecialchars($category['category_image'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="Category Image" width="100" class="img-thumbnail mb-2">
                                                <?php else: ?>
                                                <p class="text-muted mb-2">No image uploaded.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Change Image -->
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-form-label">Change Image (optional)</label>
                                            <div class="col-lg-9">
                                                <input type="file" name="category_image" accept="image/*"
                                                    class="form-control-file">
                                                <small class="form-text text-muted">Allowed: JPG, PNG, GIF (optimize
                                                    size for faster load)</small>
                                            </div>
                                        </div>

                                        <!-- (Optional) keep the old image name hidden if your update logic needs it -->
                                        <?php if (!empty($category['category_image'])): ?>
                                        <input type="hidden" name="old_image"
                                            value="<?php echo htmlspecialchars($category['category_image'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php endif; ?>

                                    </div>
                                </div>

                                <div class="text-left mt-3">
                                    <input type="submit" class="btn btn-primary" value="Update Category" name="update">
                                    <a href="CategoryManage.php" class="btn btn-outline-secondary ml-2">Cancel</a>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!----End add section  --->

        </div>
    </div>
    <!-- /Main Wrapper -->
    <!---
			
			
			
			---->

    <!-- jQuery -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Datatables JS -->
    <!-- Datatables JS -->
    <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables/dataTables.responsive.min.js"></script>
    <script src="assets/plugins/datatables/responsive.bootstrap4.min.js"></script>

    <script src="assets/plugins/datatables/dataTables.select.min.js"></script>

    <script src="assets/plugins/datatables/dataTables.buttons.min.js"></script>
    <script src="assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
    <script src="assets/plugins/datatables/buttons.html5.min.js"></script>
    <script src="assets/plugins/datatables/buttons.flash.min.js"></script>
    <script src="assets/plugins/datatables/buttons.print.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

</body>

</html>