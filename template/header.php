<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; }
    header { background: #1f3a5f; color: #fff; padding: 10px 20px; }
    header h1 { margin: 0; font-size: 22px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #eef2f7; padding: 15px; }
    nav a { display: block; margin-bottom: 8px; color: #1f3a5f; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
    nav h4 { margin: 14px 0 6px; }
    main { flex: 1; padding: 20px; }
    table.data { border-collapse: collapse; }
    table.data th, table.data td { border: 1px solid #999; padding: 6px 10px; }
    .flash { padding: 8px 12px; border-radius: 4px; }
    .flash.ok  { background: #dff5df; color: #145214; }
    .flash.err { background: #fbdcdc; color: #7a1010; }
    footer { background: #eef2f7; padding: 10px 20px; text-align: center; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
