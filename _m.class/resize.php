<?php
// Example usage: resize.php?src=uploads/hilton.jpg&w=100&h=100

// if (!isset($_GET['src']) || !file_exists($_GET['src'])) {
//     http_response_code(404);
//     exit;
// }

$src = '../'.$_GET['src'];
$width = isset($_GET['w']) ? intval($_GET['w']) : 100;
$height = isset($_GET['h']) ? intval($_GET['h']) : 100;

$info = getimagesize($src);
header('Content-Type: ' . $info['mime']);

switch ($info['mime']) {
    case 'image/jpeg':
        $img = imagecreatefromjpeg($src);
        break;
    case 'image/png':
        $img = imagecreatefrompng($src);
        break;
    case 'image/gif':
        $img = imagecreatefromgif($src);
        break;
    default:
        http_response_code(415);
        exit;
}

$tmp = imagecreatetruecolor($width, $height);
imagecopyresampled($tmp, $img, 0, 0, 0, 0, $width, $height, $info[0], $info[1]);

switch ($info['mime']) {
    case 'image/jpeg':
        imagejpeg($tmp);
        break;
    case 'image/png':
        imagepng($tmp);
        break;
    case 'image/gif':
        imagegif($tmp);
        break;
}

imagedestroy($img);
imagedestroy($tmp);
