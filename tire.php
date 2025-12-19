<?php
// Send CORS headers for both OPTIONS and actual requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// Read the raw JSON input
$jsonData = file_get_contents("php://input");

// Decode to check if it's valid JSON
$data = json_decode($jsonData, true);

// Save to a file
if ($data !== null) { // Ensure it's valid JSON
    file_put_contents("AllWebHooks.json", $jsonData);
} else {
    file_put_contents("AllWebHooks.json", "Invalid JSON received: " . $jsonData);
}


header('Content-Type: application/json');

// Dummy product array
$products = [
    ['brand' => 'Nike', 'size' => 'M', 'price' => 100, 'discount_price' => 80],
    ['brand' => 'Adidas', 'size' => 'L', 'price' => 120, 'discount_price' => 90],
    ['brand' => 'Puma', 'size' => 'S', 'price' => 90, 'discount_price' => 70],
    ['brand' => 'Reebok', 'size' => 'M', 'price' => 110, 'discount_price' => 85],
    ['brand' => 'Under Armour', 'size' => 'L', 'price' => 130, 'discount_price' => 100],
    ['brand' => 'Nike', 'size' => 'S', 'price' => 95, 'discount_price' => 75],
    ['brand' => 'Adidas', 'size' => 'M', 'price' => 115, 'discount_price' => 95],
    ['brand' => 'Puma', 'size' => 'L', 'price' => 105, 'discount_price' => 82],
    ['brand' => 'Reebok', 'size' => 'S', 'price' => 98, 'discount_price' => 77],
    ['brand' => 'Under Armour', 'size' => 'M', 'price' => 125, 'discount_price' => 99],
];

$size = $_REQUEST['Size'] ?? null;
$brand = $_REQUEST['Brand'] ?? null;

// Validate inputs
if (!$size || !$brand) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing size or brand parameter.'
    ]);
    exit;
}

// Search for matching product
foreach ($products as $product) {
    if (strtolower($product['brand']) === strtolower($brand) && strtolower($product['size']) === strtolower($size)) {
        echo json_encode([
            'status' => 'success',
            'brand' => $product['brand'],
            'size' => $product['size'],
            'price' => $product['price'],
            'discount_price' => $product['discount_price']
        ]);
        exit;
    }
}

// If no match found
echo json_encode([
    'status' => 'not_found',
    'message' => 'No matching product found for given size and brand.'
]);

?>
