<?php

error_reporting(0);
ini_set('display_errors', 0);

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    http_response_code(500);
    die("Composer not installed");
}

require_once __DIR__ . '/vendor/autoload.php';

use chillerlan\QRCode\{QRCode, QROptions};

// get input
$text = $_GET['text'] ?? '';
if (empty($text) || $text === 'StartTyping...') {
    $text = 'https://placeholder.qr';
}

// get colors
$dotsHex = preg_replace('/[^0-9a-f]/i', '', $_GET['dots'] ?? '000000');
$bgHex = preg_replace('/[^0-9a-f]/i', '', $_GET['bg'] ?? 'ffffff');

try {
    // simple png generation
    $options = new QROptions([
        'version' => 5,
        'outputType' => QRCode::OUTPUT_IMAGE_PNG,
        'eccLevel' => QRCode::ECC_L,
        'scale' => 20,
        'imageBase64' => false,
    ]);
    
    $qrcode = new QRCode($options);
    
    // generate base qr
    $qrImage = $qrcode->render($text);
    
    // decode base64 if needed
    if (strpos($qrImage, 'data:image') === 0) {
        $qrImage = base64_decode(explode(',', $qrImage)[1]);
    }
    
    // load as image resource
    $im = imagecreatefromstring($qrImage);
    
    if ($im === false) {
        throw new Exception("Failed to create image");
    }
    
    // apply custom colors
    $width = imagesx($im);
    $height = imagesy($im);
    
    // parse colors
    $dotsR = hexdec(substr($dotsHex, 0, 2));
    $dotsG = hexdec(substr($dotsHex, 2, 2));
    $dotsB = hexdec(substr($dotsHex, 4, 2));
    
    $bgR = hexdec(substr($bgHex, 0, 2));
    $bgG = hexdec(substr($bgHex, 2, 2));
    $bgB = hexdec(substr($bgHex, 4, 2));
    
    // replace colors pixel by pixel
    for ($x = 0; $x < $width; $x++) {
        for ($y = 0; $y < $height; $y++) {
            $rgb = imagecolorat($im, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            // check if pixel is dark or light
            $brightness = ($r + $g + $b) / 3;
            
            if ($brightness < 128) {
                // dark pixel - use dots color
                $newColor = imagecolorallocate($im, $dotsR, $dotsG, $dotsB);
            } else {
                // light pixel - use background color
                $newColor = imagecolorallocate($im, $bgR, $bgG, $bgB);
            }
            
            imagesetpixel($im, $x, $y, $newColor);
        }
    }
    
    // output
    header('Content-Type: image/png');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    imagepng($im);
    imagedestroy($im);
    
} catch (Throwable $e) {
    // error image
    $img = imagecreatetruecolor(400, 400);
    $white = imagecolorallocate($img, 255, 255, 255);
    $red = imagecolorallocate($img, 255, 0, 0);
    imagefilledrectangle($img, 0, 0, 400, 400, $white);
    imagestring($img, 5, 150, 190, 'QR Error', $red);
    
    header('Content-Type: image/png');
    imagepng($img);
    imagedestroy($img);
}
exit;