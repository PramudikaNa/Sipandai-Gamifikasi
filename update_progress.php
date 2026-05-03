<?php
include 'components/connect.php';
session_start();

$user_id = $_SESSION['user_id'];
$content_id = $_GET['content_id'];
$playlist_id = $_GET['playlist_id'];

// update status jadi completed
$update = $conn->prepare("UPDATE progress SET status = 'completed' WHERE user_id = ? AND content_id = ?");
$update->execute([$user_id, $content_id]);

// cek apakah semua video selesai
$check = $conn->prepare("SELECT COUNT(*) as total, SUM(status = 'completed') as done FROM progress WHERE user_id = ? AND playlist_id = ?");
$check->execute([$user_id, $playlist_id]);
$data = $check->fetch(PDO::FETCH_ASSOC);

// jika semua selesai → simpan ke history
if($data['total'] == $data['done']){
   $insert = $conn->prepare("INSERT INTO playlist_completion (user_id, playlist_id) VALUES (?, ?) ");
   $insert->execute([$user_id, $playlist_id]);
}
?>