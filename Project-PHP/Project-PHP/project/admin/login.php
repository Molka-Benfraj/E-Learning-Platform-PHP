<?php

include '../components/connect.php';

if (isset($_POST['submit'])) {

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE email = ? AND password = ? LIMIT 1");
   $select_tutor->execute([$email, $pass]);
   $row = $select_tutor->fetch(PDO::FETCH_ASSOC);

   if ($select_tutor->rowCount() > 0) {
      setcookie('tutor_id', $row['id'], time() + 60 * 60 * 24 * 30, '/');
      echo '<script>window.parent.location.href = "dashboard.php";</script>';
      exit();
   } else {
      $message[] = 'incorrect email or password!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <link rel="stylesheet" href="../css/style1.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <link rel="stylesheet" href="../css/admin_style.css">

</head>

<body>

   <div class="container_connecter">
      <div class="left_connecter">
         <form class="form_connecter" action="" method="post" enctype="multipart/form-data">
            <fieldset class="fieldset_connecter">
               <legend class="legend_connecter">Connection</legend>
               <?php
               // Afficher le message d'erreur s'il existe dans $message
               if (isset($message) && !empty($message)) {
                  foreach ($message as $msg) {
                     echo '<p class="error-message" style="color: red; font-size:20px ; font-weight: bold;">' . $msg . '</p>';
                  }
               }
               ?>
               <label>Email</label><br>
               <input type="email" name="email" class="input_connecter" placeholder="Email" required><br>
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


   <script>
      let darkMode = localStorage.getItem('dark-mode');
      let body = document.body;

      const enabelDarkMode = () => {
         body.classList.add('dark');
         localStorage.setItem('dark-mode', 'enabled');
      }

      const disableDarkMode = () => {
         body.classList.remove('dark');
         localStorage.setItem('dark-mode', 'disabled');
      }

      if (darkMode === 'enabled') {
         enabelDarkMode();
      } else {
         disableDarkMode();
      }
   </script>

</body>

</html>