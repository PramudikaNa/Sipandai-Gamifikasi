<?php
session_start();
define('BASE_URL', '/sipandai/');
define('BASE_PATH', __DIR__);

$url = isset($_GET['url']) ? $_GET['url'] : '';

switch($url){
// ===USER===
    case 'login':
       require 'login.php';
       break;
    case 'about':
       require 'about.php';
       break;
    case 'bookmark':
       require 'bookmark.php';
       break;
    case 'comments':
       require 'comments.php';
       break;
    case 'contact':
          require 'contact.php';
          break;
    case 'playlists':
       require 'playlists.php';
       break;
    case 'leaderboard':
       require 'leaderboard.php';
       break;
    case 'likes':
       require 'likes.php';
       break;
    case 'playlist':
       require 'playlist.php';
       break;
    case 'profile':
        require 'profile.php';
         break;
    case 'register':
       require 'register.php';
       break;
    case 'search-playlist':
       require 'search_playlist.php';
       break;
    case 'search-tutor':
       require 'search_tutor.php';
       break;
    case 'teachers':
       require 'teachers.php';
       break;
    case 'tutor-profile':
       require 'tutor_profile.php';
       break;
    case 'update':
       require 'update.php';
       break;
    case 'watch-content':
       require 'watch_content.php';
       break;

// ===TUTOR===
   case 'tutor/about':
       require 'tutor/about.php';
       break;
   case 'tutor/add-content':
       require 'tutor/add_content.php';
       break;
   case 'tutor/add-playlist':
       require 'tutor/add_playlist.php';
       break;
   case 'tutor/comments':
       require 'tutor/comments.php';
       break;
   case 'tutor/likes':
       require 'tutor/likes.php';
       break;
   case 'tutor/contact':
       require 'tutor/contact.php';
       break;
   case 'tutor/contents':
       require 'tutor/contents.php';
       break;
   case 'tutor/dashboard':
       require 'tutor/dashboard.php';
       break;
   case 'tutor/login':
       require 'tutor/login.php';
       break;
   case 'tutor/playlists':
       require 'tutor/playlists.php';
       break;
   case 'tutor/profile':
       require 'tutor/profile.php';
       break;
   case 'tutor/register':
       require 'tutor/register.php';
       break;
   case 'tutor/search-page':
       require 'tutor/search_page.php';
       break;
   case 'tutor/update-content':
       require 'tutor/update_content.php';
       break;
   case 'tutor/update-playlist':
       require 'tutor/update_playlist.php';
       break;
   case 'tutor/update':
       require 'tutor/update.php';
       break;
   case 'tutor/view-content':
       require 'tutor/view_content.php';
       break;
   case 'tutor/view-playlist':
       require 'tutor/view_playlist.php';
       break;
    
   case 'home':
      require 'home.php';
      break;
}
