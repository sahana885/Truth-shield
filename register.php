<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $users = json_decode(file_get_contents("user.json"), true);

    // Check if email exists
    foreach ($users as $user) {
        if ($user['email'] == $email) {
            $message = "Email already exists!";
            break;
        }
    }

    if ($message == "") {
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $password
        ];

        $users[] = $newUser;

        file_put_contents("user.json", json_encode($users, JSON_PRETTY_PRINT));

        $message = "Registered successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .box {
            width: 300px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: blue;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Register</h2>

    <p style="color:green;"><?php echo $message; ?></p>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register</button>
    </form>

    <p><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>