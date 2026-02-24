<?php

include "./db.php";
include "./sanitize.php";

//DETECT IF KEYWORD SUBMITTED
$result = null;

if(isset($_GET['keyword'])){

    //sanitize it immediat;y
    $sanitized_keyword = sanitize($_GET['keyword']);

    echo "keyword=" . $sanitized_keyword;
    //CONN TO DB4

    $db = new Database();

    //RUN SQL
    $result = $db->search($_GET['keyword']);


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
</head>
<body>

    <h1>Search</h1>

    <form action="search.php" method="GET">
        <input type="text" name="keyword">
        <input type="submit" value="submit">
    </form>



    <?php if($result): ?>
        <?php
        //REPORT RESULTS
        if(){
            while ($row = mysqli_fetch_assoc($result)){
            echo "preferred: " .$row['preferred'] . "<br>";
            }
        }else{
            echo "No results for " . $sanitized_keyword;
        }
        ?>
    <?php endif; ?>
</body>
</html>
