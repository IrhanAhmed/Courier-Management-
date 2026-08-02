<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
die("Customer ID is missing.");
}

$id=(int)$_GET['id'];

$result=mysqli_query($con,"SELECT * FROM customers WHERE id=$id");

if(mysqli_num_rows($result)==0){
die("Customer not found.");
}

$customer=mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD']=='POST'){

$name=trim($_POST['name']);
$phone=trim($_POST['phone']);
$email=trim($_POST['email']);
$address=trim($_POST['address']);
$city=trim($_POST['city']);

$sql="UPDATE customers SET
name='$name',
phone='$phone',
email='$email',
address='$address',
city='$city'
WHERE id=$id";


if(mysqli_query($con,$sql)){

header("Location: manage-customer.php");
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

<title>Edit Customer</title>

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
max-width:600px;
}

.card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,.25);
border-radius:25px;
overflow:hidden;
box-shadow:0 20px 40px rgba(0,0,0,.3);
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

input,textarea{
width:100%;
padding:13px;
border-radius:12px;
border:1px solid rgba(255,255,255,.3);
background:rgba(255,255,255,.15);
color:white;
outline:none;
resize:none;
}

textarea{
height:100px;
}

input:focus,
textarea:focus{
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
padding:20px;
text-align:center;
background:rgba(0,0,0,.2);
}

.back a{
display:inline-block;
padding:12px 25px;
border-radius:12px;
background:#334155;
color:white;
text-decoration:none;
font-weight:600;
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

<h1>Edit Customer</h1>

</div>

<div class="card-body">

<form method="POST">


<div class="form-group">

<label>Name</label>

<input 
type="text"
name="name"
value="<?php echo htmlspecialchars($customer['name']); ?>"
required>

</div>


<div class="form-group">

<label>Phone</label>

<input 
type="text"
name="phone"
value="<?php echo htmlspecialchars($customer['phone']); ?>"
required>

</div>


<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($customer['email']); ?>"
required>

</div>


<div class="form-group">

<label>Address</label>

<textarea name="address" required><?php echo htmlspecialchars($customer['address']); ?></textarea>

</div>
<div class="form-group">

<label>City</label>

<input
type="text"
name="city"
value="<?php echo htmlspecialchars($customer['city']); ?>"
required>

</div>


<button type="submit">
Update Customer
</button>


</form>

</div>


<div class="back">

<a href="manage-customer.php">
← Back
</a>

</div>


</div>

</div>


</body>
</html>