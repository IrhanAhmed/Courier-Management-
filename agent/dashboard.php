<?php
session_start();

if(!isset($_SESSION['agent_id'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';


$agent_id=$_SESSION['agent_id'];

$agent_name=$_SESSION['agent_name'];


$total=mysqli_fetch_assoc(mysqli_query($con,"
SELECT COUNT(*) AS total 
FROM couriers 
WHERE agent_id='$agent_id'
"));


$pending=mysqli_fetch_assoc(mysqli_query($con,"
SELECT COUNT(*) AS total 
FROM couriers 
WHERE agent_id='$agent_id'
AND status='Pending'
"));


$transit=mysqli_fetch_assoc(mysqli_query($con,"
SELECT COUNT(*) AS total 
FROM couriers 
WHERE agent_id='$agent_id'
AND status='In Transit'
"));


$delivered=mysqli_fetch_assoc(mysqli_query($con,"
SELECT COUNT(*) AS total 
FROM couriers 
WHERE agent_id='$agent_id'
AND status='Delivered'
"));


$messages=mysqli_query($con,"
SELECT message,created_at 
FROM messages 
WHERE receiver_agent_id='$agent_id'
ORDER BY id DESC
");


$query=mysqli_query($con,"
SELECT 
couriers.id,
couriers.tracking_no,
couriers.status,
customers.name AS receiver_name
FROM couriers
JOIN customers
ON couriers.receiver_id=customers.id
WHERE couriers.agent_id='$agent_id'
ORDER BY couriers.id DESC
");

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Agent Dashboard</title>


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

max-width:1200px;

margin:auto;

}


.card{

background:rgba(255,255,255,.12);

backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,.25);

border-radius:25px;

padding:30px;

box-shadow:0 20px 40px rgba(0,0,0,.3);

}


h1,h2,h3{

color:white;

text-align:center;

margin-bottom:20px;

}
.cards{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(200px,1fr));

gap:20px;

margin-bottom:30px;

}


.box{

background:rgba(255,255,255,.12);

border:1px solid rgba(255,255,255,.25);

border-radius:18px;

padding:25px;

text-align:center;

color:white;

}


.box h2{

font-size:35px;

margin:10px 0;

}


table{

width:100%;

border-collapse:collapse;

margin-bottom:30px;

border-radius:15px;

overflow:hidden;

}


th{

padding:15px;

background:rgba(0,0,0,.35);

color:white;

}


td{

padding:14px;

background:rgba(255,255,255,.08);

color:white;

text-align:center;

border-bottom:1px solid rgba(255,255,255,.15);

}


tr:hover td{

background:rgba(255,255,255,.15);

}


.action{

display:inline-block;

padding:8px 15px;

background:white;

color:#2563eb;

border-radius:10px;

text-decoration:none;

font-weight:600;

}


.action:hover{

background:#2563eb;

color:white;

}


.logout{

display:block;

width:150px;

margin:auto;

text-align:center;

padding:12px;

background:rgba(255,255,255,.15);

color:white;

text-decoration:none;

border-radius:12px;

}


.logout:hover{

background:white;

color:#2563eb;

}


@media(max-width:800px){

table{

display:block;

overflow-x:auto;

}

}


</style>


</head>


<body>


<div class="container">


<div class="card">


<h1>
Agent Dashboard
</h1>


<h3>
Welcome, <?php echo htmlspecialchars($agent_name); ?>
</h3>


<div class="cards">


<div class="box">

<h3>Total</h3>

<h2>
<?php echo $total['total']; ?>
</h2>

</div>


<div class="box">

<h3>Pending</h3>

<h2>
<?php echo $pending['total']; ?>
</h2>

</div>


<div class="box">

<h3>In Transit</h3>

<h2>
<?php echo $transit['total']; ?>
</h2>

</div>


<div class="box">

<h3>Delivered</h3>

<h2>
<?php echo $delivered['total']; ?>
</h2>

</div>


</div>
<h2>
Messages From Admin
</h2>


<table>


<tr>

<th>
Message
</th>

<th>
Date
</th>

</tr>


<?php while($msg=mysqli_fetch_assoc($messages)){ ?>


<tr>

<td>
<?php echo htmlspecialchars($msg['message']); ?>
</td>


<td>
<?php echo $msg['created_at']; ?>
</td>


</tr>


<?php } ?>


</table>



<h2>
Your Assigned Couriers
</h2>


<table>


<tr>

<th>
Tracking No
</th>

<th>
Receiver
</th>

<th>
Status
</th>

<th>
Action
</th>


</tr>



<?php while($row=mysqli_fetch_assoc($query)){ ?>


<tr>


<td>
<?php echo htmlspecialchars($row['tracking_no']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['receiver_name']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>


<td>

<a class="action"
href="update-status.php?id=<?php echo $row['id']; ?>">

Update Status

</a>

</td>


</tr>


<?php } ?>


</table>
<br><br>

<a class="action" href="manage-courier.php">
Manage My Couriers
</a>

<br><br>

<a class="logout" href="../logout.php">

Logout

</a>


</div>


</div>


</body>

</html>