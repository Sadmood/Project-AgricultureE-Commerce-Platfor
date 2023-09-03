<?php

session_start();
require_once 'config/db.php';

if (isset($_POST['newpost'])) {
  $name = $_POST['name'];
  $contact = $_POST['contact'];
  $image = $_FILES['image']['name'];
  $image_tmp = $_FILES['image']['tmp_name'];
  $detail = $_POST['detail'];

  if (empty($name && $contact && $detail)) {
    $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    header("location: new_post.php");
  } else {
    try {
      move_uploaded_file($image_tmp, "IMG/$image");
      $stmt = $conn->prepare("INSERT INTO post(name, contact, image, detail) 
      VALUES (:name, :contact, :image, :detail)");
      if ($stmt->execute(array(":name" => $name, ":contact" => $contact, ":image" => $image, ":detail" => $detail))) {
        header("location: product.php");
      }
    } catch (PDOException $e) {
      echo $e->getMessage();
    }
  }
}
