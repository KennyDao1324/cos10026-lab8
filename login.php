<?php
declare(strict_types=1);

session_start();

$pageTitle = 'Login';
$hasLoginError = isset($_GET['error']);

include __DIR__ . '/includes/header.inc';
?>

<section class="card" aria-labelledby="login-heading">
  <p class="eyebrow">Lab 08 activity</p>
  <h2 id="login-heading">Student login</h2>
  <p>Enter the lab credentials to start a PHP session.</p>

  <?php if ($hasLoginError): ?>
    <p class="alert" role="alert">The username, password, or token was incorrect. Please try again.</p>
  <?php endif; ?>

  <form method="post" action="process.php">
    <div class="form-field">
      <label for="username">Username</label>
      <input
        type="text"
        id="username"
        name="username"
        autocomplete="username"
        required
      >
    </div>

    <div class="form-field">
      <label for="password">Password</label>
      <input
        type="password"
        id="password"
        name="password"
        autocomplete="current-password"
        required
      >
    </div>

    <input type="hidden" name="token" value="d106390888">
    <button type="submit">Log in</button>
  </form>

  <aside class="note" aria-labelledby="hidden-field-note">
    <h3 id="hidden-field-note">About the hidden field</h3>
    <p>The token demonstrates hidden-field submission. Hidden values are visible in page source, so they must not be treated as passwords or trusted without server-side validation.</p>
  </aside>
</section>

<?php include __DIR__ . '/includes/footer.inc'; ?>
