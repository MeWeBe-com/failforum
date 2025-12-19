<?php
$inputImagePath = $_GET['image'];

$image = imagecreatefrompng($inputImagePath);

$left = 0;
$top = 0;
$right = imagesx($image) - 1;
$bottom = imagesy($image) - 1;

for (; $left < $right; ++$left) {
    for ($y = 0; $y < imagesy($image); ++$y) {
        if (imagecolorat($image, $left, $y) !== 0xFFFFFF) {
            break 2; // exit both loops
        }
    }
}

// Find top coordinate
for (; $top < $bottom; ++$top) {
    for ($x = 0; $x < imagesx($image); ++$x) {
        if (imagecolorat($image, $x, $top) !== 0xFFFFFF) {
            break 2; // exit both loops
        }
    }
}

for (; $right > $left; --$right) {
    for ($y = 0; $y < imagesy($image); ++$y) {
        if (imagecolorat($image, $right, $y) !== 0xFFFFFF) {
            break 2; // exit both loops
        }
    }
}

for (; $bottom > $top; --$bottom) {
    for ($x = 0; $x < imagesx($image); ++$x) {
        if (imagecolorat($image, $x, $bottom) !== 0xFFFFFF) {
            break 2; // exit both loops
        }
    }
}



$newWidth = $right - $left + 1;
$newHeight = $bottom - $top + 1;

$croppedImage = imagecreatetruecolor($newWidth, $newHeight);

imagecopy($croppedImage, $image, 0, 0, $left, $top, $newWidth, $newHeight);
/*
$outputImagePath = 'abc_crop.png';
imagepng($croppedImage, $outputImagePath);

imagedestroy($image);
imagedestroy($croppedImage);*/

header('Content-Type: image/png');

imagepng($croppedImage);

imagedestroy($image);
imagedestroy($croppedImage);


?>
