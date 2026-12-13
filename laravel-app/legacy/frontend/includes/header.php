<?php

$role = $userRole ?? 'mahasiswa';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <base href="/">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'SIA ITI') ?>
    </title>

    <link rel="stylesheet" href="/frontend/assets/style.css?v=36">

</head>

<body class="role-<?= htmlspecialchars($role) ?>">
<script>
window.SiaDatabaseBootstrap = {
    values: <?= json_encode($databaseStorageValues ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    csrf: <?= json_encode(csrf_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    role: <?= json_encode($role, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    userId: <?= json_encode(auth()->id(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    userName: <?= json_encode(auth()->user()->name, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    userEmail: <?= json_encode(auth()->user()->email, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>,
    endpoint: "/backend/api/storage.php",
    error: <?= json_encode($databaseStorageError ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?>
};
</script>
<script src="/frontend/assets/database-storage.js?v=2"></script>
<div class="app-shell">