<?php

include 'components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
   session_start();
}

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}

$select_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ?");
$select_likes->execute([$user_id]);
$total_likes = $select_likes->rowCount();

$select_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ?");
$select_comments->execute([$user_id]);
$total_comments = $select_comments->rowCount();

$select_bookmark = $conn->prepare("SELECT * FROM `bookmark` WHERE user_id = ?");
$select_bookmark->execute([$user_id]);
$total_bookmarked = $select_bookmark->rowCount();

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'components/user_header.php'; ?>

<!-- quick select section starts  -->

<section class="quick-select">
   <h1 class="heading">quick options</h1>
   <div class="box-container">
      <?php
         if($user_id != ''){
      ?>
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
            <h3><?= $total_achievements ?></h3>
            <p>total achievements</p>
         </div>
         <div class="box">
            <h3><?= $completed_playlists ?></h3>
            <p>completed playlists</p>
         </div>
         <div class="box">
            <h3><?= $completed_videos ?></h3>
            <p>completed videos</p>
         </div>

         <div class="box">
            <h3><?= $total_likes; ?></h3>
            <p>total likes</p>
            <a href="likes" class="btn">view likes</a>
         </div>
         <div class="box">
            <h3><?= $total_comments; ?></h3>
            <p>total comments</p>
            <a href="comments" class="btn">view comments</a>
         </div>
         <div class="box">
            <h3><?= $total_bookmarked; ?></h3>
            <p>total bookmarked</p>
            <a href="bookmark" class="btn">view bookmark</a>
         </div>


      </div>
      <?php
         }else{ 
      ?>
      <div class="box tutor">
         <h3 class="title">become a tutor</h3>
         <p class="sub-title">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa, laudantium.</p>
         <a href="tutor/register" class="inline-btn">get started</a>
      </div>
      <div class="box">
         <h3 class="title">top categories</h3>
         <div class="flex">
            <a href="search_playlist?"><i class="fas fa-code"></i><span>development</span></a>
            <a href="#"><i class="fas fa-chart-simple"></i><span>business</span></a>
            <a href="#"><i class="fas fa-pen"></i><span>design</span></a>
            <a href="#"><i class="fas fa-chart-line"></i><span>marketing</span></a>
            <a href="#"><i class="fas fa-music"></i><span>music</span></a>
            <a href="#"><i class="fas fa-camera"></i><span>photography</span></a>
            <a href="#"><i class="fas fa-cog"></i><span>software</span></a>
            <a href="#"><i class="fas fa-vial"></i><span>science</span></a>
         </div>
      </div>
      <div class="box">
         <h3 class="title">popular topics</h3>
         <div class="flex">
            <a href="#"><i class="fab fa-html5"></i><span>HTML</span></a>
            <a href="#"><i class="fab fa-css3"></i><span>CSS</span></a>
            <a href="#"><i class="fab fa-js"></i><span>javascript</span></a>
            <a href="#"><i class="fab fa-react"></i><span>react</span></a>
            <a href="#"><i class="fab fa-php"></i><span>PHP</span></a>
            <a href="#"><i class="fab fa-bootstrap"></i><span>bootstrap</span></a>
         </div>
      </div>
      <!-- <div class="box" style="text-align: center;">
         <h3 class="title">please login or register</h3>
          <div class="flex-btn" style="padding-top: .5rem;">
            <a href="login" class="option-btn">login</a>
            <a href="register" class="option-btn">register</a>
         </div>
      </div> -->
      <?php
      }
      ?>
   </div>
</section>

<!-- quick select section ends -->

<!-- playlists section starts  -->

<section class="playlists">
   <h1 class="heading">all playlists</h1>
   <div class="box-container">
      <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlist` WHERE status = ? ORDER BY date DESC");
         $select_playlists->execute(['active']);
         if($select_playlists->rowCount() > 0){
            while($fetch_playlists = $select_playlists->fetch(PDO::FETCH_ASSOC)){
               $playlists_id = $fetch_playlists['id'];

               $select_videos = $conn->prepare("SELECT * FROM `content` WHERE playlist_id = ?");
               $select_videos->execute([$playlists_id]);
               $total_videos = $select_videos->rowCount();

               $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ?");
               $select_tutor->execute([$fetch_playlists['tutor_id']]);
               $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);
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
               <span><?= $fetch_playlists['date']; ?></span>
            </div>
         </div>

         <a href="playlist?get_id=<?= $playlists_id; ?>" class="playlist-card">
            <div class="thumb">
               <span><?= $total_videos; ?></span>
               <img src="uploaded_files/<?= $fetch_playlists['thumb']; ?>" alt="">
            </div>
            <h3 class="title"><?= $fetch_playlists['title']; ?></h3>
         </a>

      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no playlists added yet!</p>';
      }
      ?>
   </div>
   <div class="more-btn">
      <a href="playlists" class="inline-option-btn">view more</a>
   </div>
</section>

<!-- playlists section ends -->

<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>