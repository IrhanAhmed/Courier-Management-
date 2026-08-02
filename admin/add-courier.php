<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$message = "";

$customers = mysqli_query($con,"SELECT id,name FROM customers");
$agents = mysqli_query($con,"SELECT id,name FROM agents");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$tracking_no="CR".date("YmdHis");
$sender_id=$_POST['sender_id'];
$receiver_id=$_POST['receiver_id'];
$agent_id=$_POST['agent_id'];
$courier_type=$_POST['courier_type'];
$booking_date=$_POST['booking_date'];
$expected_delivery=$_POST['expected_delivery'];
$status=$_POST['status'];

if(empty($status)){
$status="Pending";
}

$stmt=mysqli_prepare($con,
"INSERT INTO couriers
(tracking_no,sender_id,receiver_id,agent_id,courier_type,booking_date,expected_delivery,status)
VALUES(?,?,?,?,?,?,?,?)"
);

mysqli_stmt_bind_param(
$stmt,
"siiissss",
$tracking_no,
$sender_id,
$receiver_id,
$agent_id,
$courier_type,
$booking_date,
$expected_delivery,
$status
);

if(mysqli_stmt_execute($stmt)){
$message="Courier Added Successfully! Tracking No: ".$tracking_no;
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
<title>Add Courier</title>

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
animation:bg 10s infinite ease;
padding:30px;
}

@keyframes bg{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

.container{
max-width:900px;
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

input,select{
width:100%;
padding:13px;
border-radius:12px;
border:1px solid rgba(255,255,255,.3);
background:rgba(255,255,255,.15);
color:white;
outline:none;
}

input::placeholder{
color:#ddd;
}

select option{
background:#1e3a8a;
}

input:focus,select:focus{
box-shadow:0 0 10px #06b6d4;
border-color:#06b6d4;
}

.btn{
width:100%;
padding:14px;
border:none;
border-radius:12px;
font-weight:700;
cursor:pointer;
transition:.3s;
}

.btn-primary{
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white;
}

.btn-primary:hover{
transform:translateY(-3px);
box-shadow:0 10px 20px rgba(6,182,212,.4);
}

.btn-secondary{
display:inline-block;
padding:12px 25px;
border-radius:12px;
background:#334155;
color:white;
text-decoration:none;
font-weight:600;
}

.btn-secondary:hover{
background:#475569;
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

.row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.full{
grid-column:1/3;
}

@media(max-width:700px){

.row{
grid-template-columns:1fr;
}

.full{
grid-column:auto;
}

}

</style>

</head>

<body>

<div class="container">
<div class="card">

<div class="card-header">
<h2>Add New Courier</h2>
<p>Enter courier details below</p>
</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<div class="row">

<div>
<label>Sender</label>

<select name="sender_id" required>

<option value="">Select Sender</option>

<?php while($row=mysqli_fetch_assoc($customers)){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo htmlspecialchars($row['name']); ?>
</option>

<?php } ?>

</select>
</div>
<div>

<label>Receiver</label>

<select name="receiver_id" required>

<option value="">Select Receiver</option>

<?php

$customers2=mysqli_query($con,"SELECT id,name FROM customers");

while($row=mysqli_fetch_assoc($customers2)){

?>

<option value="<?php echo $row['id']; ?>">
<?php echo htmlspecialchars($row['name']); ?>
</option>

<?php } ?>

</select>

</div>


<div>

<label>Agent</label>

<select name="agent_id" required>

<option value="">Select Agent</option>

<?php while($row=mysqli_fetch_assoc($agents)){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo htmlspecialchars($row['name']); ?>
</option>

<?php } ?>

</select>

</div>


<div>

<label>Courier Type</label>

<input type="text" name="courier_type" placeholder="Document / Parcel" required>

</div>


<div>

<label>Booking Date</label>

<input type="date" name="booking_date" required>

</div>


<div>

<label>Expected Delivery</label>

<input type="date" name="expected_delivery">

</div>


<div class="full">

<label>Status</label>

<select name="status">

<option value="Pending">Pending</option>
<option value="Picked Up">Picked Up</option>
<option value="In Transit">In Transit</option>
<option value="Delivered">Delivered</option>

</select>

</div>


<div class="full">

<button type="submit" class="btn btn-primary">
Add Courier
</button>

</div>

</div>

</form>

</div>
<div class="card-footer">

<a href="dashboard.php" class="btn-secondary">
← Back to Dashboard
</a>

</div>

</div>

</div>

</body>
</html>