<?php

include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $number = $_POST['number'];
    $number = filter_var($number, FILTER_SANITIZE_STRING);
    $msg = $_POST['msg'];
    $msg = filter_var($msg, FILTER_SANITIZE_STRING);

    $select_contact = $conn->prepare("SELECT * FROM `contact` WHERE name = ? AND email = ? AND number = ? AND message = ?");
    $select_contact->execute([$name, $email, $number, $msg]);

    if ($select_contact->rowCount() > 0) {
        $message[] = 'message sent already!';
    } else {
        $insert_message = $conn->prepare("INSERT INTO `contact`(name, email, number, message) VALUES(?,?,?,?)");
        $insert_message->execute([$name, $email, $number, $msg]);
        $message[] = 'message sent successfully !';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agence</title>
    <link rel="stylesheet" href="css/ss.css">
    <script>
        function scrollToContact() {
            var contactSection = document.getElementById("contact");
            contactSection.scrollIntoView({
                behavior: "smooth"
            });
        }

        function scrollToAbout() {
            var aboutSection = document.getElementById("about");
            aboutSection.scrollIntoView({
                behavior: "smooth"
            });
        }
    </script>
</head>

<body>
    <header>
        <a href="index.php" title="Accueil">
            <img src="images/logo.jpg" alt="Logo de l'agence">
        </a>
        <nav>
            <a href="hhome.php">Connexion</a>
            <a href="#about" onclick="scrollToAbout()">About Us</a>
            <a href="#contact" onclick="scrollToContact()">Contact</a>
        </nav>
    </header>
    <div class="div1">
        <img src="images/back.png" alt="image" width="100%">
        <a href="hhome.php"> <button class="Discover">Discover</button></a>
    </div>
    <br><br id="about"><br><br><br>
    <div class="about-us">
        <h1 class="about-title">About Us</h1>
        <div class="about-content">
            <div class="about-description">
                <p>Welcome to our online learning platform dedicated to computer science. <br><br>
                    At our platform, we believe in providing quality education that's accessible
                    to all. Our mission is to deliver high-quality courses across various fields
                    of computer science, ranging from programming to emerging technologies, to help
                    our students acquire the skills they need to succeed in today's digital world. <br><br>
                    We're passionate about education and committed to offering an interactive, engaging,
                    and flexible learning experience.</p>
            </div>
            <div class="about-photo">
                <img src="images/IMG_0323 (1).jpg" alt="About Us Photo">
            </div>
        </div>
    </div>
    <br> <br id="contact"> <br>
    <h1 class="div3h">Contact Us</h1>
    <br><br>
    <div class="div3">
        <div class="form">
            <div class="contact-info">
                <h3 class="title">Let's get in touch</h3>
                <div class="info">
                    <div class="information">
                        <img src="images/tel.jpg" class="icon" alt="" />
                        <p class="pp">+216 71 781 081 <br>+216 22 022 444</p>
                    </div>
                    <div class="information">
                        <img src="images/email.jpg" class="icon" alt="" />
                        <p class="pp">Email. info@iteam-univ.tn <br>admission@iteam-univ.tn</p>
                    </div>
                    <div class="information">
                        <img src="images/pos.jpg" class="icon" alt="" />
                        <p class="pp">iTeam University <br>87 Rue Palastine , Tunis , Tunis 1002 </p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <form method="post">
                    <h3 class="title">Contact us :</h3>
                    <?php
                    // Affichage des messages d'erreur ou de succès
                    if (!empty($message)) {
                        foreach ($message as $msg) {
                            echo '<p style="color: white; font-weight: bold; text-align: right;">' . $msg . '</p>';
                        }
                    }
                    ?>
                    <input type="text" name="name" class="input" placeholder="username">
                    <input type="email" name="email" class="input" placeholder="Email">
                    <input type="tel" name="number" class="input" placeholder="phone">
                    <textarea name="msg" class="input" placeholder="Message"></textarea>
                    <input type="submit" name="submit" value="Send" class="btn">
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="im">
                <a href="index.php">
                    <img src="images/logo1.png" alt="Logo de votre entreprise">
                </a>

            </div>

            <p class="copyright"> &copy; 2024 by Romdhan and Molka Benfraj | All rights reserved. </p>
            <a href="index.php">
                <img class="lg" src="images/logo1.png" alt="Logo de votre entreprise">
            </a>
        </div>
    </footer>
</body>

</html>