<?php

require_once(BASE_PATH . '/components/connect.php');
require_once(BASE_PATH . '/components/tutor_session_check.php');

if(!isset($_SESSION['tutor_id'])){
   header('location:/sipandai/tutor/login');
   exit();
}

$tutor_id = $_SESSION['tutor_id'];
$message = [];

// fungsi convert youtube ke embed
function convertToEmbed($url) {

   // youtube biasa
   if(strpos($url, 'youtube.com/watch?v=') !== false){
      parse_str(parse_url($url, PHP_URL_QUERY), $params);
      if(isset($params['v'])){
         return 'https://www.youtube.com/embed/' . $params['v'];
      }
   }

   // youtube short
   if(strpos($url, 'youtu.be/') !== false){
      $video_id = basename(parse_url($url, PHP_URL_PATH));
      return 'https://www.youtube.com/embed/' . $video_id;
   }

   // selain youtube
   return $url;
}

if(isset($_POST['submit'])){

   // ===== BASIC DATA =====
   $id = unique_id();

   $status = filter_var($_POST['status'], FILTER_SANITIZE_SPECIAL_CHARS);
   $title = filter_var($_POST['title'], FILTER_SANITIZE_SPECIAL_CHARS);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_SPECIAL_CHARS);
   $playlist = filter_var($_POST['playlist'], FILTER_SANITIZE_SPECIAL_CHARS);

   $video_type = filter_var($_POST['video_type'], FILTER_SANITIZE_SPECIAL_CHARS);

   // validasi video type
   if($video_type != 'upload' && $video_type != 'link'){
      $message[] = 'invalid video type!';
   }

   // ===== THUMBNAIL =====
   $thumb = $_FILES['thumb']['name'];
   $thumb = filter_var($thumb, FILTER_SANITIZE_SPECIAL_CHARS);
   $thumb_ext = pathinfo($thumb, PATHINFO_EXTENSION);
   $rename_thumb = unique_id().'.'.$thumb_ext;
   $thumb_size = $_FILES['thumb']['size'];
   $thumb_tmp_name = $_FILES['thumb']['tmp_name'];
   $thumb_folder = './uploaded_files/'.$rename_thumb;

   if($thumb_size > 2000000){
      $message[] = 'image size is too large!';
   }

   // ===== VIDEO HANDLING =====
   $rename_video = '';

   if($video_type == 'upload'){

      if(!empty($_FILES['video']['name'])){
         $video = $_FILES['video']['name'];
         $video = filter_var($video, FILTER_SANITIZE_SPECIAL_CHARS);
         $video_ext = pathinfo($video, PATHINFO_EXTENSION);

         $rename_video = unique_id().'.'.$video_ext;
         $video_tmp_name = $_FILES['video']['tmp_name'];
         $video_folder = './uploaded_files/'.$rename_video;

      } else {
         $message[] = 'please upload a video file!';
      }

   } 
   else if($video_type == 'link'){

      if(!empty($_POST['video_link'])){
         $video = $_POST['video_link'];
         $video = filter_var($video, FILTER_SANITIZE_URL);

         if(!filter_var($video, FILTER_VALIDATE_URL)){
            $message[] = 'invalid video link!';
         } else {
            $rename_video = convertToEmbed($video);
         }

      } else {
         $message[] = 'please enter video link!';
      }
   }

   // validasi akhir
   if(empty($rename_video)){
      $message[] = 'video is required!';
   }

   // ===== INSERT DATA =====
   if(empty($message)){

      $add_playlist = $conn->prepare("INSERT INTO `content`(id, tutor_id, playlist_id, title, description, video, thumb, status) VALUES(?,?,?,?,?,?,?,?)");
      $add_playlist->execute([
         $id, 
         $tutor_id, 
         $playlist, 
         $title, 
         $description, 
         $rename_video, 
         $rename_thumb, 
         $status
      ]);

      // upload thumbnail
      move_uploaded_file($thumb_tmp_name, $thumb_folder);

      // upload video jika tipe upload
      if($video_type == 'upload'){
         move_uploaded_file($video_tmp_name, $video_folder);
      }

      $message[] = 'new content uploaded!';
   }

}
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

<section class="video-form">

   <h1 class="heading">upload content</h1>

   <form action="" method="post" enctype="multipart/form-data">
      <p>video status <span>*</span></p>
      <select name="status" class="box" required>
         <option value="" selected disabled>-- select status</option>
         <option value="active">active</option>
         <option value="deactive">deactive</option>
      </select>
      <p>video title <span>*</span></p>
      <input type="text" name="title" maxlength="100" required placeholder="enter video title" class="box">
      <p>video description <span>*</span></p>
      <textarea name="description" class="box" required placeholder="write description" maxlength="1000" cols="30" rows="10"></textarea>
      <p>video playlist <span>*</span></p>
      <select name="playlist" class="box" required>
         <option value="" disabled selected>--select playlist</option>
         <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlist` WHERE tutor_id = ?");
         $select_playlists->execute([$tutor_id]);
         if($select_playlists->rowCount() > 0){
            while($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)){
         ?>
         <option value="<?= $fetch_playlist['id']; ?>"><?= $fetch_playlist['title']; ?></option>
         <?php
            }
         ?>
         <?php
         }else{
            echo '<option value="" disabled>no playlist created yet!</option>';
         }
         ?>
      </select>
      <p>select thumbnail <span>*</span></p>
      <input type="file" name="thumb" accept="image/*" required class="box">
      
      <!-- <p>select video <span>*</span></p>
      <input type="file" name="video" accept="video/*" required class="box"> -->
      
      <p>video source <span>*</span></p>
      <select name="video_type" class="box" required>
         <option value="" disabled selected>-- select type --</option>
         <option value="upload">Upload File</option>
         <option value="link">Video Link</option>
      </select>

      <p>upload video file</p>
      <input type="file" name="video" accept="video/*" class="box">

      <p>or video link</p>
      <input type="text" name="video_link" placeholder="enter youtube/vimeo link" class="box">

      <input type="submit" value="upload video" name="submit" class="btn">
   </form>

</section>

<?php include (BASE_PATH . '/components/footer.php'); ?>

<script src="../js/tutor_script.js"></script>

</body>
</html>