<?php

require_once('config.php');

function generateShortCode($length = 3) 
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $short = '';
    for ($i = 0; $i < $length; $i++) {
        $short .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $short;
}

if(isset($_POST['btn']))
{
    $long_url = $_POST['long_url'];
    $shorter_url=generateShortCode();
    $stmt = $conn->prepare("INSERT INTO shorten_url(long_url, shorter_url) VALUES (?, ?)");
    $stmt->bind_param("ss", $long_url, $shorter_url);
    $stmt->execute();
}

if(isset($_GET['short']))
{
    $short=$_GET['short'];
    $stmt=$conn->prepare('SELECT long_url FROM shorten_url WHERE shorter_url=?');
    $stmt->bind_param('s', $short);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows> 0)
    {
        $row=$result->fetch_assoc();
        $url=$row['long_url'];
        header('Location: ' . $url);
    }
}

$stmt=$conn->prepare('SELECT * FROM shorten_url');
$stmt->execute();
$result=$stmt->get_result();
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Shorten_Url</h1>
        <form method="post">
            <label for="long_url">URL:</label>
            <input class="url_ip" type="text" name="long_url"/>
            <input class="btn" type="submit" name="btn" value="Go">
        </form>

            <h2>Shorten URL: </h2>

            <ul>
                <?php
                if($result->num_rows > 0)
                {
                    while($row=$result->fetch_assoc())
                    {
   
            ?>
            
            <li>
                <p>Short URL: <a href="index.php?short=<?= $row['shorter_url'] ?>">http://localhost/<?=$row['shorter_url']?><br></a></p>
                <p>Long URL: <?=$row['long_url'] ?> </p>
            </li>
            
            <?php }} ?>
       </ul> 


    </div>
    
</body>
</html>


