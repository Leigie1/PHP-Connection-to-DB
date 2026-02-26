<?php
include 'connection.php';
$result = $conn->query("SELECT * FROM entries ORDER BY entry_date DESC");

if ($result->num_rows > 0) {
    echo '<table class="table table-hover mt-3">';
    echo '<thead class="table-dark"><tr><th>Title</th><th>Content</th><th>Date</th><th>Actions</th></tr></thead><tbody>';
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td><strong>".htmlspecialchars($row['title'])."</strong></td>
                <td>".nl2br(htmlspecialchars($row['content']))."</td>
                <td>".$row['entry_date']."</td>
                <td>
                    <a href='edit.php?id=".$row['id']."' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='delete.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
              </tr>";
    }
    echo '</tbody></table>';
} else {
    echo "<div class='alert alert-info'>No entries found. Start writing!</div>";
}
?>