<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Post</title>
  <link href="/assets/vendors/bootstrap/css/bootstrap.css" rel="stylesheet">
  <link href="/assets/vendors/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

    <?php
    if (isset($_GET['id'])) {
      $id = intval($_GET['id']);
      $result = $conn->query("SELECT * FROM posts WHERE id = $id");

      if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
        echo "
          <div class='card shadow-sm'>
            <div class='card-body'>
              <h2 class='card-title'>".htmlspecialchars($post['title'])."</h2>
              <p class='text-muted'>Published on ".$post['created_at']."</p>
              <hr>
              <div>".$post['content']."</div>
            </div>
          </div>
        ";
      } else {
        echo "<p class='text-danger'>Post not found!</p>";
      }
    }
    ?>
  </div>

  <script src="/assets/vendors/bootstrap/js/bootstrap.js"></script>
</body>
</html>
