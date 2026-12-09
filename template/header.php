<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>lab10_php_oop - Praktikum 11</title>
<style>
 body{font-family:Arial,sans-serif;margin:0;background:#f4f6f8;color:#222}
 header{background:#1f3a5f;color:#fff;padding:14px 24px}
 .wrap{display:flex;min-height:70vh}
 aside{width:210px;background:#fff;padding:16px;border-right:1px solid #ddd}
 aside nav a{display:block;padding:8px 0;color:#1f3a5f;text-decoration:none}
 main{flex:1;padding:24px}
 form label{display:block;margin-top:12px;font-weight:bold}
 form input,form textarea{width:100%;max-width:420px;padding:8px;box-sizing:border-box}
 button{margin-top:14px;padding:8px 16px;background:#1f3a5f;color:#fff;border:0;cursor:pointer}
 table{border-collapse:collapse;background:#fff}
 th,td{border:1px solid #ccc;padding:8px 12px;text-align:left}
 .pesan{color:#b00020}
 footer{text-align:center;padding:14px;color:#666;font-size:13px}
</style>
</head>
<body>
<header><strong>Praktikum 11 - Autentikasi dan Manajemen Sesi PHP</strong></header>
<div class="wrap">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
