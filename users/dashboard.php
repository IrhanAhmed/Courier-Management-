<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

require __DIR__ . '/../connect.php';

$customer_id = $_SESSION['customer_id'];

$courierQuery = mysqli_prepare($con, "
SELECT
c.tracking_no,
c.status,
c.booking_date,
c.expected_delivery
FROM couriers c
WHERE c.sender_id=?
OR c.receiver_id=?
ORDER BY c.id DESC
");

mysqli_stmt_bind_param(
    $courierQuery,
    "ii",
    $customer_id,
    $customer_id
);

mysqli_stmt_execute($courierQuery);

$couriers = mysqli_stmt_get_result($courierQuery);

$smsQuery = mysqli_prepare($con, "
SELECT
s.message,
s.sent_at,
c.tracking_no
FROM sms_logs s
JOIN couriers c
ON s.courier_id = c.id
WHERE c.sender_id=?
OR c.receiver_id=?
ORDER BY s.id DESC
");

mysqli_stmt_bind_param(
    $smsQuery,
    "ii",
    $customer_id,
    $customer_id
);

mysqli_stmt_execute($smsQuery);

$smsResult = mysqli_stmt_get_result($smsQuery);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>User Dashboard</title>

<link rel="stylesheet" href="../style.css">

<style>

body{

min-height:100vh;

background:linear-gradient(135deg,#4f46e5,#0ea5e9,#06b6d4);

background-size:400% 400%;

animation:bg 12s ease infinite;

font-family:'Segoe UI',sans-serif;

padding:30px;

}


@keyframes bg{

0%{background-position:0% 50%}

50%{background-position:100% 50%}

100%{background-position:0% 50%}

}



.container{

max-width:1100px;

margin:auto;

background:rgba(255,255,255,.12);

backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,.25);

border-radius:22px;

padding:35px;

box-shadow:0 10px 35px rgba(0,0,0,.25);

}



h1,h2{

color:white;

text-align:center;

}



table{

width:100%;

border-collapse:collapse;

margin:25px 0;

border-radius:15px;

overflow:hidden;

}



th{

background:rgba(0,0,0,.35);

color:white;

padding:15px;

}



td{

background:rgba(255,255,255,.08);

color:white;

padding:14px;

text-align:center;

border-bottom:1px solid rgba(255,255,255,.15);

}



tr:hover td{

background:rgba(255,255,255,.15);

}



.links{

text-align:center;

margin:25px;

}



.links a{

display:inline-block;

background:rgba(255,255,255,.2);

color:white;

padding:12px 25px;

border-radius:12px;

text-decoration:none;

margin:8px;

font-weight:600;

}



.links a:hover{

background:white;

color:#2563eb;

}



.empty{

color:white;

font-weight:600;

}



</style>

</head>


<body>


<div class="container">


<h1>

Welcome,

<?php echo htmlspecialchars($_SESSION['user_name']); ?>

</h1>



<h2>
My Courier Details
</h2>



<table>


<tr>

<th>
Tracking No
</th>

<th>
Status
</th>

<th>
Booking Date
</th>

<th>
Expected Delivery
</th>

</tr>



<?php

if(mysqli_num_rows($couriers)>0){

while($row=mysqli_fetch_assoc($couriers)){

?>


<tr>


<td>
<?php echo htmlspecialchars($row['tracking_no']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['booking_date']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['expected_delivery']); ?>
</td>


</tr>


<?php

}

}else{

?>


<tr>

<td class="empty" colspan="4">

No Courier Found

</td>

</tr>


<?php } ?>


</table>



<div class="links">


<a href="track.php">
Track Shipment
</a>


<a href="sms.php">
My SMS Notifications
</a>


<a href="../logout.php">
Logout
</a>


</div>



<h2>
My SMS Notifications
</h2>



<table>


<tr>

<th>
Tracking No
</th>

<th>
Message
</th>

<th>
Date & Time
</th>

</tr>



<?php

if(mysqli_num_rows($smsResult)>0){

while($sms=mysqli_fetch_assoc($smsResult)){

?>


<tr>


<td>
<?php echo htmlspecialchars($sms['tracking_no']); ?>
</td>


<td>
<?php echo htmlspecialchars($sms['message']); ?>
</td>


<td>
<?php echo htmlspecialchars($sms['sent_at']); ?>
</td>


</tr>


<?php

}

}else{

?>


<tr>

<td class="empty" colspan="3">

No SMS Notification Found

</td>

</tr>


<?php } ?>


</table>



</div>


</body>
</html>