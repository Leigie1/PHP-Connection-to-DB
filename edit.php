<?php
include 'connection.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM entries WHERE id=$id");
$entry = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE entries SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['title'], $_POST['content'], $id);
    $stmt->execute();
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <form method="POST" class="card p-4 mx-auto" style="max-width: 500px;">
        <h3>Edit Entry</h3>
        <input type="text" name="title" class="form-control mb-3" value="<?= $entry['title'] ?>" required>
        <textarea name="content" class="form-control mb-3" rows="5" required><?= $entry['content'] ?></textarea>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-link">Cancel</a>
    </form>
</body>
</html>