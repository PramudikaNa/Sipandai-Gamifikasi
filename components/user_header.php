<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
}
?>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <section class="flex">

      <a href="/sipandai/home" class="logo">.SiPandai</a>

      <form action="search-playlist" method="post" class="search-form">
         <input type="text" name="search_playlist" placeholder="search playlists..." required maxlength="100">
         <button type="submit" class="fas fa-search" name="search_playlist_btn"></button>
      </form>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <img src="uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
         <h3><?= $fetch_profile['name']; ?></h3>
         <span>student</span>
         <a href="tutor/register" class="btn">become a tutor</a>
         <!-- <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="option-btn">register</a>
         </div> -->
         <a href="components/user_logout.php" onclick="return confirm('logout from this website?');" class="delete-btn">logout</a>
         <?php
            }else{
         ?>
         <h3>please login or register</h3>
          <!-- <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
         </div>
          <div class="flex-btn">
            <a href="register.php" class="option-btn">register</a>
         </div> -->
         <?php
            }
         ?>
      </div>
   </section>
         <?php if(isset($fetch_profile)){ ?>
            <?php
            $current_xp = $fetch_profile['xp'];

            $xp_start = floor($current_xp / 100) * 100;
            $xp_end = $xp_start + 100;

            $xp_progress = (($current_xp - $xp_start) / 100) * 100;
            ?>
            <div class="xp-bar-bg">
               <div class="xp-bar-fill" style="width: <?= $xp_progress; ?>%;"></div>
            </div>
         <?php } ?>
</header>

<!-- header section ends -->

<!-- side bar section starts  -->

<div class="side-bar">

   <div class="close-side-bar">
      <i class="fas fa-times"></i>
   </div>

   <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            if($select_profile->rowCount() > 0){
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <img src="uploaded_files/<?= $fetch_profile['image']; ?>" alt="">
         <h3 class="name"><a href="profile"><?= $fetch_profile['name']; ?></a></h3>
         <span>student</span>
         <div class="flex">
            <p class="user-level">
               Level <?= $fetch_profile['level']; ?>
            </p>
            <p class="xp-text">
               <?= $current_xp - $xp_start; ?>/100 XP
            </p>
         </div>
         <?php
            }else{
         ?>
         <h3>please login or register</h3>
         <div class="flex-btn" style="padding-top: .5rem;">
            <a href="login" class="inline-btn">login</a>
            <a href="register" class="inline-btn">register</a>
         </div>
         <?php
            }
         ?>
      </div>

   <nav class="navbar">
      <a href="home"><i class="fas fa-home"></i><span>home</span></a>
      <a href="playlists"><i class="fa-solid fa-bars-staggered"></i><span>playlists</span></a>
      <a href="bookmark"><i class="fas fa-bookmark"></i><span>bookmark</span></a>
      <a href="teachers"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="leaderboard"><i class="fas fa-trophy"></i><span>leaderboard</span></a>
      <a href="about"><i class="fas fa-question"></i><span>about us</span></a>
      <a href="contact"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>

</div>

<!-- side bar section ends -->