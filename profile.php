<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


$users = json_decode(file_get_contents("user.json"), true);

$currentUser = null;

foreach ($users as $user) {
    if ($user['name'] == $_SESSION['user']) {
        $currentUser = $user;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .box {
            width: 350px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        h2 {
            text-align: center;
        }
        p {
            font-size: 16px;
            margin: 10px 0;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background: blue;
            padding: 10px 15px;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>👤 Profile</h2>

    <?php if($currentUser): ?>
        <p><strong>Name:</strong> <?php echo $currentUser['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $currentUser['email']; ?></p>
    <?php else: ?>
        <p>User not found!</p>
    <?php endif; ?>

    <a href="index.php">Home</a>
    <a href="logout.php" style="background:red;">Logout</a>
</div>

</body>
</html>