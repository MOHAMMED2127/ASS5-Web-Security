<?php
$host = "localhost";
$username_db = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host,$username_db,$password,$database_name);

if (isset($_GET["username"])) {
    $username = htmlspecialchars($_GET["username"], ENT_QUOTES, 'UTF-8');
} else {
    $username = "Unknown";
}

$sql_select = "SELECT * FROM comments";
$result = $conn->query($sql_select);
$data = $result->fetch_all();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
</head>
<body>

<?php
foreach ($data as $row) {
    $id = htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8'). "<br>";
    $comment = htmlspecialchars($row[1], ENT_QUOTES, 'UTF-8');
    echo "$id $comment<br>";
}

?>

<h1>Hello <?php echo $username; ?> in home page</h1>
<form action="add_comment_logic.php" method="post">
    <textarea name="comment"></textarea>
    <input type="submit" name="add_comment" id="add comment">
</form>

</body>
</html>
