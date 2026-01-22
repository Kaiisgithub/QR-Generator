<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Test</h1>";

// Test 1: PHP Version
echo "<h2>PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";
if (version_compare(phpversion(), '7.4.0', '<')) {
    echo "❌ PHP version too old! Need 7.4 or higher<br>";
} else {
    echo "✅ PHP version OK<br>";
}

// Test 2: Vendor
echo "<h2>Vendor Check</h2>";
$vendorPath = __DIR__ . '/vendor/autoload.php';
echo "Looking for: " . $vendorPath . "<br>";
if (file_exists($vendorPath)) {
    echo "✅ Vendor autoload exists<br>";
    require_once $vendorPath;
} else {
    echo "❌ Vendor autoload NOT found<br>";
    die("STOP: Run 'composer install'");
}

// Test 3: Class exists
echo "<h2>Class Check</h2>";
if (class_exists('chillerlan\QRCode\QRCode')) {
    echo "✅ QRCode class loaded<br>";
} else {
    echo "❌ QRCode class NOT loaded<br>";
    die("STOP: Run 'composer require chillerlan/php-qrcode'");
}

// Test 4: Try to create QR
echo "<h2>QR Generation Test</h2>";
try {
    $qr = new chillerlan\QRCode\QRCode();
    echo "✅ QRCode object created<br>";
    
    // Try generating
    $options = new chillerlan\QRCode\QROptions([
        'version' => 5,
        'eccLevel' => chillerlan\QRCode\QRCode::ECC_L,
    ]);
    
    $qrcode = new chillerlan\QRCode\QRCode($options);
    $matrix1 = $qrcode->getMatrix('https://google.com');
    $matrix2 = $qrcode->getMatrix('https://facebook.com');
    
    echo "Matrix 1 size: " . $matrix1->size() . "x" . $matrix1->size() . "<br>";
    echo "Matrix 2 size: " . $matrix2->size() . "x" . $matrix2->size() . "<br>";
    
    // Check if they're actually different
    $same = true;
    $size = $matrix1->size();
    for ($y = 0; $y < $size; $y++) {
        for ($x = 0; $x < $size; $x++) {
            if ($matrix1->check($x, $y) !== $matrix2->check($x, $y)) {
                $same = false;
                break 2;
            }
        }
    }
    
    if ($same) {
        echo "❌ PROBLEM: Both QR codes are IDENTICAL!<br>";
        echo "This should never happen!<br>";
    } else {
        echo "✅ QR codes are DIFFERENT (this is good!)<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<h2>Conclusion</h2>";
echo "If all tests pass, the library is working correctly.<br>";
echo "The problem might be in generate.php or browser caching.";
?>