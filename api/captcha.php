<?php
session_start();
header("Content-Type: image/png");

$font = './arial.ttf';
$img = imagecreatetruecolor(100, 40);
$white = imagecolorallocate($img, 255, 255, 255);
$black = imagecolorallocate($img, 0, 0, 0);
$gray  = imagecolorallocate($img, 200, 200, 200);

imagefill($img, 0, 0, $white);

$code = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 4);
$_SESSION['ans'] = $code;

for($i=0; $i<5; $i++) {
    imageline($img, rand(0,100), rand(0,40), rand(0,100), rand(0,40), $gray);
}

for ($i = 0; $i < strlen($code); $i++) {
    $angle = rand(-15, 15);
    $size  = 18;
    $x     = 10 + ($i * 20);
    $y     = 30;

    imagettftext($img, $size, $angle, $x, $y, $black, $font, $code[$i]);
}

imagepng($img);