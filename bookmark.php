<?php

require_once 'components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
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
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>bookmarks</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="playlists">

   <h1 class="heading">bookmarked playlists</h1>

   <div class="box-container">

      <?php
         $select_bookmark = $conn->prepare("SELECT * FROM `bookmark` WHERE user_id = ?");
         $select_bookmark->execute([$user_id]);
         if($select_bookmark->rowCount() > 0){
            while($fetch_bookmark = $select_bookmark->fetch(PDO::FETCH_ASSOC)){
               $select_playlists = $conn->prepare("SELECT * FROM `playlist` WHERE id = ? AND status = ? ORDER BY date DESC");
               $select_playlists->execute([$fetch_bookmark['playlist_id'], 'active']);
               if($select_playlists->rowCount() > 0){
                  while($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)){

                  $playlist_id = $fetch_playlist['id'];

                  $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ?");
                  $select_tutor->execute([$fetch_playlist['tutor_id']]);
                  $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);

                  $select_videos = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ?");
                  $select_videos->execute([$playlist_id]);
                  $total_videos = $select_videos->rowCount();
      ?>
      <div class="box">
         <div class="tutor">
            <img src="uploaded_files/<?= $fetch_tutor['image']; ?>" alt="">
            <div>
               <form action="tutor_profile.php" method="post">
                  <input type="hidden" name="tutor_name" value="<?= $fetch_tutor['name']; ?>">
                  <button type="submit" name="tutor_fetch" style="background:none;border:none;padding:0;">
                     <h3><?= $fetch_tutor['name']; ?></h3>
                  </button>
               </form>
               <span><?= $fetch_playlist['date']; ?></span>
            </div>
         </div>
         
         <a href="playlist?get_id=<?= $playlist_id; ?>" class="playlist-card">
            <div class="thumb">
               <span><?= $total_videos; ?></span>
               <img src="uploaded_files/<?= $fetch_playlist['thumb']; ?>" alt="">
            </div>
            <h3 class="title"><?= $fetch_playlist['title']; ?></h3>
         </a>

      </div>
      <?php
               }
            }else{
               echo '<p class="empty">no playlists found!</p>';
            }
         }
      }else{
         echo '<p class="empty">nothing bookmarked yet!</p>';
      }
      ?>

   </div>

</section>










<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>