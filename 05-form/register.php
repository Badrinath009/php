<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars($_POST["fname"]);
    $email = htmlspecialchars($_REQUEST["email"]);
    $password = htmlspecialchars($_REQUEST["password"]);

    // echo "<h1>" . $name . "</h1>", "<br>",  "<h1>" . $email . "</h1>", "<br>", "<h1>" . $password . "</h1>";

    echo "Full Name : " . $name;
    echo "<br>";
    echo "Email : " . $email;
    echo "<br>";
    echo "Password : " . $password;
}
