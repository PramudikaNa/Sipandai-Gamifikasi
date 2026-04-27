<?php

include 'components/connect.php';
require_once 'components/user_session_check.php';

if(isset($_POST['tutor_fetch'])){

   $tutor_name = $_POST['tutor_name'];
   $tutor_name = filter_var($tutor_name, FILTER_SANITIZE_SPECIAL_CHARS);

   $select_tutor = $conn->prepare('SELECT * FROM `tutors` WHERE name = ? LIMIT 1');
   $select_tutor->execute([$tutor_name]);

   if($select_tutor->rowCount() == 0){
      header('location:teachers');
      exit();
   }

   $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);
   $tutor_id = $fetch_tutor['id'];

   $count_playlists = $conn->prepare("SELECT COUNT(*) FROM `playlist` WHERE tutor_id = ?");
   $count_playlists->execute([$tutor_id]);
   $total_playlists = $count_playlists->fetchColumn();

   $count_contents = $conn->prepare("SELECT COUNT(*) FROM `content` WHERE tutor_id = ?");
   $count_contents->execute([$tutor_id]);
   $total_contents = $count_contents->fetchColumn();

   $count_likes = $conn->prepare("SELECT COUNT(*) FROM `likes` WHERE tutor_id = ?");
   $count_likes->execute([$tutor_id]);
   $total_likes = $count_likes->fetchColumn();

   $count_comments = $conn->prepare("SELECT COUNT(*) FROM `comments` WHERE tutor_id = ?");
   $count_comments->execute([$tutor_id]);
   $total_comments = $count_comments->fetchColumn();

}else{
   header('location:teachers');
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>tutor's profile</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- teachers profile section starts  -->

<section class="tutor-profile">

   <h1 class="heading">profile details</h1>

   <div class="details">
      <div class="tutor">
         <img src="uploaded_files/<?= $fetch_tutor['image']; ?>" alt="">
         <h3><?= $fetch_tutor['name']; ?></h3>
         <span><?= $fetch_tutor['profession']; ?></span>
      </div>
      <div class="flex">
         <p>total playlists : <span><?= $total_playlists; ?></span></p>
         <p>total videos : <span><?= $total_contents; ?></span></p>
         <p>total likes : <span><?= $total_likes; ?></span></p>
         <p>total comments : <span><?= $total_comments; ?></span></p>
      </div>
   </div>

</section>

<!-- teachers profile section ends -->

<section class="playlists">

   <h1 class="heading">latest playlist</h1>

   <div class="box-container">

      <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlist` WHERE tutor_id = ? AND status = ?");
         $select_playlists->execute([$tutor_id, 'active']);
         if($select_playlists->rowCount() > 0){
            while($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)){
               $playlist_id = $fetch_playlist['id'];

               $select_videos = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ?");
               $select_videos->execute([$playlist_id]);
               $total_videos = $select_videos->rowCount();

               $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ?");
               $select_tutor->execute([$fetch_playlist['tutor_id']]);
               $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);
      ?>
      <div class="box">
         <div class="tutor">
            <img src="uploaded_files/<?= $fetch_tutor['image']; ?>" alt="">
            <div>
               <h3><?= $fetch_tutor['name']; ?></h3>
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

         <!-- <img src="uploaded_files/<?= $fetch_playlist['thumb']; ?>" class="thumb" alt="">
         <h3 class="title"><?= $fetch_playlist['title']; ?></h3>
         <a href="playlist?get_id=<?= $playlist_id; ?>" class="inline-btn">view playlist</a> -->
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no playlists added yet!</p>';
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