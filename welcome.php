<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php', true, 303);
    exit;
}

$pageTitle = 'Welcome';
$username = htmlspecialchars((string) $_SESSION['user'], ENT_QUOTES, 'UTF-8');
$token = htmlspecialchars((string) ($_SESSION['token'] ?? ''), ENT_QUOTES, 'UTF-8');

include __DIR__ . '/includes/header.inc';
?>

<section class="card" aria-labelledby="welcome-heading">
  <p class="eyebrow">Session active</p>
  <h2 id="welcome-heading">Welcome, <?= $username ?></h2>
  <p>You successfully logged in and PHP stored your username in <code>$_SESSION['user']</code>.</p>

  <dl class="session-details">
    <dt>Session user</dt>
    <dd><?= $username ?></dd>
    <dt>Submitted token</dt>
    <dd><?= $token ?></dd>
  </dl>

  <form method="post" action="logout.php">
    <button type="submit" class="secondary">Log out</button>
  </form>
</section>

<?php include __DIR__ . '/includes/footer.inc'; ?>
