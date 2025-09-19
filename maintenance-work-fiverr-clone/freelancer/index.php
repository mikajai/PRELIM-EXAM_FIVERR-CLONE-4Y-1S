<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
}

?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
<body>
  <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <h2 class="text-center mt-4">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Add Proposal Here!</h2>
      <div class="row">
        <div class="col-md-5">
          <div class="card mt-4 mb-4">
            <div class="card-body">
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <?php  
                  if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

                    if ($_SESSION['status'] == "200") {
                      echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
                    }

                    else {
                      echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
                    }

                  }
                  unset($_SESSION['message']);
                  unset($_SESSION['status']);
                  ?>
                  <h1 class="mb-4">Add Proposal Here!</h1>

                  <div class="row">
                    <div class="form-group col-md-12">
                      <label for="category_id">Category</label>
                      <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">Select a Category</option>
                        <?php 
                          $categories = $categoryObj->getAllCategories(); 
                          foreach ($categories as $category): 
                        ?>
                          <option value="<?= $category['category_id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="form-group col-md-12">
                      <label for="subcategory_id">Subcategory</label>
                      <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                        <option value="">Select a Subcategory</option>
                        <?php 
                          $subcategories = $categoryObj->getAllSubcategories();
                          foreach ($subcategories as $subcategory): 
                        ?>
                          <option value="<?= $subcategory['subcategory_id'] ?>" data-category="<?= $subcategory['category_id'] ?>">
                            <?= htmlspecialchars($subcategory['subcategory_name']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="form-group col-md-12">
                      <label for="description">Description</label>
                      <input type="text" class="form-control" name="description" required>
                    </div>

                    <div class="form-group col-md-12">
                      <label for="min_price">Minimum Price</label>
                      <input type="number" class="form-control" name="min_price" required>
                    </div>

                    <div class="form-group col-md-12">
                      <label for="max_price">Max Price</label>
                      <input type="number" class="form-control" name="max_price" required>
                    </div>

                    <div class="form-group col-md-12">
                      <label for="image">Image</label>
                      <input style="height: auto;" type="file" class="form-control" name="image" required>
                    </div>

                    <div class="form-group col-md-12">
                      <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn">
                    </div>
                  </div>

                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <?php $getProposals = $proposalObj->getProposals(); ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>"><?php echo $proposal['username']; ?></a></h2>
              
              <p><strong>Category:</strong> <?php echo htmlspecialchars($proposal['category_name']); ?></p>
              <p><strong>Subcategory:</strong> <?php echo htmlspecialchars($proposal['subcategory_name']); ?></p>


              <img src="<?php echo 'core/images/' . $proposal['image']; ?>" alt="" style="width: 720px; height: auto;">
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo $proposal['description']; ?></p>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const categorySelect = document.getElementById('category_id');
      const subcategorySelect = document.getElementById('subcategory_id');
      const allSubcategories = Array.from(subcategorySelect.options);

      categorySelect.addEventListener('change', () => {
        const selectedCategory = categorySelect.value;
        subcategorySelect.innerHTML = '<option value="" selected>-- Select a Subcategory --</option>';
        allSubcategories.forEach(option => {
          if (option.dataset.category === selectedCategory) {
            subcategorySelect.appendChild(option);
          }
        });
        subcategorySelect.value = "";
      });
    });
  </script>

</body>
</html>