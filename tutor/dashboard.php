<?php

require_once(BASE_PATH . '/components/connect.php');

require_once (BASE_PATH . '/components/tutor_session_check.php'); // ini WAJIB


$select_contents = $conn->prepare("SELECT * FROM `content` WHERE tutor_id = ?");
$select_contents->execute([$tutor_id]);
$total_contents = $select_contents->rowCount();

$select_playlists = $conn->prepare("SELECT * FROM `playlist` WHERE tutor_id = ?");
$select_playlists->execute([$tutor_id]);
$total_playlists = $select_playlists->rowCount();

$select_likes = $conn->prepare("SELECT * FROM `likes` WHERE tutor_id = ?");
$select_likes->execute([$tutor_id]);
$total_likes = $select_likes->rowCount();

$select_comments = $conn->prepare("SELECT * FROM `comments` WHERE tutor_id = ?");
$select_comments->execute([$tutor_id]);
$total_comments = $select_comments->rowCount();
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/tutor_style.css">

</head>
<body>

<?php include (BASE_PATH . '/components/tutor_header.php'); ?>
   
<section class="dashboard">

   <h1 class="heading">dashboard</h1>

   <div class="box-container">

      <div class="box">
         <h3>welcome tutor!</h3>
         <p><?= $fetch_profile['name']; ?></p>
         <a href="/sipandai/tutor/profile" class="btn">view profile</a>
      </div>

      <div class="box">
         <h3><?= $total_likes; ?></h3>
         <p>total likes</p>
         <a href="/sipandai/tutor/likes" class="btn">view likes</a>
      </div>

      <div class="box">
         <h3><?= $total_comments; ?></h3>
         <p>total comments</p>
         <a href="/sipandai/tutor/comments" class="btn">view comments</a>
      </div>

      <div class="box">
         <h3><?= $total_contents; ?></h3>
         <p>total video</p>
         <a href="/sipandai/tutor/add-content" class="btn">add new content</a>
      </div>

      <div class="box">
         <h3><?= $total_playlists; ?></h3>
         <p>total playlists</p>
         <a href="/sipandai/tutor/add-playlist" class="btn">add new playlist</a>
      </div>

      <div class="box">
         <h3 style="margin-bottom:18px">quick select</h3>
         <a href="/sipandai/tutor/contents" class="option-btn">contents</a>
         <!-- <a href="/sipandai/tutor/update" class="option-btn">update profile</a> -->
         <a href="./login.php" class="option-btn">login student</a>
         <!-- <a href="./register.php" class="option-btn">register student</a> -->
      </div>

   </div>
</section>

<?php include (BASE_PATH . '/components/footer.php'); ?>

<script src="../js/tutor_script.js"></script>

</body>
</html>