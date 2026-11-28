<?php
declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php', true, 303);
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$token = (string) ($_POST['token'] ?? '');

$validUsername = 'DaoDuyKha';
$validPassword = '106390888';
$validToken = 'd106390888';

if (
    hash_equals($validUsername, $username)
    && hash_equals($validPassword, $password)
    && hash_equals($validToken, $token)
) {
    session_regenerate_id(true);
    $_SESSION['user'] = $username;
    $_SESSION['token'] = $token;

    header('Location: welcome.php', true, 303);
    exit;
}

unset($_SESSION['user'], $_SESSION['token']);
header('Location: login.php?error=1', true, 303);
exit;
