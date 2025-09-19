<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Document</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
  <style>
    body {
      font-family: "Arial";
     }
    .dropdown-submenu {
      position: relative;
    }
    .dropdown-submenu .dropdown-menu {
      top: 0;
      left: 100%;
      margin-top: -1px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand d-flex align-items-center" href="index.php" style="font-weight: 600; font-size: 1.5rem; color: #FFFFFF;">Admin Panel</a>

  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">

      <li class="nav-item">
        <a class="nav-link" href="index.php">Home</a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false">
          Categories
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <?php 
            $categories = $categoryObj->getAllCategories(); 
            foreach ($categories as $category): 
              $subcategories = $categoryObj->getSubcategoriesByCategoryId($category['category_id']); 
          ?>
            <div class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle" href="#">
                <?= htmlspecialchars($category['category_name']) ?>
              </a>
              <div class="dropdown-menu">
                <?php foreach ($subcategories as $subcategory): ?>
                  <a class="dropdown-item" href="proposals_per_subcategory.php?id=<?= $subcategory['subcategory_id'] ?>">
                    <?= htmlspecialchars($subcategory['subcategory_name']) ?>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="proposals.php">Freelancers Proposals</a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>

    </ul>
  </div>

</nav>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


<script>
  $('.dropdown-submenu a.dropdown-toggle').on("click", function(e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).next('.dropdown-menu').toggle();
  });

</script>

</body>
</html>

