<?php

$role = $userRole ?? 'mahasiswa';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'SIA ITI') ?>
    </title>

    <link rel="stylesheet" href="assets/style.css?v=29">

</head>

<body class="role-<?= htmlspecialchars($role) ?>">
<div class="app-shell">