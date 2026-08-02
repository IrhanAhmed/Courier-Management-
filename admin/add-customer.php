<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];
$city=$_POST['city'];

$stmt=mysqli_prepare($con,
"INSERT INTO customers(name,phone,email,address,city)
VALUES(?,?,?,?,?)"
);

mysqli_stmt_bind_param(
$stmt,
"sssss",
$name,
$phone,
$email,
$address,
$city
);

if(mysqli_stmt_execute($stmt)){
$message="Customer Added Successfully";
}else{
$message="Error: ".mysqli_error($con);
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Add Customer</title>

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
padding:30px;
}

@keyframes bg{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

.container{
max-width:700px;
margin:auto;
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

.card-header h2{
font-size:30px;
}

.card-header p{
color:#ddd;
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

input::placeholder,
textarea::placeholder{
color:#ddd;
}

input:focus,
textarea:focus{
border-color:#06b6d4;
box-shadow:0 0 10px #06b6d4;
}

.btn{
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

.btn:hover{
transform:translateY(-3px);
box-shadow:0 10px 20px rgba(6,182,212,.4);
}

.alert{
padding:15px;
border-radius:12px;
margin-bottom:20px;
background:rgba(0,0,0,.3);
color:white;
}

.card-footer{
padding:20px;
text-align:center;
background:rgba(0,0,0,.2);
}

.back-btn{
display:inline-block;
padding:12px 25px;
border-radius:12px;
background:#334155;
color:white;
text-decoration:none;
font-weight:600;
}

.back-btn:hover{
background:#475569;
}

@media(max-width:600px){

body{
padding:15px;
}

.card-body{
padding:20px;
}

}

</style>

</head>

<body>

<div class="container">
<div class="card">

<div class="card-header">

<h2>Add Customer</h2>

<p>Enter customer details below</p>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>Customer Name</label>

<input type="text" name="name" placeholder="Enter Customer Name" required>

</div>

<div class="form-group">

<label>Phone Number</label>

<input type="text" name="phone" placeholder="Enter Phone Number" required>

</div>

<div class="form-group">

<label>Email Address</label>

<input type="email" name="email" placeholder="Enter Email">

</div>
<div class="form-group">

<label>Address</label>

<textarea name="address" rows="4" placeholder="Enter Address" required></textarea>

</div>


<div class="form-group">

<label>City</label>

<input type="text" name="city" placeholder="Enter City" required>

</div>


<button type="submit" class="btn">
Add Customer
</button>


</form>

</div>


<div class="card-footer">

<a href="dashboard.php" class="back-btn">
← Back to Dashboard
</a>

</div>


</div>

</div>


</body>
</html>