<?php
include __DIR__ . '/../classes/Auth.php';


$authUrls = [
    'login' => BASE_URL . '/login.php',  
    'register' => BASE_URL . '/register.php',  
    'dashboard' => BASE_URL . '/admin/dashboard.php'  
];

$connData = [
    'dbName' => 'ecommerce',
    'dbUser' => 'user',
    'dbPassword' => 'password',
];

$auth = new Auth($connData, $authUrls);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$titoloPagina?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    

