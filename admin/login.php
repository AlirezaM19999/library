<?php
if($_COOKIE['user_logged_in'] == 'yes'){
    header("Location: admin/index.php"); 
    exit();
} 
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!empty($_POST['username'])){
        $username = $_POST['username'];
    }else{
    echo '<div class="error">نام کاربری وارد نشده!</div>';
}
if(!empty($_POST['password'])){
    $password = $_POST['password'];
}else{
    echo '<div class="error">رمز عبور وارد نشده!</div>';
    }
    if($username AND $password){
        
    $db = new mysqli('localhost','root','','library');

    $res->query(
        "SELECT id FROM users WHERE username=$username AND pass='$password'");
        if($res -> num_rows > 0){
        setcookie('user_logged_in','yes');
        $rand = rand(1000000,9000000);
        $db->query(
        "UPDATE users
        SET rand = $rand
        WHERE username = '$username'
        ");
        setcookie('rand',$rand);
        header("Location: admin/index.php"); 
        exit();
        }else{
            setcookie('user_logged_in','no');
            echo '<div calss="error">رمز عبور اشتباه است</div>';
        }
}
}
?>
<html>
<head>
<style>
    *{
        font-family:IRAN Sans;
    }
    body{
        direction:rtl;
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
    form{
        width:400px;
        margin:100px auto;
        text-align:center;
        background:purple;
        box-shadow:0 0 20px rgba(0,0,0,0.1);
        padding:50px;
        border-radius:20px;
    }
    input{
        width:100%;
        border:1px solid #efefef;
        height:50px;
        margin-bottom:30px;
        font-size:20px;
        border-radius:10px;
        text-align:center;
    }
input[type=submit]{
    background:#023e8a;
    color:#fff;
}
</style>


</head>
<body>
    <form action="login.php" method="post">
        <input name="username" placeholder="نام کاربری"/>
        <input name="password" type="password" placeholder="رمز عبور"/>
        <input type="submit" value="ورود به پنل مدیریت کتابخانه"/>
    </form>
</body>
</html>