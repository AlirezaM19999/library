<?php
if($_POST['logout'] == 0){
    setcookie('user_logged_in','no',time() + 3600,'/library');
    header("Location: ../login.php"); 
}
if(!$_COOKIE['user_logged_in'] == 'yes'){
    header("Location: ../login.php"); 
    exit();
}
if(!$_COOKIE['user_logged_in'] == 'no'){
    header("Location: ../login.php"); 
    exit();
}
$db = new mysqli('localhost','root','','library');

if($_COOKIE['rand']){
    $rand = $_COOKIE["rand"];
   $res = $db->query('SELECT rand FROM users WHERE rand = $rand');

if($res->num_rows ==0){
    echo '<div calss="error">کلک میزنی ها؟</div>';
    exit();
    }
}
?>
<html>
<head>
    <title>سیستم مدیریت کتابخانه</title>
    <style>
    body{
        direction:rtl;
        font-family:IRAN Sans; 
    }
    input{
        font-family:IRAN Sans;
    }
    table{
        width:100%;
        display:block;
        margin:30px auto;
        font-family:IRAN Sans; 
    }
    td{
        padding:20px;
        text-align:center;
        font-family:IRAN Sans;
        border:1px solid #efefef;
    }
    th{
        padding:20px;
        background:#efefef;
    }
    .success{
        background:green;
        color:#fff;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    }
    .error{
        background:red;
        color:#fff;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    }
    a{
        background:yellow;
        color:black;
        display:inline-block;
        margin-top:20px;
        padding:20px;
        border-radius:10px;
        text-decoration:none;
    }
</style>
</head>
<body>
<?php

if($db->connect_error){
    echo "connencion failed!";
    die();
}


?> 

<a href="new.php">افزودن کتاب</a><br><br>
<?php
if(!empty($_GET['bookid'])){
$id = $_GET['bookid'];

$db = new mysqli('localhost','root','','library');

if($delete = $db->query("DELETE FROM books WHERE id='$id'")){
    echo 'div class="success">کتاب با موفقیت حذف شد.</div>';
}else{
    echo '<div calss="error">خطا در حذف کردن کتاب</div>';
}
}

$booksquery = "SELECT id,bookname,author,cageid,pages FROM books";
if($books = $db->query($booksquery)){
    echo 'conected';
}else{
    echo 'not';
}

if($books->num_rows > 0){
    echo   'تعداد کل کتاب ها<br>:' . $books->num_rows;
?>
    <table>
<tr>
        <th>شماره کتاب</th>
        <th>نام کتاب</th>
        <th>نویسنده</th>
        <th>شماره قفسه</th>
        <th>تعداد صفحات</th>
        <th>حذف کردن</th>
</tr>
<?php
while($book = $books->fetch_assoc()){
?>
<tr>
        <td><?php echo $book['id'];?></td>
        <td><?php echo $book['bookname'];?></td>
        <td><?php echo $book['author'];?></td>
        <td><?php echo $book['cageid'];?></td>
        <td><?php echo $book['pages'];?></td>
        <td><a style="background:red;color:white;" href="index.php?bookid=<?php echo $book['id'];?>">x</a></td>
</tr>
<?php
}
?>

</table>
<?php
}else{
    echo 'Do not have';
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!empty($_POST['bookname'])){
        $bookname = $_POST['bookname'];
        $author = $_POST['author'];
        $duplicate = "SELECT * FROM books WHERE (bookname = '$bookname' AND author = '$author')";
        $dupresult = $db->query($duplicate);    // اینجا ارور داره
    if($dupresult->num_rows > 0){
        echo '<div class="error">کتاب از قبل در کتابخانه ثبت شده.</div>';
    }else{
        $cageid = $_POST['cageid'];
        $pages = $_POST['pages'];
        $sql = "INSERT INTO books(bookname,author,cageid,pages)VALUES('$bookname','$author','$cageid',' $pages')";
    if($db->query($sql)){
        echo '<div class="success">کتاب با موفقیت اضافه شد.</div>';
    }else{
        echo '<div class="error">خطا در اضاقه کردن کتاب</div>';
    }
    }
    }else{
        echo '<div class="error"نام کتاب را وارد کنید</div>';
    }
    }
    
?>

<form method="POST">
    <input placeholder="نام کتاب" name="bookname"/>
    <input placeholder="نام نویسنده" name="author"/>
    <input type="number" placeholder="شماره قفسه" name="cageid"/>
    <input type="number" placeholder="تعداد صفحات" name="pages"/>
    <input type="submit" value="ثبت کتاب"/>
</form>
<a style="background:red;color:white;" href="index.php?logout = 1">خروج از سیستم</a>
</body>
</html>
