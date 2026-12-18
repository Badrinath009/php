<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <div class="container">
        <h2>Create Your Account</h2>
        <p>Register yourself</p>

        <form action="./register.php" method="post">

            <label for="">Name : </label>
            <input type="text" name="name" placeholder="Enter Your Name" id="name">

            <label for="">Email : </label>
            <input type="email" name="email" id="email" placeholder="Enter Your Email">

            <label for="">Password : </label>
            <input type="password" name="password" id="email" placeholder="Enter Password">

            <label for="">Confirm Password : </label>
            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password">

            <button type="submit">Sign Up</button>


        </form>

    </div>

    <script src="./script.js"></script>
</body>

</html>