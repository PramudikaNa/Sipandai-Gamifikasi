<?php

require_once(BASE_PATH . '/components/connect.php');

require_once (BASE_PATH . '/components/tutor_session_check.php');

if (session_status() === PHP_SESSION_NONE) {
   session_start();
}

if(!isset($_SESSION['tutor_id'])){
   header('location:tutor/login');
   exit();
}
if(isset($_POST['delete_like'])){

   $delete_id = $_POST['like_id'];
   $delete_id = filter_var($delete_id, FILTER_SANITIZE_SPECIAL_CHARS);

   $verify_like = $conn->prepare("SELECT * FROM `likes` WHERE id = ?");
   $verify_like->execute([$delete_id]);

   if($verify_like->rowCount() > 0){
      $delete_like = $conn->prepare("DELETE FROM `likes` WHERE id = ?");
      $delete_like->execute([$delete_id]);
      $message[] = 'like deleted successfully!';
   }else{
      $message[] = 'like already deleted!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Likes</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/tutor_style.css">

</head>
<body>

<?php include (BASE_PATH . '/components/tutor_header.php'); ?>
   
<section class="likes">

   <h1 class="heading">user likes</h1>
   <div class="show-likes">
      <?php
         $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE tutor_id = ?");
         $select_likes->execute([$tutor_id]);

         if($select_likes->rowCount() > 0){
            while($fetch_like = $select_likes->fetch(PDO::FETCH_ASSOC)){

               // Ambil data user yang like
               $select_user = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
               $select_user->execute([$fetch_like['user_id']]);
               $fetch_user = $select_user->fetch(PDO::FETCH_ASSOC);

               // Ambil data content yang di-like
               $select_content = $conn->prepare("SELECT * FROM `content` WHERE id = ?");
               $select_content->execute([$fetch_like['content_id']]);
               $fetch_content = $select_content->fetch(PDO::FETCH_ASSOC);
      ?>
      <div class="box">
         <div class="like-content">
            <p><?= $fetch_content['title']; ?></p>
         </div>

         <div class="user">
            <img src="../uploaded_files/<?= $fetch_user['image']; ?>" alt="">
            <div>
               <h3><?= $fetch_user['name']; ?></h3>
               <span><?= $fetch_like['date']; ?></span>
            </div>
         </div>

         <form action="" method="post" class="flex-btn">
            <input type="hidden" name="like_id" value="<?= $fetch_like['id']; ?>">
            <button type="submit" name="delete_like" class="inline-delete-btn" onclick="return confirm('delete this like?');">delete like</button>
            <a href="/sipandai/tutor/view-content?get_id=<?= $fetch_content['id']; ?>" class="inline-btn">view content</a>
         </form>
      </div>
      <?php
            }
         }else{
            echo '<p class="empty">no likes yet!</p>';
         }
      ?>
   </div>

</section>

<?php include (BASE_PATH . '/components/footer.php'); ?>

<script src="../js/tutor_script.js"></script>

</body>
</html>