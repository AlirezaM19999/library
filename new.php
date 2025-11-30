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
    a{
        background:yellow;
        color:black;
        display:inline-block;
        margin-top:20px;
        padding:20px;
        border-radius:10px;
        text-decoration:none;
        font-family:IRAN Sans; 
    }
</style>
</head>
<body>
<?php
    $db = new mysqli('localhost','root','','library');
?>

<a href="index.php">بازگشت به صفحه اصلی</a>
</body>
</html>