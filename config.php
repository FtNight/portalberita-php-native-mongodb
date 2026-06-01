<?php
// Start session for login state management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'vendor/autoload.php';

use MongoDB\Client as MongoClient;

// MongoDB Connection Configuration (MongoDB Atlas)
$mongoUri = getenv('MONGODB_URI') ?: 'mongodb+srv://if0224024_gandi:123gandi@cluster0.ppjugo7.mongodb.net/?retryWrites=true&w=majority';
$mongoClient = new MongoClient($mongoUri);

// Database and Collections
$database = $mongoClient->portal_berita;
$collection = $database->berita;
$usersCollection = $database->users; // Users collection for Admin & User accounts

// Helper functions
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function redirect($location) {
    header("Location: $location");
    exit();
}

function getDateTime() {
    return date('Y-m-d H:i:s');
}

// User Authentication Helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUsername() {
    return $_SESSION['username'] ?? '';
}

function getUserNameLengkap() {
    return $_SESSION['nama_lengkap'] ?? '';
}

function getUserRole() {
    return $_SESSION['role'] ?? 'guest';
}

function isAdmin() {
    return isLoggedIn() && getUserRole() === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('login.php');
    }
}
?>
