<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';


$message="";


$customers=mysqli_query($con,"
SELECT DISTINCT
customers.id,
customers.name,
customers.phone
FROM customers
JOIN couriers
ON customers.id=couriers.sender_id
OR customers.id=couriers.receiver_id
ORDER BY customers.name ASC
");


if($_SERVER["REQUEST_METHOD"]=="POST"){

$customer_id=(int)$_POST['customer_id'];

$sms=trim($_POST['sms']);


if($customer_id<=0 || $sms==""){

$message="Please fill all fields.";

}

elseif(strlen($sms)>500){

$message="Message cannot exceed 500 characters.";

}

else{


$getCustomer=mysqli_prepare($con,"
SELECT id,phone
FROM customers
WHERE id=?
");


mysqli_stmt_bind_param(
$getCustomer,
"i",
$customer_id
);


mysqli_stmt_execute($getCustomer);


$result=mysqli_stmt_get_result($getCustomer);


if(mysqli_num_rows($result)==0){

$message="Customer not found.";

}

else{


$customer=mysqli_fetch_assoc($result);


$phone=$customer['phone'];


$getCourier=mysqli_prepare($con,"
SELECT id
FROM couriers
WHERE sender_id=? OR receiver_id=?
ORDER BY id DESC
LIMIT 1
");


mysqli_stmt_bind_param(
$getCourier,
"ii",
$customer_id,
$customer_id
);


mysqli_stmt_execute($getCourier);


$courierResult=mysqli_stmt_get_result($getCourier);


if(mysqli_num_rows($courierResult)==0){

$message="No courier found for this customer.";

}

else{


$courier=mysqli_fetch_assoc($courierResult);

$courier_id=$courier['id'];


$stmt=mysqli_prepare($con,"
INSERT INTO sms_logs
(
courier_id,
customer_id,
phone,
message
)
VALUES
(?,?,?,?)
");


mysqli_stmt_bind_param(
$stmt,
"iiss",
$courier_id,
$customer_id,
$phone,
$sms
);


if(mysqli_stmt_execute($stmt)){

$message="SMS Notification Saved Successfully.";

}else{

$message="Unable to save SMS.";

}


mysqli_stmt_close($stmt);


}


mysqli_stmt_close($getCourier);


}


mysqli_stmt_close($getCustomer);


}


}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Send SMS</title>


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

align-items:center;

justify-content:center;

padding:20px;

}


@keyframes bg{

0%{background-position:0% 50%}

50%{background-position:100% 50%}

100%{background-position:0% 50%}

}


.card{

width:100%;

max-width:550px;

background:rgba(255,255,255,.12);

backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,.25);

border-radius:25px;

padding:35px;

box-shadow:0 20px 40px rgba(0,0,0,.3);

}


h1{

color:white;

text-align:center;

margin-bottom:25px;

}
.alert{

background:rgba(255,255,255,.15);

color:white;

padding:15px;

border-radius:12px;

margin-bottom:20px;

border:1px solid rgba(255,255,255,.25);

}


label{

color:white;

font-weight:600;

}


select,
textarea{

width:100%;

padding:13px;

margin-top:10px;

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


textarea{

resize:none;

height:150px;

}


button{

width:100%;

padding:14px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-weight:700;

font-size:16px;

cursor:pointer;

transition:.3s;

margin-top:15px;

}


button:hover{

background:#2563eb;

color:white;

transform:translateY(-2px);

}


.cancel{

display:block;

text-align:center;

margin-top:15px;

padding:12px;

background:rgba(255,255,255,.15);

color:white;

text-decoration:none;

border-radius:12px;

}


.cancel:hover{

background:white;

color:#2563eb;

}


</style>

</head>


<body>


<div class="card">


<h1>
Send SMS To Customer
</h1>


<?php if($message!=""){ ?>

<div class="alert">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>


<form method="POST">


<label>
Select Customer
</label>


<select name="customer_id" required>


<option value="">
Select Customer
</option>


<?php while($row=mysqli_fetch_assoc($customers)){ ?>


<option value="<?php echo $row['id']; ?>">


<?php echo htmlspecialchars($row['name']); ?>


(
<?php echo htmlspecialchars($row['phone']); ?>
)


</option>


<?php } ?>


</select>


<label>

Message

</label>


<textarea
name="sms"
maxlength="500"
placeholder="Write SMS message..."
required></textarea>


<button type="submit">

Send Message

</button>


<a class="cancel" href="dashboard.php">

← Back Dashboard

</a>


</form>


</div>


</body>

</html>