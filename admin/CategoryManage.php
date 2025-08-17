<?php
include("config.php");

// --- Delete Logic when delete link is clicked --- 
if (isset($_GET['delete'])) {
    // id ko int me cast, basic safety
    $delete_id = (int) $_GET['delete'];

    // 1) Pehle image ka naam nikaal lo
    $img = null;
    if ($stmt = mysqli_prepare($con, "SELECT category_image FROM categories WHERE id = ?")) {
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $img);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    // 2) Agar image hai to file delete karo
    if (!empty($img)) {
        // path ko safe banane ke liye basename
        $safeName = basename($img);
        $filePath = __DIR__ . "/upload/categories/" . $safeName;

        if (is_file($filePath)) {
            @unlink($filePath); // @ lagaya hai taaki error screen pe na aaye
        }
    }

    // 3) Ab DB se row delete karo (prepared statement se)
    if ($stmt = mysqli_prepare($con, "DELETE FROM categories WHERE id = ?")) {
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: CategoryManage.php?msg=<div class='alert alert-success'>Category & image deleted.</div>");
    exit;
}

// --- Fetch All Categories ---
$result = mysqli_query($con, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Manage Categories | House key</title>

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
    <?php include("header.php"); ?>
    <!-- /Sidebar -->

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Categories</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Manage Categories</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->



                <h4><a href="categoryadd.php">➕ Add New Category</a></h4>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="header-title mt-0 mb-4">Manage Categories</h4>
                            <?php 
											if(isset($_GET['msg']))	
											echo $_GET['msg'];	
										?>

                            <table id="selection-datatable" class="table table-striped dt-responsive nowrap">
                                <thead>
                                    <tr>
                                        <!-- <th>P ID</th> -->
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Category Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>


                                <tbody>
                                    <?php
                                        if(mysqli_num_rows($result) > 0){
                                            while($row = mysqli_fetch_assoc($result)){ ?>

                                    <tr>
                                        <!-- <td><?php echo $row['0']; ?></td> -->
                                        <td>
                                            <?php echo $row['id']; ?>
                                        </td>
                                        <td>
                                            <?php if($row['category_image'] != ''){ ?>
                                            <img src="upload/categories/<?php echo $row['category_image']; ?>"
                                                width="70" height="70">
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php echo $row['category_name']; ?>
                                        </td>

                                        <td><a href="categoryedit.php?id=<?php echo $row['id']; ?>"><button
                                                    class="btn btn-info">Edit</button></a>
                                            <a href="CategoryManage.php?delete=<?php echo $row['id']; ?>"><button
                                                    class="btn btn-danger"
                                                    onclick="return confirm('Are you sure?');">Delete</button></a>
                                        </td>
                                    </tr>
                                    <?php
                                        	}	} 
												?>
                                </tbody>
                            </table>

                        </div> <!-- end card body-->
                    </div> <!-- end card -->
                </div><!-- end col-->
            </div>
            <!-- end row-->

        </div>
    </div>
    <!-- /Main Wrapper -->


    <!-- jQuery -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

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
    