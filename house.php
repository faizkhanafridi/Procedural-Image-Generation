<?php
// Create canvas
$width = 400;
$height = 300;
$image = imagecreatetruecolor($width, $height);

// Colors
$sky    = imagecolorallocate($image, 135, 206, 235);
$ground = imagecolorallocate($image, 34, 139, 34);
$house  = imagecolorallocate($image, 210, 180, 140);
$roof   = imagecolorallocate($image, 139, 69, 19);
$door   = imagecolorallocate($image, 101, 67, 33);
$window = imagecolorallocate($image, 173, 216, 230);
$black  = imagecolorallocate($image, 0, 0, 0);

// Background (sky)
imagefill($image, 0, 0, $sky);

// Ground
imagefilledrectangle($image, 0, 200, 400, 300, $ground);

// House base
imagefilledrectangle($image, 120, 120, 280, 220, $house);

// Roof (triangle)
$points = [
    100, 120,  // left
    200, 50,   // top
    300, 120   // right
];
imagefilledpolygon($image, $points, 3, $roof);

// Door
imagefilledrectangle($image, 180, 160, 220, 220, $door);

// Windows
imagefilledrectangle($image, 140, 140, 170, 170, $window);
imagefilledrectangle($image, 230, 140, 260, 170, $window);

// Window borders
imagerectangle($image, 140, 140, 170, 170, $black);
imagerectangle($image, 230, 140, 260, 170, $black);

// Output image
header("Content-Type: image/png");
imagepng($image);

// Free memory
imagedestroy($image);
?>
