<?php

include 'components/connect.php';

// ambil user dari session
if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

// cek id playlist
if(isset($_GET['get_id'])){
   $get_id = $_GET['get_id'];
}else{
   header('location:home');
   exit();
}

if(isset($_POST['save_list'])){

   // 🔥 kalau belum login → redirect ke home
   if($user_id == ''){
      header('location:login?redirect=playlist?get_id='.$get_id);
      exit();
   }

   $list_id = $_POST['list_id'];
   $list_id = filter_var($list_id, FILTER_SANITIZE_SPECIAL_CHARS);

   $select_list = $conn->prepare("SELECT * FROM `bookmark` WHERE user_id = ? AND playlist_id = ?");
   $select_list->execute([$user_id, $list_id]);

   if($select_list->rowCount() > 0){
      $remove_bookmark = $conn->prepare("DELETE FROM `bookmark` WHERE user_id = ? AND playlist_id = ?");
      $remove_bookmark->execute([$user_id, $list_id]);
      $message[] = 'playlist removed!';
   }else{
      $insert_bookmark = $conn->prepare("INSERT INTO `bookmark`(user_id, playlist_id) VALUES(?,?)");
      $insert_bookmark->execute([$user_id, $list_id]);
      $message[] = 'playlist saved!';
      // total bookmark user
      $count_bookmark = $conn->prepare("
         SELECT COUNT(*) as total
         FROM bookmark
         WHERE user_id = ?
      ");

      $count_bookmark->execute([$user_id]);
      $bookmark_data = $count_bookmark->fetch(PDO::FETCH_ASSOC);
      $total_bookmark = $bookmark_data['total'];

      // badge collector
      if($total_bookmark >= 10){

         $badge_name = 'Collector';
         $badge_icon = '🔖';

         $check_badge = $conn->prepare("
            SELECT * FROM achievements
            WHERE user_id = ?
            AND badge_name = ?
         ");

         $check_badge->execute([$user_id, $badge_name]);

         if($check_badge->rowCount() == 0){

            $insert_badge = $conn->prepare("
               INSERT INTO achievements
               (user_id, badge_name, badge_icon)
               VALUES (?, ?, ?)
            ");

            $insert_badge->execute([
               $user_id,
               $badge_name,
               $badge_icon
            ]);
         }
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
   <title>playlist</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- playlist section starts  -->

<section class="playlist">
   <h1 class="heading">playlist details</h1>
   <div class="row">
      <?php
         $select_playlist = $conn->prepare("SELECT * FROM `playlist` WHERE id = ? and status = ? LIMIT 1");
         $select_playlist->execute([$get_id, 'active']);
         if($select_playlist->rowCount() > 0){
            $fetch_playlist = $select_playlist->fetch(PDO::FETCH_ASSOC);

            $playlist_id = $fetch_playlist['id'];

            $count_videos = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ?");
            $count_videos->execute([$playlist_id]);
            $total_videos = $count_videos->rowCount();

            $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ? LIMIT 1");
            $select_tutor->execute([$fetch_playlist['tutor_id']]);
            $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);

            $select_bookmark = $conn->prepare("SELECT * FROM `bookmark` WHERE user_id = ? AND playlist_id = ?");
            $select_bookmark->execute([$user_id, $playlist_id]);
      ?>
      <div class="col">
         
         <div class="thumb">
            <div class="flex">
               <form action="" method="post" class="save-list">
                  <input type="hidden" name="list_id" value="<?= $playlist_id; ?>">
                  <?php
                     if($select_bookmark->rowCount() > 0){
                  ?>
                  <button type="submit" name="save_list"><i class="fas fa-bookmark"></i></button>
                  <?php
                     }else{
                  ?>
                     <button type="submit" name="save_list"><i class="far fa-bookmark"></i></button>
                  <?php
                     }
                  ?>
               </form>
               <span><?= $total_videos; ?> videos</span>
            </div>
            
            <img src="uploaded_files/<?= $fetch_playlist['thumb']; ?>" alt="">
         </div>
      </div>

      <div class="col">
         <div class="tutor">
            <img src="uploaded_files/<?= $fetch_tutor['image']; ?>" alt="">
            <div>
               <form action="tutor-profile" method="post">
               <input type="hidden" name="tutor_name" value="<?= $fetch_tutor['name']; ?>">
               <button type="submit" name="tutor_fetch" style="background:none;border:none;padding:0;">
                  <h3><?= $fetch_tutor['name']; ?></h3>
               </button>
            </form>
               <span><?= $fetch_tutor['profession']; ?></span>
            </div>
         </div>
         <div class="details">
            <h3><?= $fetch_playlist['title']; ?></h3>
            <div class="date"><i class="fas fa-video"></i><span><?= $total_videos; ?></span></div>
            <div class="date"><i class="fas fa-calendar"></i><span><?= $fetch_playlist['date']; ?></span></div>
            <p><?= $fetch_playlist['description']; ?></p>
         </div>
      </div>

      <?php
         }else{
            echo '<p class="empty">this playlist was not found!</p>';
         }  
      ?>
   </div>
</section>

<!-- playlist section ends -->
 <?php if(isset($playlist_id)){ ?>

<section class="playlist-progress-main">

   <div class="row">

      <div class="col">

         <h3>Progress Belajar</h3>

         <?php
         $total = 0;
         $done = 0;

         $select_all = $conn->prepare("SELECT id FROM content WHERE playlist_id = ? AND status = ?");
         $select_all->execute([$playlist_id, 'active']);

         while($row = $select_all->fetch(PDO::FETCH_ASSOC)){

            $total++;

            $cp = $conn->prepare("SELECT status FROM progress WHERE user_id = ? AND content_id = ?");
            $cp->execute([$user_id, $row['id']]);

            $pd = $cp->fetch(PDO::FETCH_ASSOC);

            if($pd && $pd['status'] == 'completed'){
               $done++;
            }
         }

         $percent = $total > 0 ? ($done / $total) * 100 : 0;
         ?>

         <div class="playlist-progress-bar-bg">
            <div class="playlist-progress-bar-fill" style="width: <?= $percent; ?>%;">
               <?= round($percent); ?>%
            </div>
         </div>

         <p class="playlist-progress-info">
            <?= $done; ?> dari <?= $total; ?> video selesai
         </p>

      </div>

   </div>

</section>

<?php } ?>
<!-- videos container section starts  -->

<section class="videos-container">

   <h1 class="heading">playlist videos</h1>

   <div class="box-container">

      <?php
         $select_content = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ? AND status = ? ORDER BY date ASC");
         $select_content->execute([$get_id, 'active']);
         if($select_content->rowCount() > 0){
            while($fetch_content = $select_content->fetch(PDO::FETCH_ASSOC)){  
      ?>
      <a href="watch-content?get_id=<?= $fetch_content['id']; ?>" class="box">
         <i class="fas fa-play"></i>
         <img src="uploaded_files/<?= $fetch_content['thumb']; ?>" alt="">
         <h3><?= $fetch_content['title']; ?></h3>
      </a>
      <?php
            }
         }else{
            echo '<p class="empty">no videos added yet!</p>';
         }
      ?>
   </div>
</section>
<!-- videos container section ends -->

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>