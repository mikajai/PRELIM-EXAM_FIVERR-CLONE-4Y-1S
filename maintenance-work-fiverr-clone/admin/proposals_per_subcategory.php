<?php require_once 'classloader.php'; ?>

<?php
$subcategory_id = $_GET['id'] ?? null;

if (!$subcategory_id) {
    echo "No subcategory selected.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Proposals by Subcategory</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
    body {
        font-family: "Arial";
    }
  </style>
</head>
<body>

    <?php include 'includes/navbar.php' ?>

    <div class="container mt-5">
    <?php $subcategory_name = $categoryObj->getSubcategoryName($subcategory_id); ?>
    <h2>Proposals in Subcategory: <?= htmlspecialchars($subcategory_name['subcategory_name']) ?></h2>

    <?php $proposals = $proposalObj->getProposalsBySubcategory($subcategory_id); ?>
    <?php if (empty($proposals)): ?>
        <div class="alert alert-info">No proposals found in this subcategory.</div>
    <?php else: ?>
        <?php foreach ($proposals as $proposal): ?>
        <div class="card shadow mt-4 mb-4">
            <div class="card-body">
            <h4><a href="other_profile_view.php?user_id=<?= htmlspecialchars($proposal['user_id']) ?>">
                <?= htmlspecialchars($proposal['username']) ?></a></h4>

            <p><strong>Category:</strong> <?= htmlspecialchars($proposal['category_name']) ?></p>
            <p><strong>Subcategory:</strong> <?= htmlspecialchars($proposal['subcategory_name']) ?></p>

            <?php if (!empty($proposal['image'])): ?>
                <img src="../freelancer/core/images/<?= htmlspecialchars($proposal['image']) ?>" alt="Proposal Image" style="max-width: 720px;" />
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($proposal['description'])) ?></p>
            <p><strong>Price:</strong> <?= number_format($proposal['min_price']) ?> - <?= number_format($proposal['max_price']) ?> PHP</p>

            <a href="#" class="btn btn-primary float-right">Check out services</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</body>
</html>
