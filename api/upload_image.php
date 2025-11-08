<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/auth.php';
if (!is_logged_in()) { http_response_code(403); echo json_encode(['error'=>'auth']); exit; }
if (empty($_FILES['image'])) { http_response_code(400); echo json_encode(['error'=>'nofile']); exit; }
$file = $_FILES['image'];
// limit file size to 5MB
if ($file['size'] > 5 * 1024 * 1024) { http_response_code(400); echo json_encode(['error'=>'toosize']); exit; }
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
$allowed = ['image/jpeg','image/png','image/gif','image/webp'];
if (!in_array($mime,$allowed)) { http_response_code(400); echo json_encode(['error'=>'type']); exit; }
$dir = __DIR__ . '/../public/uploads'; if (!is_dir($dir)) mkdir($dir,0755,true);
$ext = '';
switch($mime){case 'image/jpeg': $ext='jpg';break;case 'image/png': $ext='png';break;case 'image/gif': $ext='gif';break;case 'image/webp': $ext='webp';break;}
$name = bin2hex(random_bytes(8)) . '.' . $ext;
$target = $dir . '/' . $name;
if (!move_uploaded_file($file['tmp_name'],$target)) { http_response_code(500); echo json_encode(['error'=>'move']); exit; }
	$url = '/public/uploads/' . $name;
echo json_encode(['success'=>1,'url'=>$url]);
exit;
