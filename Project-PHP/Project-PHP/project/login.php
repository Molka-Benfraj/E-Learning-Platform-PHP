<?php

include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
   $user_id = $_COOKIE['user_id'];
} else {
   $user_id = '';
}

if (isset($_POST['submit'])) {

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ? LIMIT 1");
   $select_user->execute([$email, $pass]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if ($select_user->rowCount() > 0) {
      setcookie('user_id', $row['id'], time() + 60 * 60 * 24 * 30, '/');
      echo '<script>window.parent.location.href = "home.php";</script>';
      exit();
   } else {
      $message[] = 'incorrect email or password!';
   }
}

?>

<!DOCTYPE html>
<html lang="en" class="html_connecter">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Connecter</title>
   <link rel="stylesheet" href="css/style1.css">
</head>

<body class="body_connecter">
   <div class="container_connecter">
      <div class="left_connecter">
         <form class="form_connecter" action="" method="post" enctype="multipart/form-data">
            <fieldset class="fieldset_connecter">
               <legend class="legend_connecter">Connection</legend>
               <?php

               if (isset($message) && !empty($message)) {
                  foreach ($message as $msg) {
                     echo '<p class="error-message" style="color: red; font-weight: bold;">' . $msg . '</p>';
                  }
               }
               ?>
               <label>Email</label><br>
               <input type="email" name="email" class="input_connecter" placeholder="Email"><br>
               <label>Password</label><br>
               <input type="password" name="pass" class="input_connecter" placeholder="Password" required><br>
               <button type="submit" class="button_connecterr" name="submit">Log in</button>
            </fieldset>
         </form>
      </div>
      <div class="right_connecter">

         <button class="button_connecter"><a href="register.php">Register</a></button>
      </div>
   </div>
</body>

</html>