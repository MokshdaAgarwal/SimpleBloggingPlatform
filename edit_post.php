<?php
include('db_connect.php');

// Fetch the post to edit
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $result = $conn->query("SELECT * FROM posts WHERE id = $id");

  if ($result->num_rows > 0) {
    $post = $result->fetch_assoc();
  } else {
    die("Post not found!");
  }
} else {
  die("Invalid request!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>

  <!-- Bootstrap CSS -->
  <link href="/assets/vendors/bootstrap/css/bootstrap.css" rel="stylesheet">
  <link href="/assets/vendors/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendors/ckeditor5/ckeditor5.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

    <div class="card shadow-sm">
      <div class="card-body">
        <h3 class="card-title">Edit Post</h3>
        <form action="edit_post.php" method="POST">
          <input type="hidden" name="id" value="<?php echo $post['id']; ?>">

          <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
          </div>

          <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea id="content" name="content" class="form-control" rows="5" required><?php echo htmlspecialchars($post['content']); ?></textarea>
          </div>

          <button type="submit" name="update" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Update Post
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- JS -->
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

<?php
// Handle Update Submission
if (isset($_POST['update'])) {
  $id = intval($_POST['id']);
  $title = $conn->real_escape_string($_POST['title']);
  $content = $conn->real_escape_string($_POST['content']);

  $sql = "UPDATE posts SET title='$title', content='$content' WHERE id=$id";

  if ($conn->query($sql) === TRUE) {
    echo "<script>
      alert('Post updated successfully!');
      window.location.href = 'index.php';
    </script>";
  } else {
    echo "Error updating post: " . $conn->error;
  }
}
?>
