<?php

require_once 'components/connect.php';
require_once 'components/user_session_check.php'; // ini WAJIB

// $user_id sudah tersedia dari user_session_check.php

// ambil data profile
$select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$select_profile->execute([$user_id]);

if($select_profile->rowCount() == 0){
   header('location:home');
   exit();
}

$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

// gunakan COUNT agar lebih efisien
$select_likes = $conn->prepare("SELECT COUNT(*) FROM `likes` WHERE user_id = ?");
$select_likes->execute([$user_id]);
$total_likes = $select_likes->fetchColumn();

$select_comments = $conn->prepare("SELECT COUNT(*) FROM `comments` WHERE user_id = ?");
$select_comments->execute([$user_id]);
$total_comments = $select_comments->fetchColumn();

$select_bookmark = $conn->prepare("SELECT COUNT(*) FROM `bookmark` WHERE user_id = ?");
$select_bookmark->execute([$user_id]);
$total_bookmarked = $select_bookmark->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>profile</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="profile">

   <h1 class="heading">profile details</h1>

   <div class="details">

      <div class="user">
         <img src="uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
         <h3><?= $fetch_profile['name']; ?></h3>
         <p>student</p>
         <!-- <div class="flex">
            <p class="user-level">
               Level <?= $fetch_profile['level']; ?>
            </p>
            <p class="xp-text">
               <?= $current_xp - $xp_start; ?>/100 XP
            </p>
         </div> -->
         <a href="update" class="inline-btn">update profile</a>
      </div>

      <div class="user">
         <?php
         $current_xp = $fetch_profile['xp'];

         $xp_start = floor($current_xp / 100) * 100;
         $xp_end = $xp_start + 100;

         $xp_progress = (($current_xp - $xp_start) / 100) * 100;
         ?>
         <div class="xp-bar-bg">
            <div class="xp-bar-fill" style="width: <?= $xp_progress; ?>%;"></div>
         </div>
         <div class="flex">
            <p class="user-level">Level <?= $fetch_profile['level'] ?></p>
            <p class="xp-text"><?= $current_xp - $xp_start; ?>/100 XP</p>
         </div>
      </div>

      <div class="achievement-box">
         <h3>Achievements</h3>
         <div class="achievement-container">
            <?php
            $select_badges = $conn->prepare("
               SELECT * FROM achievements
               WHERE user_id = ?
               ORDER BY earned_at DESC
            ");

            $select_badges->execute([$user_id]);

            if($select_badges->rowCount() > 0){

               while($badge = $select_badges->fetch(PDO::FETCH_ASSOC)){
            ?>

            <div class="achievement-item">
               <span><?= $badge['badge_icon']; ?></span>
               <p><?= $badge['badge_name']; ?></p>
            </div>

            <?php
               }

            }else{
               echo '<p class="empty">No achievements yet!</p>';
            }
            ?>
         </div>
      </div>
      <?php

         // completed videos
         $count_completed = $conn->prepare("
            SELECT COUNT(*) as total
            FROM progress
            WHERE user_id = ?
            AND status = 'completed'
         ");

         $count_completed->execute([$user_id]);

         $completed_videos = $count_completed->fetch(PDO::FETCH_ASSOC)['total'];


         // completed playlists
         $count_playlist = $conn->prepare("
            SELECT COUNT(*) as total
            FROM playlist_completion
            WHERE user_id = ?
         ");

         $count_playlist->execute([$user_id]);

         $completed_playlists = $count_playlist->fetch(PDO::FETCH_ASSOC)['total'];

         // achievements
         $count_achievement = $conn->prepare("
            SELECT COUNT(*) as total
            FROM achievements
            WHERE user_id = ?
         ");

         $count_achievement->execute([$user_id]);

         $total_achievements = $count_achievement->fetch(PDO::FETCH_ASSOC)['total'];

         ?>
      <div class="box-container">
         <div class="box">
            <div class="flex">
               <i class="fas fa-trophy"></i>
               <div>
                  <h3><?= $total_achievements; ?></h3>
                  <span>total achievements</span>
               </div>
            </div>
         </div>
         <div class="box">
            <div class="flex">
               <i class="fas fa-layer-group"></i>
               <div>
                  <h3><?= $completed_playlists; ?></h3>
                  <span>completed playlist</span>
               </div>
            </div>
         </div>
         <div class="box">
            <div class="flex">
               <i class="fas fa-video"></i>
               <div>
                  <h3><?= $completed_videos; ?></h3>
                  <span>completed videos</span>
               </div>
            </div>
         </div>
      </div>

      <div class="box-container">

         <div class="box">
            <div class="flex">
               <i class="fas fa-bookmark"></i>
               <div>
                  <h3><?= $total_bookmarked; ?></h3>
                  <span>saved playlists</span>
               </div>
            </div>
            <a href="bookmark" class="inline-btn">view playlists</a>
         </div>

         <div class="box">
            <div class="flex">
               <i class="fas fa-heart"></i>
               <div>
                  <h3><?= $total_likes; ?></h3>
                  <span>liked contents</span>
               </div>
            </div>
            <a href="likes" class="inline-btn">view liked</a>
         </div>

         <div class="box">
            <div class="flex">
               <i class="fas fa-comment"></i>
               <div>
                  <h3><?= $total_comments; ?></h3>
                  <span>comments</span>
               </div>
            </div>
            <a href="comments" class="inline-btn">view comments</a>
         </div>

      </div>

   </div>

</section>

<!-- profile section ends -->

<!-- footer section starts  -->

<footer class="footer">

   &copy; copyright @ 2022 by <span>member</span> | all rights reserved!

</footer>

<!-- footer section ends -->

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>