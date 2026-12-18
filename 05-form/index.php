<?php

// SuperGlobal Variable
// $GLOBALS


// $name = "LIT";

// function hello() {
//     echo $GLOBALS["name"];
// }
// hello();


//2. $_SERVER

// echo $_SERVER['PHP_SELF'];
// echo '<br>';
// echo $_SERVER['SERVER_NAME'];
// echo '<br>';
// echo $_SERVER['SERVER_PORT'];
// echo '<br>';
// echo $_SERVER['HTTP_HOST'];
// echo '<br>';
// echo $_SERVER["SERVER_SOFTWARE"];
// echo "<br>";





// echo'<br>';
// echo __DIR__;

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="./register.php" method="post">
        Name : 
        <input type="text" name="fname" placeholder="Enter Your Name"> <br>
        Email : 
        <input type="email" name="email" placeholder="Enter Email"> <br>
        Password : 
        <input type="password" name="password" placeholder="Enter Password"> <br>

        <input type="submit" name="submit">
    </form>
</body>

</html>