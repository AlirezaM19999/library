<?php
$db = new mysqli('localhost','root','','library');// برایه ساخت دیتابیس باید خالی باشد

$db->query('CREATE DATABASE library'); // برایه ساخت دیتابیس باید این باشد بعد تیبل قرار میدهید
// برایه ساخت تیبل باید لاین 4پاک شود تا تیبل ساخته شود
$db->query("CREATE TABLE books(             
    id INT(6) AUTO_INCREMENT PRIMARY KEY,
    bookname VARCHAR(30) NOT NULL,
    author VARCHAR(30),
    cageid INT(6),
    pages INT(10)
)");


$db->query('CREATE DATABASE library');

$db->query("CREATE TABLE users(
    id INT(6) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    pass VARCHAR(30) NOT NULL

)");
// if($db->connect_error){
//     echo "connencion failed!";
//     die();
// }

?> 