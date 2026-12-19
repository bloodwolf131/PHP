<?php
declare(strict_types=1);
session_start();

if (!extension_loaded('gd')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Для работы CAPTCHA необходимо включить расширение PHP GD.');
}

$width = 280;
$height = 76;
$noisePath = __DIR__ . '/noise.jpg';
if (is_file($noisePath)) {
    $source = imagecreatefromjpeg($noisePath);
    $image = imagecreatetruecolor($width, $height);
    imagecopyresampled($image, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));
    imagedestroy($source);
} else {
    $image = imagecreatetruecolor($width, $height);
    $background = imagecolorallocate($image, 242, 245, 218);
    imagefill($image, 0, 0, $background);
}

// Дополнительный цветной шум поверх фонового noise.jpg.
for ($i = 0; $i < 850; $i++) {
    $color = imagecolorallocatealpha($image, random_int(40, 220), random_int(50, 225), random_int(40, 190), 45);
    imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $color);
}
for ($i = 0; $i < 7; $i++) {
    $color = imagecolorallocatealpha($image, random_int(70, 180), random_int(80, 200), random_int(60, 170), 35);
    imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $color);
}

$alphabet = '23456789abcdefghjkmnpqrstuvwxyz';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$_SESSION['captcha_code'] = $code;

// Используем системный TTF-шрифт, если он доступен.
$fontCandidates = [
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/truetype/liberation2/LiberationSans-Bold.ttf',
    'C:/Windows/Fonts/arialbd.ttf',
];
$fontPath = null;
foreach ($fontCandidates as $candidate) {
    if (is_file($candidate)) { $fontPath = $candidate; break; }
}

for ($i = 0; $i < strlen($code); $i++) {
    $color = imagecolorallocate($image, random_int(10, 80), random_int(10, 80), random_int(10, 80));
    $x = 14 + $i * 52;
    if ($fontPath !== null) {
        imagettftext($image, random_int(20, 27), random_int(-12, 12), $x, random_int(49, 60), $color, $fontPath, $code[$i]);
    } else {
        imagestring($image, 5, $x, random_int(28, 42), $code[$i], $color);
    }
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($image);
imagedestroy($image);
