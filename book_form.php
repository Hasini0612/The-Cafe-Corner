<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: book.php', true, 303);
    exit;
}

$submittedToken = $_POST['csrf_token'] ?? '';
if (!is_string($submittedToken) || empty($_SESSION['order_token']) ||
    !hash_equals($_SESSION['order_token'], $submittedToken)) {
    $_SESSION['order_errors'] = ['This order form has expired. Please try again.'];
    unset($_SESSION['order_success']);
    header('Location: book.php', true, 303);
    exit;
}

$_SESSION['order_token'] = bin2hex(random_bytes(32));

$fields = [
    'name' => 'name',
    'email' => 'email',
    'phone' => 'phone',
    'address' => 'address',
    'coffee_name' => 'coffee_name',
    'special_instructions' => 'special_instructions',
    'method_name' => 'method_name',
    'deliver_address' => 'deliver_address',
];
$order = [];
$errors = [];

foreach ($fields as $key => $postKey) {
    $value = $_POST[$postKey] ?? '';
    if (!is_string($value)) {
        $errors[] = 'Invalid order details were submitted.';
        $order[$key] = '';
        continue;
    }
    $order[$key] = trim($value);
}

if ($order['name'] === '' || strlen($order['name']) > 100) {
    $errors[] = 'Enter your name (up to 100 characters).';
}
if (!filter_var($order['email'], FILTER_VALIDATE_EMAIL) || strlen($order['email']) > 254) {
    $errors[] = 'Enter a valid email address.';
}
$phoneDigits = preg_replace('/\D/', '', $order['phone']);
if (!preg_match('/^[0-9]{7,10}$/', $order['phone']) ||
    strlen($phoneDigits) < 7 || strlen($phoneDigits) > 10) {
    $errors[] = 'Enter a phone number containing 7 to 10 digits.';
}
if ($order['address'] === '' || strlen($order['address']) > 255) {
    $errors[] = 'Enter your address (up to 255 characters).';
}
if ($order['coffee_name'] === '' || strlen($order['coffee_name']) > 100) {
    $errors[] = 'Enter your coffee choice (up to 100 characters).';
}
if (strlen($order['special_instructions']) > 255) {
    $errors[] = 'Special instructions must be 255 characters or fewer.';
}
if (!in_array($order['method_name'], ['Take Away', 'Dine-in'], true)) {
    $errors[] = 'Choose Take Away or Dine-in.';
}
if (strlen($order['deliver_address']) > 255 ||
    ($order['method_name'] === 'Take Away' && $order['deliver_address'] === '')) {
    $errors[] = 'Enter a delivery address for Take Away orders (up to 255 characters).';
}

if ($errors) {
    $_SESSION['order_errors'] = $errors;
    $_SESSION['order_values'] = $order;
    header('Location: book.php', true, 303);
    exit;
}

require_once __DIR__ . '/config.php';
$connection = connectToDatabase();
if (!$connection) {
    $_SESSION['order_errors'] = ['We could not submit your order right now. Please try again later.'];
    $_SESSION['order_values'] = $order;
    header('Location: book.php', true, 303);
    exit;
}

$stmt = mysqli_prepare(
    $connection,
    'INSERT INTO order_form (name, email, phone, address, coff_name, special, method, deliver_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);

if (!$stmt) {
    error_log('Order statement preparation failed: ' . mysqli_error($connection));
    $_SESSION['order_errors'] = ['We could not submit your order right now. Please try again later.'];
    $_SESSION['order_values'] = $order;
    mysqli_close($connection);
    header('Location: book.php', true, 303);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'ssssssss',
    $order['name'],
    $order['email'],
    $order['phone'],
    $order['address'],
    $order['coffee_name'],
    $order['special_instructions'],
    $order['method_name'],
    $order['deliver_address']
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['order_success'] = 'Thank you! Your order was submitted successfully.';
    unset($_SESSION['order_errors'], $_SESSION['order_values']);
} else {
    error_log('Order submission failed: ' . mysqli_stmt_error($stmt));
    $_SESSION['order_errors'] = ['We could not submit your order right now. Please try again later.'];
    $_SESSION['order_values'] = $order;
}

mysqli_stmt_close($stmt);
mysqli_close($connection);
header('Location: book.php', true, 303);
exit;
