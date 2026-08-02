<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
die("Invalid Courier ID.");
}

$courier_id=(int)$_GET['id'];

$stmt=mysqli_prepare(
$con,
"SELECT id,tracking_no,status FROM couriers WHERE id=?"
);

mysqli_stmt_bind_param(
$stmt,
"i",
$courier_id
);

mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){
die("Courier not found.");
}

$courier=mysqli_fetch_assoc($result);

$message="";

if(isset($_POST['create_bill'])){

$amount=trim($_POST['amount']);
$payment_status=$_POST['payment_status'];

if($amount==""){

$message="Enter bill amount.";

}else{

$check=mysqli_prepare(
$con,
"SELECT id FROM bills WHERE courier_id=?"
);

mysqli_stmt_bind_param(
$check,
"i",
$courier_id
);

mysqli_stmt_execute($check);

$check_result=mysqli_stmt_get_result($check);

if(mysqli_num_rows($check_result)>0){

$message="Bill already created.";

}else{

$insert=mysqli_prepare(
$con,
"INSERT INTO bills
(courier_id,amount,payment_status)
VALUES(?,?,?)"
);

mysqli_stmt_bind_param(
$insert,
"ids",
$courier_id,
$amount,
$payment_status
);

if(mysqli_stmt_execute($insert)){

$message="Bill created successfully.";

}else{

$message="Bill creation failed.";

}

}

}

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Create Courier Bill</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
min-height:100vh;
padding:30px;
background:linear-gradient(135deg,#0f172a,#1d4ed8,#0891b2,#06b6d4);
background-size:300% 300%;
animation:bg 10s ease infinite;
}

@keyframes bg{
0%{
background-position:0% 50%;
}
50%{
background-position:100% 50%;
}
100%{
background-position:0% 50%;
}
}

.container{
max-width:600px;
margin:auto;
}

.card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.25);
border-radius:25px;
padding:35px;
box-shadow:0 20px 40px rgba(0,0,0,.35);
}

h1{
color:white;
text-align:center;
margin-bottom:25px;
}

.info{
background:rgba(255,255,255,.1);
padding:18px;
border-radius:15px;
margin-bottom:25px;
color:white;
}

.info p{
margin:8px 0;
}

label{
color:white;
font-weight:600;
display:block;
margin-top:15px;
}

input,
select{
width:100%;
padding:13px;
margin-top:8px;
border-radius:12px;
border:1px solid rgba(255,255,255,.3);
background:rgba(255,255,255,.15);
color:white;
outline:none;
}

select option{
background:#1e3a8a;
color:white;
}

button{
width:100%;
margin-top:25px;
padding:14px;
border:none;
border-radius:12px;
background:white;
color:#2563eb;
font-size:16px;
font-weight:700;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#2563eb;
color:white;
transform:translateY(-2px);
}

.alert{
background:rgba(255,255,255,.15);
color:white;
padding:12px;
border-radius:12px;
text-align:center;
margin-bottom:20px;
}

.back{
display:block;
text-align:center;
margin-top:15px;
padding:12px;
background:rgba(255,255,255,.15);
color:white;
text-decoration:none;
border-radius:12px;
}

.back:hover{
background:white;
color:#2563eb;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>
Create Courier Bill
</h1>

<?php if($message!=""){ ?>

<div class="alert">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>

<div class="info">

<p>
<strong>Tracking No:</strong>
<?php echo htmlspecialchars($courier['tracking_no']); ?>
</p>

<p>
<strong>Status:</strong>
<?php echo htmlspecialchars($courier['status']); ?>
</p>

</div>
<form method="POST">

<label>
Bill Amount
</label>

<input
type="number"
name="amount"
placeholder="Enter Delivery Charges"
required>


<label>
Payment Status
</label>

<select name="payment_status" required>

<option value="Pending">
Pending
</option>

<option value="Paid">
Paid
</option>

</select>


<button type="submit" name="create_bill">

Create Bill

</button>


<a href="manage-courier.php" class="back">

← Back Manage Courier

</a>


</form>

</div>

</div>

</body>

</html>