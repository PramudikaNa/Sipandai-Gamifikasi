<?php

include 'components/connect.php';
require_once 'components/user_session_check.php';

if(isset($_GET['get_id'])){
   $get_id = $_GET['get_id'];
}else{
   $get_id = '';
   header('location:home');
}

if(isset($_POST['like_content'])){

   if($user_id != ''){

      $content_id = $_POST['content_id'] ?? '';

      if($content_id == ''){
         die('Content ID tidak ditemukan');
      }

      $content_id = filter_var($content_id, FILTER_SANITIZE_SPECIAL_CHARS);

      // Cek content ada atau tidak
      $select_content = $conn->prepare("SELECT tutor_id FROM `content` WHERE id = ? LIMIT 1");
      $select_content->execute([$content_id]);

      if($select_content->rowCount() == 0){
         die('Content tidak ditemukan');
      }

      $fetch_content = $select_content->fetch(PDO::FETCH_ASSOC);
      $tutor_id = $fetch_content['tutor_id'];

      // Cek apakah sudah like
      $select_likes = $conn->prepare("SELECT id FROM `likes` WHERE user_id = ? AND content_id = ?");
      $select_likes->execute([$user_id, $content_id]);

      if($select_likes->rowCount() > 0){
         // Hapus like
         $remove_likes = $conn->prepare("DELETE FROM `likes` WHERE user_id = ? AND content_id = ?");
         $remove_likes->execute([$user_id, $content_id]);

         $message[] = 'removed from likes!';
      }else{
         // Generate ID unik (20 char)
         $like_id = uniqid();

         // Insert like baru (tanpa date karena otomatis CURRENT_TIMESTAMP)
         $insert_likes = $conn->prepare("INSERT INTO `likes`(id, user_id, tutor_id, content_id) VALUES(?,?,?,?)");
         $insert_likes->execute([$like_id, $user_id, $tutor_id, $content_id]);

         $message[] = 'added to likes!';

         // total likes user
         $count_likes = $conn->prepare("
            SELECT COUNT(*) as total
            FROM likes
            WHERE user_id = ?
         ");

         $count_likes->execute([$user_id]);

         $likes_data = $count_likes->fetch(PDO::FETCH_ASSOC);

         $total_likes = $likes_data['total'];


         // badge like "Supporter
         if($total_likes >= 10){

            $badge_name = 'Supporter';
            $badge_icon = '❤️';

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
   }else{
      $message[] = 'please login first!';
   }
}

if(isset($_POST['add_comment'])){

   if($user_id != ''){

      $id = unique_id();
      $comment_box = $_POST['comment_box'];
      $comment_box = filter_var($comment_box, FILTER_SANITIZE_SPECIAL_CHARS);
      $content_id = $_POST['content_id'];
      $content_id = filter_var($content_id, FILTER_SANITIZE_SPECIAL_CHARS);

      $select_content = $conn->prepare("SELECT * FROM `content` WHERE id = ? LIMIT 1");
      $select_content->execute([$content_id]);
      $fetch_content = $select_content->fetch(PDO::FETCH_ASSOC);

      $tutor_id = $fetch_content['tutor_id'];

      if($select_content->rowCount() > 0){

         $select_comment = $conn->prepare("SELECT * FROM `comments` WHERE content_id = ? AND user_id = ? AND tutor_id = ? AND comment = ?");
         $select_comment->execute([$content_id, $user_id, $tutor_id, $comment_box]);

         if($select_comment->rowCount() > 0){
            $message[] = 'comment already added!';
         }else{
            $insert_comment = $conn->prepare("INSERT INTO `comments`(id, content_id, user_id, tutor_id, comment) VALUES(?,?,?,?,?)");
            $insert_comment->execute([$id, $content_id, $user_id, $tutor_id, $comment_box]);
            $message[] = 'new comment added!';
            // total comment user
            $count_comment = $conn->prepare("
               SELECT COUNT(*) as total
               FROM comments
               WHERE user_id = ?
            ");

            $count_comment->execute([$user_id]);

            $comment_data = $count_comment->fetch(PDO::FETCH_ASSOC);

            $total_comment = $comment_data['total'];


            // badge active commenter
            if($total_comment >= 10){

               $badge_name = 'Active Commenter';
               $badge_icon = '💬';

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
      }else{
         $message[] = 'something went wrong!';
      }

   }else{
      $message[] = 'please login first!';
   }

}

if(isset($_POST['delete_comment'])){

   $delete_id = $_POST['comment_id'];
   $delete_id = filter_var($delete_id, FILTER_SANITIZE_SPECIAL_CHARS);

   $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE id = ?");
   $verify_comment->execute([$delete_id]);

   if($verify_comment->rowCount() > 0){
      $delete_comment = $conn->prepare("DELETE FROM `comments` WHERE id = ?");
      $delete_comment->execute([$delete_id]);
      $message[] = 'comment deleted successfully!';
   }else{
      $message[] = 'comment already deleted!';
   }

}

if(isset($_POST['update_now'])){

   $update_id = $_POST['update_id'];
   $update_id = filter_var($update_id, FILTER_SANITIZE_SPECIAL_CHARS);
   $update_box = $_POST['update_box'];
   $update_box = filter_var($update_box, FILTER_SANITIZE_SPECIAL_CHARS);

   $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE id = ? AND comment = ?");
   $verify_comment->execute([$update_id, $update_box]);

   if($verify_comment->rowCount() > 0){
      $message[] = 'comment already added!';
   }else{
      $update_comment = $conn->prepare("UPDATE `comments` SET comment = ? WHERE id = ?");
      $update_comment->execute([$update_box, $update_id]);
      $message[] = 'comment edited successfully!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>watch video</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<?php
   if(isset($_POST['edit_comment'])){
      $edit_id = $_POST['comment_id'];
      $edit_id = filter_var($edit_id, FILTER_SANITIZE_SPECIAL_CHARS);
      $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE id = ? LIMIT 1");
      $verify_comment->execute([$edit_id]);
      if($verify_comment->rowCount() > 0){
         $fetch_edit_comment = $verify_comment->fetch(PDO::FETCH_ASSOC);
?>
<section class="edit-comment">
   <h1 class="heading">edit comment</h1>
   <form action="" method="post">
      <input type="hidden" name="update_id" value="<?= $fetch_edit_comment['id']; ?>">
      <textarea name="update_box" class="box" maxlength="1000" required placeholder="please enter your comment" cols="30" rows="10"><?= $fetch_edit_comment['comment']; ?></textarea>
      <div class="flex">
         <a href="watch-content?get_id=<?= $get_id; ?>" class="inline-option-btn">cancel edit</a>
         <input type="submit" value="update now" name="update_now" class="inline-btn">
      </div>
   </form>
</section>
<?php
   }else{
      $message[] = 'comment was not found!';
   }
}
?>

<!-- watch video section starts  -->

<section class="watch-video">

   <?php
      $select_content = $conn->prepare("SELECT * FROM `content` WHERE id = ? AND status = ?");
      $select_content->execute([$get_id, 'active']);
      if($select_content->rowCount() > 0){
         while($fetch_content = $select_content->fetch(PDO::FETCH_ASSOC)){
            $content_id = $fetch_content['id'];

            $playlist_id = $fetch_content['playlist_id']; // tambahkan ini

            // TRACKING PROGRESS (2)
            $check_progress = $conn->prepare("SELECT * FROM progress WHERE user_id = ? AND content_id = ?");
            $check_progress->execute([$user_id, $content_id]);

            if($check_progress->rowCount() == 0){
               $insert_progress = $conn->prepare("INSERT INTO progress (user_id, content_id, playlist_id, status) VALUES (?, ?, ?, ?) ");
               $insert_progress->execute([$user_id, $content_id, $playlist_id, 'in_progress']);
            }

            $select_videos = $conn->prepare("SELECT id FROM content WHERE playlist_id = ? AND status = ? ORDER BY date ASC");
            $select_videos->execute([$playlist_id, 'active']);

            $allow_access = true;

            while($video_row = $select_videos->fetch(PDO::FETCH_ASSOC)){

               // stop saat ketemu video sekarang
               if($video_row['id'] == $content_id){
                  break;
               }

               $check_progress = $conn->prepare("SELECT status FROM progress WHERE user_id = ? AND content_id = ?");
               $check_progress->execute([$user_id, $video_row['id']]);

               $progress_data = $check_progress->fetch(PDO::FETCH_ASSOC);

               if(!$progress_data || $progress_data['status'] != 'completed'){
                  $allow_access = false;
                  break;
               }
            }

            if(!$allow_access){
               echo '<p class="empty">🔒 Video ini terkunci. Selesaikan video sebelumnya terlebih dahulu.</p>';
               exit;
            }

            $select_likes = $conn->prepare("SELECT * FROM `likes` WHERE content_id = ?");
            $select_likes->execute([$content_id]);
            $total_likes = $select_likes->rowCount();  

            $verify_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND content_id = ?");
            $verify_likes->execute([$user_id, $content_id]);

            $select_tutor = $conn->prepare("SELECT * FROM `tutors` WHERE id = ? LIMIT 1");
            $select_tutor->execute([$fetch_content['tutor_id']]);
            $fetch_tutor = $select_tutor->fetch(PDO::FETCH_ASSOC);

            $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE content_id = ?");
            $select_comments->execute([$content_id]);
            $total_comments = $select_comments->rowCount();
   ?>
   <div class="watch-container">
      <div class="video-details">
         <?php
         $video = $fetch_content['video'];
         $is_link = filter_var($video, FILTER_VALIDATE_URL);
         ?>

         <?php if(filter_var($video, FILTER_VALIDATE_URL)): ?>
            <!-- VIDEO DARI LINK (YouTube / Vimeo) -->
            <iframe 
               class="video"
               src="<?= $video; ?>" 
               frameborder="0" 
               allowfullscreen>
            </iframe>

            <script>
            function markComplete(){
               fetch('update_progress.php?content_id=<?= $content_id ?>&playlist_id=<?= $playlist_id ?>')
               .then(() => {alert('Video ditandai selesai'), location.reload()});
            }
            </script>

         <?php else: ?>

            <!-- VIDEO FILE UPLOAD -->
            <video 
               id="videoPlayer"
               data-content-id="<?= $content_id ?>"
               data-playlist-id="<?= $playlist_id ?>"
               src="uploaded_files/<?= $video; ?>" 
               class="video" 
               poster="uploaded_files/<?= $fetch_content['thumb']; ?>" 
               controls autoplay>
            </video>

         <?php endif; ?>
         <form action="watch-content?get_id=<?= $content_id ?>" method="post" class="flex">
            <div>
               <h3 class="title"><?= $fetch_content['title']; ?></h3>
               <div class="info">
                  <p><i class="fas fa-calendar"></i><span><?= $fetch_content['date']; ?></span></p>
                  <p><i class="fas fa-heart"></i><span><?= $total_likes; ?></span></p>
                  <p><i class="fas fa-comment"></i><span><?= $total_comments; ?></span></p>
               </div>
            </div>

            <div class="buttons-group">
               <input type="hidden" name="content_id" value="<?= $content_id; ?>">

               <?php if($verify_likes->rowCount() > 0){ ?>
                  <button type="submit" name="like_content"><i class="fas fa-heart"></i><span>liked</span></button>
                  <?php
                  }else{
                  ?>
                  <button type="submit" name="like_content"><i class="far fa-heart"></i><span>like</span></button>
               <?php } ?>

               <!-- <button type="button" onclick="markComplete()" class="inline-btn">done</button> -->

               <?php
               $check_done = $conn->prepare("SELECT status FROM progress WHERE user_id = ? AND content_id = ?");
               $check_done->execute([$user_id, $content_id]);
               $done_status = $check_done->fetch(PDO::FETCH_ASSOC);
               ?>

               <?php if($is_link): ?>
                  <button 
                     type="button"
                     onclick="markComplete()"
                     class="done-btn <?= ($done_status && $done_status['status'] == 'completed') ? 'completed' : '' ?>"
                     <?= ($done_status && $done_status['status'] == 'completed') ? 'disabled' : '' ?>
                  >
                     Done
                  </button>
               <?php endif; ?>
            </div>
            
         </form>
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
            <!-- <form action="" method="post">
            <input type="hidden" name="content_id" value="<?= $content_id; ?>">
            <a href="playlist?get_id=<?= $fetch_content['playlist_id']; ?>" class="inline-btn">view playlist</a>
         </form> -->
         </div>
         
         <!-- <form action="tutor_profile.php" method="post">
               <input type="hidden" name="tutor_email" value="<?= $fetch_tutor['email']; ?>">
               <input type="submit" value="view profile" name="tutor_fetch" class="inline-btn">
         </form> -->
         <div class="description"><p><?= $fetch_content['description']; ?></p></div>
      </div>
   
      <div class="watch-playlist-progress">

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

         <!-- PROGRESS BAR -->
         <div class="watch-progress-bar-bg">
            <div class="watch-progress-bar-fill" style="width:<?= $percent ?>%;">
               <?= round($percent) ?>%
            </div>
         </div>

         <!-- LIST VIDEO -->
         <?php
         $select_videos = $conn->prepare("SELECT * FROM content WHERE playlist_id = ? AND status = ? ORDER BY date ASC");
         $select_videos->execute([$playlist_id, 'active']);

         $videos = $select_videos->fetchAll(PDO::FETCH_ASSOC);

         foreach($videos as $index => $video_row): ?>

            <?php
               $vid_id = $video_row['id'];

               $check_progress = $conn->prepare("SELECT status FROM progress WHERE user_id = ? AND content_id = ?");
               $check_progress->execute([$user_id, $vid_id]);

               $progress = $check_progress->fetch(PDO::FETCH_ASSOC);
               $status = $progress ? $progress['status'] : 'not_started';
            ?>

            <?php if($status == 'completed'): ?>
               <p><i class="fas fa-check">
                  <a 
                     class="<?= ($vid_id == $content_id) ? 'active' : '' ?>" 
                     href="<?= BASE_URL ?>index.php?url=watch-content&get_id=<?= $vid_id ?>">
                     <?= $video_row['title']; ?>
                  </a></i>
               </p>

            <?php elseif($vid_id == $content_id): ?>

               <p><i class="fas fa-play">
                  <a href="<?= BASE_URL ?>index.php?url=watch-content&get_id=<?= $vid_id ?>">
                     <?= $video_row['title']; ?></a></i>
               </p>
            <?php else: ?>
               <?php
                  $locked = false;

                  if($index > 0){
                     $prev_video = $videos[$index - 1]['id'];

                     $cp = $conn->prepare("SELECT status FROM progress WHERE user_id = ? AND content_id = ?");
                     $cp->execute([$user_id, $prev_video]);

                     $pd = $cp->fetch(PDO::FETCH_ASSOC);

                     if(!$pd || $pd['status'] != 'completed'){
                        $locked = true;
                     }
                  }
               ?>

               <?php if($locked): ?>

                  <p class="locked"><i class="fas fa-lock">
                     <a href="<?= BASE_URL ?>index.php?url=watch-content&get_id=<?= $vid_id ?>">
                        <?= $video_row['title']; ?></a></i>
                  </p>

               <?php else: ?>

                  <p><i class="fas fa-play">
                     <a href="watch-content?get_id=<?= $vid_id ?>">
                        <?= $video_row['title']; ?>
                     </a></i>
                  </p>

               <?php endif; ?>

            <?php endif; ?>

         <?php endforeach; ?>
      </div>
   </div>

   <?php
         }
      }else{
         echo '<p class="empty">no videos added yet!</p>';
      }
   ?>
</section>

<!-- watch video section ends -->

<!-- comments section starts  -->

<section class="comments">

   <h1 class="heading">add a comment</h1>

   <form action="" method="post" class="add-comment">
      <input type="hidden" name="content_id" value="<?= $get_id; ?>">
      <textarea name="comment_box" required placeholder="write your comment..." maxlength="1000" cols="30" rows="10"></textarea>
      <input type="submit" value="add comment" name="add_comment" class="inline-btn">
   </form>

   <h1 class="heading">user comments</h1>

   
   <div class="show-comments">
      <?php
         $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE content_id = ?");
         $select_comments->execute([$get_id]);
         if($select_comments->rowCount() > 0){
            while($fetch_comment = $select_comments->fetch(PDO::FETCH_ASSOC)){   
               $select_commentor = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
               $select_commentor->execute([$fetch_comment['user_id']]);
               if($select_commentor->rowCount() > 0){
                  $fetch_commentor = $select_commentor->fetch(PDO::FETCH_ASSOC);
               }else{
                  continue;
               }
      ?>
      <div class="box" style="<?php if($fetch_comment['user_id'] == $user_id){echo 'order:-1;';} ?>">
         <div class="user">
            <img src="uploaded_files/<?= $fetch_commentor['image']; ?>" alt="">
            <div>
               <h3><?= $fetch_commentor['name']; ?></h3>
               <span><?= $fetch_comment['date']; ?></span>
            </div>
         </div>
         <p class="text"><?= $fetch_comment['comment']; ?></p>
         <?php
            if($fetch_comment['user_id'] == $user_id){ 
         ?>
         <form action="" method="post" class="flex-btn">
            <input type="hidden" name="comment_id" value="<?= $fetch_comment['id']; ?>">
            <button type="submit" name="edit_comment" class="inline-option-btn">edit comment</button>
            <button type="submit" name="delete_comment" class="inline-delete-btn" onclick="return confirm('delete this comment?');">delete comment</button>
         </form>
         <?php
         }
         ?>
      </div>
      <?php
       }
      }else{
         echo '<p class="empty">no comments added yet!</p>';
      }
      ?>
      </div>
   
</section>

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>
   
</body>
</html>