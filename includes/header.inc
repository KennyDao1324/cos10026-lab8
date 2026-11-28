<?php
declare(strict_types=1);

$documentTitle = isset($pageTitle)
    ? $pageTitle . ' | Lab 08 PHP Sessions'
    : 'Lab 08 PHP Sessions';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Lab 08 demonstration of PHP sessions, include files, and hidden form fields.">
  <meta name="author" content="Dao Duy Kha">
  <title><?= htmlspecialchars($documentTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>
  <header class="site-header">
    <div class="shell">
      <p class="site-label">COS10026 Web Technology Project</p>
      <h1>PHP Sessions and Hidden Fields</h1>
    </div>
  </header>
  <main id="main-content" class="shell">
