<?php
   include '../connect.php';

   if

   $Ten = $_POST['Ten'];
   $Email = $_POST['Email'];
   $MatKhau = ;
   $Level = $_POST['Level'];

   $result = "INSERT INTO nguoidung(ID,Ten,Email,MatKhau,Level)
VALUES ('$ID','$Ten','$Email','$MatKhau','Level')";
   mysqLi_query($conn , $result);



?>