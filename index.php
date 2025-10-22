<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog Management System</title>

  <!-- Bootstrap CSS -->
  <link href="/assets/vendors/bootstrap/css/bootstrap.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="/assets/vendors/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- CKEditor CSS -->
  <link href="/assets/vendors/ckeditor5/ckeditor5.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-7 bg-white p-4 rounded shadow">
        <h1 class="text-center mb-4">📝 Blog Management System</h1>

        <!-- Blog Post Form -->
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <h5 class="card-title">Create a New Post</h5>
            <form action="add_post.php" method="POST">
              <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter blog title" required>
              </div>
              <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea id="content" name="content" class="form-control" rows="5" placeholder="Write your post here..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Publish
              </button>
            </form>
          </div>
        </div>

        <!-- Display All Blog Posts -->
        <div class="row g-3">
          <?php
          $sql = "SELECT * FROM posts ORDER BY created_at DESC";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo '
              <div class="col-12">
                <div class="card shadow-sm">
                  <div class="card-body">
                    <h5 class="card-title">'.htmlspecialchars($row['title']).'</h5>
                    <p class="card-text">'.substr(strip_tags($row['content']), 0, 100).'...</p>
                    <a href="view_post.php?id='.$row['id'].'" class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-eye"></i> View
                    </a>
                    <a href="delete_post.php?id='.$row['id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this post?\')">
                      <i class="bi bi-trash"></i> Delete
                    </a>
                  </div>
                </div>
              </div>';
            }
          } else {
            echo '<p class="text-center text-muted">No posts yet. Create one!</p>';
          }
          ?>
        </div>
      </div>
    </div>
  </div>

  <!-- JS Libraries -->
  <script src="/assets/vendors/jquery/jquery.min.js"></script>
  <script src="/assets/vendors/popper/popper.js"></script>
  <script src="/assets/vendors/bootstrap/js/bootstrap.js"></script>
  <script src="/assets/vendors/ckeditor5/ckeditor5.js"></script>

  <script>
    ClassicEditor
      .create(document.querySelector('#content'))
      .catch(error => console.error(error));
  </script>
</body>

</html>
