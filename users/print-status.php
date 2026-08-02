<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

if (!isset($_GET['tracking_no'])) {
    die("Tracking Number Missing");
}

$tracking_no = $_GET['tracking_no'];

$query = mysqli_query(
    $con,
    "SELECT
    couriers.tracking_no,
    couriers.courier_type,
    couriers.booking_date,
    couriers.expected_delivery,
    couriers.status,
    sender.name AS sender_name,
    receiver.name AS receiver_name,
    agents.name AS agent_name
    FROM couriers
    JOIN customers AS sender
    ON couriers.sender_id = sender.id
    JOIN customers AS receiver
    ON couriers.receiver_id = receiver.id
    JOIN agents
    ON couriers.agent_id = agents.id
    WHERE couriers.tracking_no='$tracking_no'"
);

if (mysqli_num_rows($query) == 0) {
    die("Courier not found");
}

$data = mysqli_fetch_assoc($query);
$billQuery=mysqli_query(
$con,
"SELECT amount,payment_status 
FROM bills 
JOIN couriers 
ON bills.courier_id=couriers.id
WHERE couriers.tracking_no='$tracking_no'"
);

$bill=null;

if(mysqli_num_rows($billQuery)>0){

$bill=mysqli_fetch_assoc($billQuery);

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Print Shipment</title>

<link rel="stylesheet" href="../style.css">


<style>

body{

min-height:100vh;

background:linear-gradient(135deg,#4f46e5,#0ea5e9,#06b6d4);

background-size:400% 400%;

animation:bg 12s ease infinite;

font-family:'Segoe UI',sans-serif;

display:flex;

justify-content:center;

align-items:center;

}



@keyframes bg{

0%{background-position:0% 50%}

50%{background-position:100% 50%}

100%{background-position:0% 50%}

}



.card{

width:500px;

background:rgba(255,255,255,.15);

backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,.25);

border-radius:22px;

padding:35px;

box-shadow:0 10px 35px rgba(0,0,0,.25);

}



h1{

text-align:center;

color:white;

margin-bottom:25px;

}



.details{

background:rgba(255,255,255,.1);

padding:20px;

border-radius:15px;

}



.details p{

color:white;

font-size:17px;

margin:12px 0;

}



button{

width:100%;

padding:12px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-size:16px;

font-weight:700;

cursor:pointer;

margin-top:20px;

}



button:hover{

background:#2563eb;

color:white;

}



.back{

display:block;

text-align:center;

margin-top:20px;

padding:12px;

border-radius:12px;

background:rgba(255,255,255,.2);

color:white;

text-decoration:none;

}



.back:hover{

background:white;

color:#2563eb;

}



@media print{

button,.back{

display:none;

}

body{

background:white;

}

.card{

box-shadow:none;

}

.details p,h1{

color:black;

}

}


</style>


</head>


<body>


<div class="card">


<h1>
Courier Tracking Details
</h1>



<div class="details">


<p>
<strong>Tracking No:</strong>

<?php echo htmlspecialchars($data['tracking_no']); ?>

</p>


<p>
<strong>Sender:</strong>

<?php echo htmlspecialchars($data['sender_name']); ?>

</p>


<p>
<strong>Receiver:</strong>

<?php echo htmlspecialchars($data['receiver_name']); ?>

</p>


<p>
<strong>Agent:</strong>

<?php echo htmlspecialchars($data['agent_name']); ?>

</p>


<p>
<strong>Courier Type:</strong>

<?php echo htmlspecialchars($data['courier_type']); ?>

</p>


<p>
<strong>Booking Date:</strong>

<?php echo $data['booking_date']; ?>

</p>


<p>
<strong>Expected Delivery:</strong>

<?php echo $data['expected_delivery']; ?>

</p>


<p>
<strong>Status:</strong>

<?php echo htmlspecialchars($data['status']); ?>

</p>

<?php if($bill){ ?>


<p>
<strong>Delivery Charges:</strong>

<?php echo htmlspecialchars($bill['amount']); ?>

</p>


<p>
<strong>Payment Status:</strong>

<?php echo htmlspecialchars($bill['payment_status']); ?>

</p>


<?php } ?>


</div>



<button onclick="window.print();">

Print Shipment

</button>



<a class="back" href="track.php">

← Back Tracking

</a>



</div>


</body>

</html>