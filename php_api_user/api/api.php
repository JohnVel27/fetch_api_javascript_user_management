<?php
session_start();

header('Content-Type: application/json');

// PDO connection
$dsn = 'mysql:host=localhost;dbname=usermanagement;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Action
$action = $_POST['action'] ?? '';

// Register User
if ($action === 'register') {
    $username = trim($_POST['username']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    // Empty Validation
    if (empty($username) || empty($firstname) || empty($lastname) || empty($password) || empty($confirm)) {
        echo json_encode([
            "status" => "error", 
            "message" => "All fields are required."
        ]);
        exit;
    }

    // If password is less than 8 characters
    if (strlen($password) < 8) {
        echo json_encode([
            "status" => "error",
            "message" => "Password must be at least 8 characters."
        ]);
        exit;
    }

    // Password match validation
    if ($password !== $confirm) {
        echo json_encode([
            "status" => "error",
            "message" => "Passwords do not match."
        ]);
        exit;
    }

    // Username checker
    $check = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->rowCount() > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Username already exists."
        ]);
        exit; 
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password)
                             VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $is_admin, $hashed]);

    echo json_encode([
        "status" => "success",
        "message" => "Registration successful."
    ]);
}

// Login User
if ($action === 'login') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        echo json_encode([
            "status" => "success",
            "message" => "Login successful."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid username or password."
        ]);
    }

    exit;
}

// Get All Users
if ($action === 'get_users') {
    if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
        echo json_encode([
            "status" => "error",
            "message" => "Unauthorized access."
        ]);
        exit;
    }

    $stmt = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added
                         FROM users
                         ORDER BY date_added DESC");
    echo json_encode([
        "status" => "success",
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);
    exit;
}


?>