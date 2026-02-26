<?php
include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO entries (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['title'], $_POST['content']);
    $stmt->execute();
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="card p-4 mx-auto" style="max-width: 500px;">
        <h3>Add Journal Entry</h3>
        <input type="text" name="title" class="form-control mb-3" placeholder="Title" required>
        <textarea name="content" class="form-control mb-3" placeholder="Write something..." rows="5" required></textarea>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="index.php" class="btn btn-link">Back</a>
    </form>
</body>
</html>