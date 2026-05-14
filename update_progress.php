<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){

   $user_id = $_SESSION['user_id'];

   $content_id = $_GET['content_id'];
   $playlist_id = $_GET['playlist_id'];

   // cek progress video
   $check_progress = $conn->prepare("SELECT * FROM progress WHERE user_id = ? AND content_id = ? ");

   $check_progress->execute([$user_id, $content_id]);

   $progress = $check_progress->fetch(PDO::FETCH_ASSOC);

   // hanya jika belum completed
   if($progress){

      // hanya update jika belum completed
      if($progress['status'] != 'completed'){

         $update = $conn->prepare("UPDATE progress SET status = 'completed' WHERE user_id = ? AND content_id = ? ");

         $update->execute([$user_id, $content_id]);

         // tambah XP video
         $add_xp = $conn->prepare("UPDATE users SET xp = xp + 5 WHERE id = ? ");

         $add_xp->execute([$user_id]);

      }

      // update progress
      $total_completed = $conn->prepare("SELECT COUNT(*) as total FROM progress WHERE user_id = ? AND status = 'completed' ");

      $total_completed->execute([$user_id]);

      $completed_data = $total_completed->fetch(PDO::FETCH_ASSOC);

      $completed_videos = $completed_data['total'];

      if($completed_videos == 1){

      $check_badge = $conn->prepare("SELECT * FROM achievements WHERE user_id = ? AND badge_name = ? ");

      $badge_name = 'First Video';
      $badge_icon = '🏅';

      $check_badge->execute([$user_id, $badge_name]);

      if($check_badge->rowCount() == 0){

         $insert_badge = $conn->prepare("INSERT INTO achievements (user_id, badge_name, badge_icon) VALUES (?, ?, ?) ");

         $insert_badge->execute([
            $user_id,
            $badge_name,
            $badge_icon
         ]);
      }
   }

      // ambil XP terbaru
      $get_user = $conn->prepare("SELECT xp FROM users WHERE id = ? ");

      $get_user->execute([$user_id]);

      $user_data = $get_user->fetch(PDO::FETCH_ASSOC);

      $xp = $user_data['xp'];

      // hitung level
      $new_level = floor($xp / 100) + 1;

      // update level
      $update_level = $conn->prepare("UPDATE users SET level = ? WHERE id = ? ");

      $update_level->execute([$new_level, $user_id]);

      // LEVEL BADGES

      $level_badges = [

         5 => ['Rising Star', '⭐'],
         10 => ['Elite Learner', '💎'],
         20 => ['Master', '🔥'],
         50 => ['Legend', '👑'],

      ];

      foreach($level_badges as $required_level => $badge){

         if($new_level >= $required_level){

            $badge_name = $badge[0];
            $badge_icon = $badge[1];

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

      // cek playlist selesai
      // total video pada playlist
      $total_videos_query = $conn->prepare("SELECT COUNT(*) as total FROM content WHERE playlist_id = ? AND status = 'active' ");

      $total_videos_query->execute([$playlist_id]);

      $total_videos_data = $total_videos_query->fetch(PDO::FETCH_ASSOC);

      $total_playlist_videos = $total_videos_data['total'];


      // total completed user pada playlist
      $completed_query = $conn->prepare("SELECT COUNT(*) as total FROM progress WHERE user_id = ? AND playlist_id = ? AND status = 'completed' ");

      $completed_query->execute([$user_id, $playlist_id]);

      $completed_data = $completed_query->fetch(PDO::FETCH_ASSOC);

      $total_completed_playlist = $completed_data['total'];


      // jika semua video selesai
      if($total_playlist_videos == $total_completed_playlist){

         // cek agar tidak duplicate
         $verify = $conn->prepare("SELECT * FROM playlist_completion WHERE user_id = ? AND playlist_id = ? ");

         $verify->execute([$user_id, $playlist_id]);

         if($verify->rowCount() == 0){

            // simpan history playlist selesai
            $insert = $conn->prepare("INSERT INTO playlist_completion (user_id, playlist_id) VALUES (?, ?) ");

            $insert->execute([$user_id, $playlist_id]);

            // bonus XP
            $bonus_xp = $conn->prepare("UPDATE users SET xp = xp + 20 WHERE id = ? ");

            $bonus_xp->execute([$user_id]);

            // BADGE PLAYLIST MASTER

            $badge_name = 'Playlist Master';
            $badge_icon = '🎓';

            $check_badge = $conn->prepare("SELECT * FROM achievements WHERE user_id = ? AND badge_name = ? ");

            $check_badge->execute([$user_id, $badge_name]);

            if($check_badge->rowCount() == 0){

               $insert_badge = $conn->prepare("INSERT INTO achievements (user_id, badge_name, badge_icon) VALUES (?, ?, ?) ");

               $insert_badge->execute([
                  $user_id,
                  $badge_name,
                  $badge_icon
               ]);
            }
         }
      }
      echo 'completed';
   }
}else{
   echo 'user not found';
}
?>