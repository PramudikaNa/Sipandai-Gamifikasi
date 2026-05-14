<?php

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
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
   <title>playlists</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- playlists section starts  -->

<section class="playlists">
      <?php
         if(isset($_POST['search_playlist']) or isset($_POST['search_playlist_btn'])){
         $search_playlist = $_POST['search_playlist'];
         $search_playlist = filter_var($search_playlist, FILTER_SANITIZE_SPECIAL_CHARS);

         $select_playlists = $conn->prepare("
            SELECT * FROM `playlist`
            WHERE title LIKE ?
            AND status = ?
         ");

         $select_playlists->execute(["%{$search_playlist}%", 'active']);
         if($select_playlists->rowCount() > 0){
            while($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)){
               $playlist_id = $fetch_playlist['id'];

               $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ?");
               $select_tutor->execute([$fetch_playlist['tutor_id']]);
               $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);
      ?>

   <h1 class="heading">
      search results for "<?= $search_playlist; ?>"
   </h1>

   <div class="box-container">

      <div class="box">
         <div class="tutor">
            <img src="uploaded_files/<?= $fetch_tutor['image']; ?>" alt="">
            <div>
               <h3><?= $fetch_tutor['name']; ?></h3>
               <span><?= $fetch_playlist['date']; ?></span>
            </div>
         </div>
         <?php
            $select_videos = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ? ");

            $select_videos->execute([$playlist_id]);

            $total_videos = $select_videos->rowCount();
         ?>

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
      }else{
         echo '<p class="empty">please search something!</p>';
      }
      ?>

   </div>

</section>

<!-- playlists section ends -->

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>