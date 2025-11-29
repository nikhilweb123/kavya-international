<?php
// save this code in your random script
session_start();

//if (empty($_SESSION['rand_code'])) {
    $str = "";
    $length = 0;
    for ($i = 0; $i < 6; $i++) {
        // this numbers refer to numbers of the ascii table (small-caps)
        $str .= chr(rand(97, 122)); 
    }   
	$_SESSION['pbwrand_reg_code'] = $str; 
//}

$imgX = 120;
$imgY = 35;
$image = imagecreatetruecolor(120, 38);

$backgr_col = imagecolorallocate($image,163, 163, 163);
$border_col = imagecolorallocate($image,163, 163, 163);
$text_col = imagecolorallocate($image, 255,255,255);

imagefilledrectangle($image, 0, 0, 120, 38, $backgr_col);
imagerectangle($image, 0, 0, 119, 34, $border_col);

$font = "arial.ttf"; // it's a Bitstream font check www.gnome.org for more
$font_size = 20;
$angle = 0;
$box = imagettfbbox($font_size, $angle, $font, $_SESSION['pbwrand_reg_code']);
$x = (int)($imgX - $box[4]) / 2;
$y = (int)($imgY - $box[5]) / 2;
imagettftext($image, $font_size, $angle, $x, $y, $text_col, $font, $_SESSION['pbwrand_reg_code']);

header("Content-type: image/png");
imagepng($image);
imagedestroy ($image);
//$_SESSION['rand_code'] = $str;
?>
