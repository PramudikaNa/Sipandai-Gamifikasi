<?php

include 'components/connect.php';

if(session_status() == PHP_SESSION_NONE){
   session_start();
}

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Leaderboard</title>

   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="leaderboard">

   <h1 class="heading">Leaderboard</h1>

   <div class="leaderboard-container">

      <?php

      $select_users = $conn->prepare("
         SELECT *
         FROM users
         ORDER BY xp DESC
         LIMIT 10
      ");

      $select_users->execute();

      $rank = 1;

      if($select_users->rowCount() > 0){

         while($user = $select_users->fetch(PDO::FETCH_ASSOC)){

      ?>

      <div class="leaderboard-card">

         <div class="rank">

            <?php
               if($rank == 1){
                  echo '🥇';
               }elseif($rank == 2){
                  echo '🥈';
               }elseif($rank == 3){
                  echo '🥉';
               }else{
                  echo '#'.$rank;
               }
            ?>

         </div>

         <div class="user-info">

            <img src="uploaded_files/<?= $user['image']; ?>" alt="">

            <div>
               <h3><?= $user['name']; ?></h3>
               <p>Level <?= $user['level']; ?></p>
            </div>

         </div>

         <div class="xp">
            <?= $user['xp']; ?> XP
         </div>

      </div>

      <?php

         $rank++;
         }

      }else{
         echo '<p class="empty">No users found!</p>';
      }

      ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>