<?php
session_start();

$id = (int)$_GET['id'];

if(!isset($_SESSION['wishlist'])){
    $_SESSION['wishlist'] = [];
}

if(!in_array($id, $_SESSION['wishlist'])){
    $_SESSION['wishlist'][] = $id;
}

header("Location: ".$_SERVER['HTTP_REFERER']);
exit();
