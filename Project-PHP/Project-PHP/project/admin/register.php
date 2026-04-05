<?php

include '../components/connect.php';

if (isset($_POST['submit'])) {

   $id = unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $profession = $_POST['profession'];
   $profession = filter_var($profession, FILTER_SANITIZE_STRING);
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
   $image_folder = '../uploaded_files/' . $rename;

   $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE email = ?");
   $select_tutor->execute([$email]);

   if ($select_tutor->rowCount() > 0) {
      $message[] = 'email already taken!';
   } else {
      if ($pass != $cpass) {
         $message[] = 'confirm passowrd not matched!';
      } else {
         $insert_tutor = $conn->prepare("INSERT INTO `tutors`(id, name, profession, email, password, image) VALUES(?,?,?,?,?,?)");
         $insert_tutor->execute([$id, $name, $profession, $email, $cpass, $rename]);
         move_uploaded_file($image_tmp_name, $image_folder);
         $message[] = 'new tutor registered! please login now';
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>


   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <link rel="stylesheet" href="../css/admin_style.css">
   <link rel="stylesheet" href="../css/style1.css">
   <script>
      function redirigerVersconnect() {
         window.location.href = "login.php";
      }
   </script>
</head>

<body style="padding-left: 0;">

   <?php
   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message form">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>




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
                  <select name="profession" class="box" required>
                     <option value="" disabled selected>-- select your profession</option>
                     <option value="developer">developer</option>
                     <option value="desginer">desginer</option>
                     <option value="biologist">biologist</option>
                     <option value="teacher">teacher</option>
                     <option value="engineer">engineer</option>
                     <option value="lawyer">lawyer</option>
                     <option value="accountant">accountant</option>
                     <option value="doctor">doctor</option>

                  </select>
                  <input type="text" class="input_inscri" name="name" placeholder="Name" required><br>
                  <input type="email" class="input_inscri" name="email" placeholder="Email" required><br>
                  <input type="password" class="input_inscri" name="pass" placeholder="Password" required><br>
                  <input type="password" class="input_inscri" name="cpass" placeholder="Confirm your password" required><br>
                  <label for="confirmation_mot_de_passe">Select pic </label><br>
                  <input type="file" name="image" accept="image/*" required class="box">
                  <button type="submit" class="button_inscrii" name="submit">Register</button>
               </fieldset>
            </form>
         </div>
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