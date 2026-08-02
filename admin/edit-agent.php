<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
die("Agent ID is missing.");
}

$id=(int)$_GET['id'];

$result=mysqli_query($con,"SELECT * FROM agents WHERE id=$id");

if(mysqli_num_rows($result)==0){
die("Agent not found.");
}

$agent=mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD']=='POST'){

$name=trim($_POST['name']);
$city=trim($_POST['city']);
$username=trim($_POST['username']);

$sql="UPDATE agents SET
name='$name',
city='$city',
username='$username'
WHERE id=$id";

if(mysqli_query($con,$sql)){
header("Location: manage-agent.php");
exit();
}

echo "Error: ".mysqli_error($con);

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Edit Agent</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
background:linear-gradient(135deg,#0f172a,#1d4ed8,#0891b2,#06b6d4);
background-size:300% 300%;
animation:bg 10s ease infinite;
display:flex;
justify-content:center;
align-items:center;
padding:30px;
}

@keyframes bg{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

.container{
width:100%;
max-width:500px;
}

.card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,.25);
border-radius:25px;
box-shadow:0 20px 40px rgba(0,0,0,.3);
overflow:hidden;
}
.card-header{
padding:25px;
text-align:center;
background:rgba(0,0,0,.25);
color:white;
}

.card-header h1{
font-size:30px;
}

.card-body{
padding:35px;
}

.form-group{
margin-bottom:18px;
}

label{
display:block;
color:white;
font-weight:600;
margin-bottom:8px;
}

input{
width:100%;
padding:13px;
border-radius:12px;
border:1px solid rgba(255,255,255,.3);
background:rgba(255,255,255,.15);
color:white;
outline:none;
}

input:focus{
border-color:#06b6d4;
box-shadow:0 0 10px #06b6d4;
}

button{
width:100%;
padding:14px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white;
font-weight:700;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:translateY(-3px);
box-shadow:0 10px 20px rgba(6,182,212,.4);
}

.back{
text-align:center;
padding:20px;
background:rgba(0,0,0,.2);
}

.back a{
color:white;
text-decoration:none;
background:#334155;
padding:12px 25px;
border-radius:12px;
display:inline-block;
}

.back a:hover{
background:#475569;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

<h1>Edit Agent</h1>

</div>

<div class="card-body">

<form method="POST">

<div class="form-group">

<label>Name</label>

<input 
type="text"
name="name"
value="<?php echo htmlspecialchars($agent['name']); ?>"
required>

</div>


<div class="form-group">

<label>City</label>

<input
type="text"
name="city"
value="<?php echo htmlspecialchars($agent['city']); ?>"
required>

</div>


<div class="form-group">

<label>Username</label>

<input
type="text"
name="username"
value="<?php echo htmlspecialchars($agent['username']); ?>"
required>

</div>
<button type="submit">
Update Agent
</button>

</form>

</div>

<div class="back">

<a href="manage-agent.php">
← Back
</a>

</div>

</div>

</div>

</body>
</html>