<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

if(!isset($_GET['id'])){
die("Courier ID Missing.");
}

$id=(int)$_GET['id'];

$result=mysqli_query($con,"SELECT * FROM couriers WHERE id=$id");

if(mysqli_num_rows($result)==0){
die("Courier not found.");
}

$courier=mysqli_fetch_assoc($result);

$customers=mysqli_query($con,"SELECT id,name FROM customers");
$customers2=mysqli_query($con,"SELECT id,name FROM customers");
$agents=mysqli_query($con,"SELECT id,name FROM agents");


if($_SERVER["REQUEST_METHOD"]=="POST"){

$sender_id=$_POST['sender_id'];
$receiver_id=$_POST['receiver_id'];
$agent_id=$_POST['agent_id'];
$courier_type=$_POST['courier_type'];
$booking_date=$_POST['booking_date'];
$expected_delivery=$_POST['expected_delivery'];


$sql="UPDATE couriers SET
sender_id='$sender_id',
receiver_id='$receiver_id',
agent_id='$agent_id',
courier_type='$courier_type',
booking_date='$booking_date',
expected_delivery='$expected_delivery'
WHERE id=$id";


if(mysqli_query($con,$sql)){

header("Location: manage-courier.php");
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

<title>Edit Courier</title>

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
max-width:650px;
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

input,select{
width:100%;
padding:13px;
border-radius:12px;
border:1px solid rgba(255,255,255,.3);
background:rgba(255,255,255,.15);
color:white;
outline:none;
}

select option{
background:#1e3a8a;
}

input:focus,select:focus{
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

<h1>Edit Courier</h1>

</div>

<div class="card-body">

<form method="POST">


<div class="form-group">

<label>Sender</label>

<select name="sender_id" required>

<?php while($row=mysqli_fetch_assoc($customers)){ ?>

<option value="<?php echo $row['id']; ?>" <?php if($row['id']==$courier['sender_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($row['name']); ?>

</option>

<?php } ?>

</select>

</div>


<div class="form-group">

<label>Receiver</label>

<select name="receiver_id" required>

<?php while($row=mysqli_fetch_assoc($customers2)){ ?>

<option value="<?php echo $row['id']; ?>" <?php if($row['id']==$courier['receiver_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($row['name']); ?>

</option>

<?php } ?>

</select>

</div>


<div class="form-group">

<label>Agent</label>

<select name="agent_id" required>

<?php while($row=mysqli_fetch_assoc($agents)){ ?>

<option value="<?php echo $row['id']; ?>" <?php if($row['id']==$courier['agent_id']) echo "selected"; ?>>

<?php echo htmlspecialchars($row['name']); ?>

</option>

<?php } ?>

</select>

</div>
<div class="form-group">

<label>Courier Type</label>

<input type="text" name="courier_type" value="<?php echo htmlspecialchars($courier['courier_type']); ?>">

</div>


<div class="form-group">

<label>Booking Date</label>

<input type="date" name="booking_date" value="<?php echo $courier['booking_date']; ?>" required>

</div>


<div class="form-group">

<label>Expected Delivery</label>

<input type="date" name="expected_delivery" value="<?php echo $courier['expected_delivery']; ?>">

</div>


<button type="submit">
Update Courier
</button>


</form>

</div>


<div class="back">

<a href="manage-courier.php">
← Back
</a>

</div>


</div>

</div>


</body>
</html>