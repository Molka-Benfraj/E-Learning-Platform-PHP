<?php

include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['submit'])) {

    $id = unique_id();

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $pass = sha1($_POST['pass']);
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass = sha1($_POST['cpass']);
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $ext = pathinfo($image, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_files/' . $rename;

    $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
    $select_user->execute([$email]);

    if ($select_user->rowCount() > 0) {
        $message[] = 'email already taken!';
    } else {
        if ($pass != $cpass) {
            $message[] = 'confirm passowrd not matched!';
        } else {
            $insert_user = $conn->prepare("INSERT INTO `users`(id, name, email, password, image) VALUES(?,?,?,?,?)");
            $insert_user->execute([$id, $name, $email, $cpass, $rename]);
            move_uploaded_file($image_tmp_name, $image_folder);

            $verify_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ? LIMIT 1");
            $verify_user->execute([$email, $pass]);
            $row = $verify_user->fetch(PDO::FETCH_ASSOC);

            if ($verify_user->rowCount() > 0) {
                setcookie('user_id', $row['id'], time() + 60 * 60 * 24 * 30, '/');
                echo '<script>window.parent.location.href = "home.php";</script>';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr" class="html_inscri">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style1.css">
    <script>
        function redirigerVersconnect() {
            window.location.href = "login.php";
        }
    </script>
</head>

<body class="body_inscri">
    <div class="container_inscri">
        <div class="left_inscri">
            <button class="button_connecter" onclick="redirigerVersconnect()">Connect</button>
        </div>
        <div class="right_inscri">
            <div class="left_connecter">
                <form class="form_inscri" method="post" enctype="multipart/form-data">
                    <fieldset class="fieldset_connecter">
                        <legend class="legend_inscri">Registration</legend>
                        <?php
                        // Affichage des messages d'erreur
                        if (!empty($message)) {
                            foreach ($message as $msg) {
                                echo '<p class="error-message">' . $msg . '</p>';
                            }
                        }
                        ?>

                        <input type="text" class="input_inscri" name="name" placeholder="Name" required><br>
                        <input type="email" class="input_inscri" name="email" placeholder="Email" required><br>
                        <input type="password" class="input_inscri" name="pass" placeholder="Password" required><br>
                        <input type="password" class="input_inscri" name="cpass" placeholder="Confirm your password" required><br>
                        <label for="confirmation_mot_de_passe">Select pic </label><br>
                        <input type="file" name="image" accept="image/*" required class="boxx">
                        <button type="submit" class="button_inscrii" name="submit">register</button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</body>

</html>