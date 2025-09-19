<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <title>Document</title>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php' ?>

    <div class="container-fluid">

        <div class="d-flex justify-content-center mt-4">
            <div class="message-box text-center" style="background-color: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 20px; width: 60%;">
                <h2>Category Management Section</h2>
                <?php  
                if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
                    $status = $_SESSION['status'] == "200" ? 'text-success' : 'text-danger';
                    echo "<h4 class='$status' style='font-size: 16px; margin-top: 4px;'>{$_SESSION['message']}</h4>";
                }
                unset($_SESSION['message']);
                unset($_SESSION['status']);
                ?>
            </div>
        </div>


        <div class="d-flex justify-content-center mt-5">
            <div style="background-color: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 30px; width: 90%;">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card shadow" style="border-radius: 10px;">
                            <div class="card-header text-white text-center" style="background-color: #015684ff;">
                                <h4 style="font-weight: 600; font-size: 1.5rem; color: #FFFFFF;">Add Category</h4>
                            </div>
                            <div class="card-body">
                                <form action="core/handleForms.php" method="POST">
                                    <div class="form-group">
                                        <label for="category_name">Category Name:</label>
                                        <input type="text" class="form-control" name="category_name" id="category_name" required>
                                    </div>
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary" name="insertCategoryBtn" style="width: auto;">
                                            Submit Category
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow" style="border-radius: 10px;">
                            <div class="card-header text-white text-center" style="background-color: #015684ff;">
                                <h4 style="font-weight: 600; font-size: 1.5rem; color: #FFFFFF;">Add Subcategory</h4>
                            </div>
                            <div class="card-body">
                                <form action="core/handleForms.php" method="POST">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="category_id">Select Category:</label>
                                            <select name="category_id" id="category_id" class="form-control" required>
                                                <option value="">-- Select a Category --</option>
                                                <?php 
                                                    $categories = $categoryObj->getAllCategories(); 
                                                    foreach ($categories as $category) {
                                                        echo "<option value='" . htmlspecialchars($category['category_id']) . "'>" . htmlspecialchars($category['category_name']) . "</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="subcategory_name">Subcategory Name:</label>
                                            <input type="text" class="form-control" name="subcategory_name" id="subcategory_name" required>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary" name="insertSubCategoryBtn" style="width: auto;">
                                            Submit Subcategory
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</body>
</html>
