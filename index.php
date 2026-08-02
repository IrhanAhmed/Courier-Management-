<?php
session_start();
require "connect.php";
$error="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$login=trim($_POST['login']);
$password=trim($_POST['password']);

$stmt=mysqli_prepare($con,"SELECT id,username,password FROM admins WHERE username=?");
mysqli_stmt_bind_param($stmt,"s",$login);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result)==1){
$admin=mysqli_fetch_assoc($result);
if(password_verify($password,$admin['password'])){
$_SESSION['admin']=$admin['username'];
header("Location: admin/dashboard.php");
exit();
}
}

$stmt=mysqli_prepare($con,"SELECT id,name,username,password FROM agents WHERE username=?");
mysqli_stmt_bind_param($stmt,"s",$login);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result)==1){
$agent=mysqli_fetch_assoc($result);
if(password_verify($password,$agent['password'])){
$_SESSION['agent_id']=$agent['id'];
$_SESSION['agent_name']=$agent['name'];
header("Location: agent/dashboard.php");
exit();
}
}

$stmt=mysqli_prepare($con,"SELECT users.id,users.name,users.email,users.password,customers.id AS customer_id FROM users JOIN customers ON customers.user_id=users.id WHERE users.email=?");
mysqli_stmt_bind_param($stmt,"s",$login);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result)==1){
$user=mysqli_fetch_assoc($result);
if(password_verify($password,$user['password'])){
$_SESSION['user']=$user['id'];
$_SESSION['customer_id']=$user['customer_id'];
$_SESSION['user_name']=$user['name'];
header("Location: users/dashboard.php");
exit();
}
}
$error="Invalid Username / Email or Password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Courier Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}
body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
background:linear-gradient(135deg,#0f172a,#1d4ed8,#0891b2,#06b6d4);
background-size:300% 300%;
animation:bg 10s ease infinite;
}
@keyframes bg{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}
.login-card{
width:100%;
max-width:500px;
background:rgba(255,255,255,.12);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.25);
border-radius:25px;
padding:40px;
box-shadow:0 20px 40px rgba(0,0,0,.35);
}
.logo{
width:90px;
height:90px;
margin:auto;
display:flex;
justify-content:center;
align-items:center;
font-size:42px;
border-radius:50%;
background:rgba(255,255,255,.15);
margin-bottom:20px;
}
h1{
color:#fff;
text-align:center;
font-size:30px;
margin-bottom:8px;
}
.subtitle{
text-align:center;
color:#dbeafe;
margin-bottom:25px;
}
.form-label{
color:#fff;
font-weight:600;
}
.form-control{
height:52px;
border-radius:12px;
background:rgba(255,255,255,.15);
border:1px solid rgba(255,255,255,.25);
color:#fff;
}
.form-control::placeholder{
color:#ddd;
}
.form-control:focus{
background:rgba(255,255,255,.20);
border-color:#fff;
color:#fff;
box-shadow:none;
}
.btn-login{
width:100%;
height:52px;
border:none;
border-radius:12px;
background:#fff;
color:#2563eb;
font-size:17px;
font-weight:700;
cursor:pointer;
transition:.3s;
}

.btn-login:hover{
background:#2563eb;
color:#fff;
transform:translateY(-2px);
}

.track-btn,
.register-btn{
display:block;
width:100%;
padding:13px;
margin-top:15px;
border-radius:12px;
text-align:center;
text-decoration:none;
font-weight:600;
background:rgba(255,255,255,.12);
border:1px solid rgba(255,255,255,.25);
color:#fff;
transition:.3s;
}

.track-btn:hover,
.register-btn:hover{
background:#fff;
color:#2563eb;
}

.alert{
border-radius:12px;
margin-bottom:20px;
}

.footer{
margin-top:25px;
text-align:center;
color:#dbeafe;
font-size:14px;
}

@media(max-width:576px){
.login-card{
padding:25px;
}
h1{
font-size:24px;
}
}

</style>
</head>

<body>

<div class="login-card">

<div class="logo">📦</div>

<h1>Courier Management System</h1>

<p class="subtitle">
Secure Login Portal
</p>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo htmlspecialchars($error); ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Username / Email
</label>

<input
type="text"
name="login"
class="form-control"
placeholder="Enter Username or Email"
required>

</div>

<div class="mb-4">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

</div>

<button
type="submit"
class="btn-login">

Login

</button>
</form>

<div class="text-center my-3">

<span style="color:#dbeafe;font-size:14px;">
──────── OR ────────
</span>

</div>

<a
href="users/track.php"
class="track-btn">

📦 Track Shipment

</a>

<a
href="users/register.php"
class="register-btn">

👤 Create User Account

</a>

<div class="footer">

© <?php echo date("Y"); ?> Courier Management System

<br>

Admin • Agent • Customer Portal

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>