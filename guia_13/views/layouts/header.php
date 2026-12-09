<?php require_once __DIR__ . '/../helpers.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto MVC - Guías 13 a 15</title>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f4f6f8;color:#20252b}
        header{background:#183153;color:white;padding:18px 5%}
        nav a{color:white;margin-right:18px;text-decoration:none}
        main{max-width:1000px;margin:28px auto;padding:0 18px}
        .panel{background:white;padding:22px;border-radius:10px;box-shadow:0 2px 8px #0001}
        table{width:100%;border-collapse:collapse;margin-top:16px}
        th,td{padding:11px;border-bottom:1px solid #ddd;text-align:left}
        th{background:#edf1f5}
        input,select{display:block;width:100%;max-width:480px;padding:10px;margin:7px 0 16px;box-sizing:border-box}
        button,.btn{display:inline-block;padding:9px 13px;border:0;border-radius:5px;background:#245b91;color:white;text-decoration:none;cursor:pointer}
        .danger{background:#a93232}.notice{padding:10px;background:#e5f5e9;border-radius:6px}
        form.inline{display:inline}
    </style>
</head>
<body>
<header>
    <h1>Proyecto MVC - Guías 13, 14 y 15</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="index.php?action=listar">Listado de usuarios</a>
    </nav>
</header>
<main>
