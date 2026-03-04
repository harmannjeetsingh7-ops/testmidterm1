<?php
$pdo = new PDO('mysql:host=localhost;dbname=blog', 'root', '');

$sql = "SELECT * FROM reviews";
$stmt = $pdo->query($sql);
?>
<!DOCTYPE html>
<html>
<head>      
    <title>admin page</title>
</head>
<body>

<h1>book review</h1>
<table border="1">
    <tr>
        <th>id</th>
        <th>title</th>
        <th>author</th>
        <th>rating</th>
        <th>review_text</th>
        <th>created_at</th>
    </tr>
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['author']); ?></td>
        <td><?php echo htmlspecialchars($row['rating']); ?></td>
        <td><?php echo htmlspecialchars($row['review_text']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
    



