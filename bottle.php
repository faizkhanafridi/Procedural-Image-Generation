<?php
// Create blank image
$width = 200;
$height = 400;
$image = imagecreatetruecolor($width, $height);

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$green = imagecolorallocate($image, 34, 139, 34);
$black = imagecolorallocate($image, 0, 0, 0);

// Fill background
imagefill($image, 0, 0, $white);

// Draw bottle body (rectangle)
imagefilledrectangle($image, 60, 100, 140, 350, $green);

// Draw bottle neck
imagefilledrectangle($image, 80, 40, 120, 100, $green);

// Draw bottle cap
imagefilledrectangle($image, 75, 20, 125, 40, $black);

// Optional outline
imagerectangle($image, 60, 100, 140, 350, $black);
imagerectangle($image, 80, 40, 120, 100, $black);
imagerectangle($image, 75, 20, 125, 40, $black);

// Output image
header("Content-Type: image/png");
imagepng($image);

// Free memory
imagedestroy($image);
?>
