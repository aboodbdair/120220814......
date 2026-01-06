<?php
$username = htmlspecialchars($_GET["username"]);

$host = "localhost";
$username_db = "root";
$password = "";
$database_name = "testdatabase";

$conn = new mysqli($host,$username_db,$password,$database_name);

$sql_select = "SELECT * FROM comments ";
$result = $conn->query($sql_select);

$data = $result->fetch_all();

foreach ($data as $row) {
    echo htmlspecialchars($row[1]) . "<br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
</head>
<body>

    <h1>Hello <?php echo $username; ?> in home page</h1>
    <form action="add_comment.php" method="post">
        <textarea name="comment">
        </textarea>

        <input type="submit" name="add_comment" value="add comment">
    </form>

</body>
</html>