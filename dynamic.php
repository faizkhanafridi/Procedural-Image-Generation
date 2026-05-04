<?php
// Get input (example: ?type=house OR ?type=bottle)
$type = isset($_GET['type']) ? strtolower($_GET['type']) : 'face';

// Create canvas
$width = 400;
$height = 300;
$image = imagecreatetruecolor($width, $height);

// Colors
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);

// Fill background
imagefill($image, 0, 0, $white);

// -------- DRAW BASED ON INPUT --------
if ($type === 'bottle') {

    $green = imagecolorallocate($image, 34, 139, 34);

    // Bottle body
    imagefilledrectangle($image, 150, 100, 250, 260, $green);

    // Neck
    imagefilledrectangle($image, 170, 50, 230, 100, $green);

    // Cap
    imagefilledrectangle($image, 165, 30, 235, 50, $black);

} elseif ($type === 'house') {

    $sky    = imagecolorallocate($image, 135, 206, 235);
    $ground = imagecolorallocate($image, 34, 139, 34);
    $house  = imagecolorallocate($image, 210, 180, 140);
    $roof   = imagecolorallocate($image, 139, 69, 19);

    // Sky
    imagefill($image, 0, 0, $sky);

    // Ground
    imagefilledrectangle($image, 0, 200, 400, 300, $ground);

    // House base
    imagefilledrectangle($image, 120, 120, 280, 220, $house);

    // Roof
    $points = [100,120, 200,50, 300,120];
    imagefilledpolygon($image, $points, 3, $roof);

} else {

    // Default = Face
    $skin = imagecolorallocate($image, 255, 224, 189);
    $red  = imagecolorallocate($image, 255, 0, 0);

    // Face
    imagefilledellipse($image, 200, 150, 150, 150, $skin);

    // Eyes
    imagefilledellipse($image, 170, 130, 15, 15, $black);
    imagefilledellipse($image, 230, 130, 15, 15, $black);

    // Smile
    imagearc($image, 200, 170, 80, 50, 20, 160, $red);
}

// Output image
header("Content-Type: image/png");
imagepng($image);
imagedestroy($image);
?>
