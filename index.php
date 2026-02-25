<?php
session_start();
include "config/db.php";

$error = "";

if(isset($_POST['login'])){
    $role = trim($_POST['role']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    if($role=="" || $phone=="" || $password==""){
        $error = "❌ All fields are required";
    } else {
        $sql = "SELECT * FROM users WHERE phone='$phone' AND role='$role'";
        $res = mysqli_query($conn, $sql);

        if(mysqli_num_rows($res) == 1){
            $user = mysqli_fetch_assoc($res);

            if(password_verify($password, $user['password'])){
                // create session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];

                // role based redirect
                if($user['role'] == 'admin'){
                    header("Location: admin/dashboard.php");
                } 
                elseif($user['role'] == 'teacher'){
                    header("Location: teacher/dashboard.php");
                }
                elseif($user['role'] == 'class_teacher'){
                    header("Location: class_teacher/dashboard.php");
                }
                elseif($user['role'] == 'parent'){
                    header("Location: parent/dashboard.php");
                }
                elseif($user['role'] == 'accountant'){
                    header("Location: accountant/dashboard.php");
                }
                exit;
            } else {
                $error = "❌ Wrong password";
            }
        } else {
            $error = "❌ Wrong username or role";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | School Management System</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#f4f6f8;
        }
        .header{
            background:#0b5394;
            color:white;
            text-align:center;
            padding:20px;
        }
        .container{
            width:400px;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px #aaa;
        }
        h3{
            text-align:center;
            color:#0b5394;
        }
        select,input{
            width:100%;
            padding:10px;
            margin-top:10px;
            border-radius:5px;
            border:1px solid #ccc;
        }
        button{
            width:100%;
            padding:10px;
            margin-top:15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        .login-btn{
            background:#0b5394;
            color:white;
        }
        .login-btn:hover{
            background:#6d4c41;
        }
        .msg{
            text-align:center;
            margin:10px 0;
            color:red;
        }
        .hint{
            font-size:13px;
            color:#2e7d32;
            text-align:center;
            margin-top:8px;
            display:none;
        }
        a{
            text-decoration:none;
            color:#0b5394;
        }
        .links{
            text-align:center;
            margin-top:10px;
        }
    </style>

    <script>
        function showDefaultPassword(role){
            const hint = document.getElementById("defaultPasswordHint");
            if(role !== "" && role !== "admin"){
                hint.style.display = "block";
            } else {
                hint.style.display = "none";
            }
        }
    </script>
</head>
<body>

<div class="header">
    <h2>School Management System</h2>
    <p>Login Panel</p>
</div>

<div class="container">

    <h3>User Login</h3>

    <?php if($error!=""){ ?>
        <div class="msg"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <select name="role" required onchange="showDefaultPassword(this.value)">
            <option value="">-- Select Role --</option>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="class_teacher">Class Teacher</option>
            <option value="parent">Parent</option>
            <option value="accountant">Accountant</option>
        </select>

        <div id="defaultPasswordHint" class="hint">
            👉 Default password for registered users is <b>12345</b>
        </div>

        <input type="text" name="phone" placeholder="Username (Phone Number)" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="login" class="login-btn">Login</button>
    </form>

    <div class="links">
        <a href="forgot_password.php">Forgot Password?</a>
    </div>

</div>

</body>
</html>