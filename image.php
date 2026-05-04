<?php
$type = isset($_GET['type']) ? strtolower($_GET['type']) : 'face';

$width = 400;
$height = 300;
$image = imagecreatetruecolor($width, $height);

$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);

imagefill($image, 0, 0, $white);

if ($type === 'bottle') {
    $green = imagecolorallocate($image, 34, 139, 34);
    imagefilledrectangle($image, 150, 100, 250, 260, $green);
    imagefilledrectangle($image, 170, 50, 230, 100, $green);
    imagefilledrectangle($image, 165, 30, 235, 50, $black);

} elseif ($type === 'house') {
    $sky = imagecolorallocate($image, 135, 206, 235);
    $ground = imagecolorallocate($image, 34, 139, 34);
    $house = imagecolorallocate($image, 210, 180, 140);
    $roof = imagecolorallocate($image, 139, 69, 19);

    imagefill($image, 0, 0, $sky);
    imagefilledrectangle($image, 0, 200, 400, 300, $ground);
    imagefilledrectangle($image, 120, 120, 280, 220, $house);

    $points = [100,120, 200,50, 300,120];
    imagefilledpolygon($image, $points, 3, $roof);

} else {
    $skin = imagecolorallocate($image, 255, 224, 189);
    imagefilledellipse($image, 200, 150, 150, 150, $skin);
}

header("Content-Type: image/png");
imagepng($image);
imagedestroy($image);
?>
