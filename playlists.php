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

<!-- playlist section starts  -->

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
</section>

<!-- playlist section ends -->

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>