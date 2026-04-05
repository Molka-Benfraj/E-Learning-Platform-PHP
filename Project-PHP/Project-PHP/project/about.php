<?php

include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
   $user_id = $_COOKIE['user_id'];
} else {
   $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'components/user_header.php'; ?>


   <section class="about">

      <div class="row">

         <div class="image">
            <img src="images/IMG_0323 (1).jpg" alt="">
         </div>

         <div class="content">
            <h3>why choose us?</h3>
            <p>There are many reasons that drive you to get to know us. Who is behind this school? What system, what vision, and what are the objectives of our institution?

               Indeed, we are the ones who create a sharing of success at every moment. Yes, we strive to become multidimensional and original thinkers.</p>
            <a href="courses.php" class="inline-btn">our courses</a>
         </div>

      </div>

      <div class="box-container">

         <div class="box">
            <i class="fas fa-graduation-cap"></i>
            <div>
               <h3>+1k</h3>
               <span>online courses</span>
            </div>
         </div>

         <div class="box">
            <i class="fas fa-user-graduate"></i>
            <div>
               <h3>+25k</h3>
               <span>brilliants students</span>
            </div>
         </div>

         <div class="box">
            <i class="fas fa-chalkboard-user"></i>
            <div>
               <h3>+5k</h3>
               <span>expert teachers</span>
            </div>
         </div>

         <div class="box">
            <i class="fas fa-briefcase"></i>
            <div>
               <h3>100%</h3>
               <span>job placement</span>
            </div>
         </div>

      </div>

   </section>



   <section class="reviews">

      <h1 class="heading">student's reviews</h1>

      <div class="box-container">

         <div class="box">
            <p>The courses are well-structured and easy to follow, making learning new skills enjoyable and efficient</p>
            <div class="user">
               <img src="images/amina.jpg" alt="">
               <div>
                  <h3>Ahlem</h3>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

         <div class="box">
            <p>The interactive elements and quizzes help reinforce the material, ensuring I really understand each concept.</p>
            <div class="user">
               <img src="images/eya.jpg" alt="">
               <div>
                  <h3>Eya</h3>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

         <div class="box">
            <p>I appreciate the flexibility of studying at my own pace, which fits perfectly with my busy schedule</p>
            <div class="user">
               <img src="images/pic-7.jpg" alt="">
               <div>
                  <h3>Ines</h3>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

         <div class="box">
            <p>The instructors are knowledgeable and responsive, providing valuable feedback and support throughout the courses.</p>
            <div class="user">
               <img src="images/molka.jpg" alt="">
               <div>
                  <h3>Molka</h3>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

         <div class="box">
            <p>The variety of courses available is impressive, allowing me to explore different subjects and advance my career.</p>
            <div class="user">
               <img src="images/pic-6.jpg" alt="">
               <div>
                  <h3>Ahmed</h3>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

         <div class="box">
            <p>The user interface is intuitive and user-friendly, making it easy to navigate through the lessons and track my progress.</p>
            <div class="user">
               <img src="images/pic-5.jpg" alt="">
               <div>
                  <h3>Ramzi</h3>
                  <div class=" stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
               </div>
            </div>
         </div>

      </div>

   </section>












   <?php include 'components/footer.php'; ?>

   <script src="js/script.js"></script>

</body>

</html>