<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize form data
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    // Insert post into database
    $sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to main page after success
        header("Location: index.php");
        exit();
    } else {
        // Display any SQL error
        echo "<div style='color:red; font-family:monospace; margin:20px;'>
                <strong>Error:</strong> " . $conn->error . "
              </div>";
    }
} else {
    // If the page was accessed directly (not through form submission)
    header("Location: index.php");
    exit();
}
?>
