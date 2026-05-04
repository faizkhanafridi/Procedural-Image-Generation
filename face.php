<?php
// Create canvas
$width = 300;
$height = 300;
$image = imagecreatetruecolor($width, $height);

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$skin  = imagecolorallocate($image, 255, 224, 189);
$black = imagecolorallocate($image, 0, 0, 0);
$red   = imagecolorallocate($image, 255, 0, 0);

// Background
imagefill($image, 0, 0, $white);

// Face (circle)
imagefilledellipse($image, 150, 150, 200, 200, $skin);

// Eyes
imagefilledellipse($image, 110, 130, 20, 20, $black);
imagefilledellipse($image, 190, 130, 20, 20, $black);

// Smile (arc)
imagearc($image, 150, 170, 100, 60, 20, 160, $red);

// Nose (small line)
imageline($image, 150, 140, 150, 160, $black);

// Output image
header("Content-Type: image/png");
imagepng($image);

// Free memory
imagedestroy($image);
?>
