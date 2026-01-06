<?php

$host = "localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";


$conn = new mysqli($host, $username, $password, $database_name);



if(isset($_POST["add_comment"])){
    $comment = $_POST["comment"];

    $insert_sql = "INSERT INTO comments (comment_text) VALUES ('$comment')";

    $result = $conn->query($insert_sql);

    if ($result === true) {
        echo "insertion done";
    }
}

?>