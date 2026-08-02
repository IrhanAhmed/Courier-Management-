<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';


$query=mysqli_query($con,"
SELECT
sms_logs.id,
sms_logs.courier_id,
sms_logs.phone,
sms_logs.message,
sms_logs.sent_at,
c.tracking_no
FROM sms_logs
LEFT JOIN couriers c
ON sms_logs.courier_id=c.id
ORDER BY sms_logs.id DESC
");

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>SMS Logs</title>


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


h1{

text-align:center;

color:white;

margin-bottom:30px;

}
table{

width:100%;

border-collapse:collapse;

overflow:hidden;

border-radius:15px;

}


th{

padding:15px;

background:rgba(0,0,0,.35);

color:white;

font-size:15px;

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


.message{

max-width:250px;

word-wrap:break-word;

}


.back{

text-align:center;

margin-top:25px;

}


.back a{

display:inline-block;

padding:12px 25px;

border-radius:12px;

background:rgba(255,255,255,.15);

color:white;

text-decoration:none;

transition:.3s;

}


.back a:hover{

background:white;

color:#2563eb;

}


@media(max-width:900px){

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
SMS Notification Logs
</h1>
<table>

<tr>

<th>ID</th>
<th>Tracking No</th>
<th>Courier ID</th>
<th>Phone</th>
<th>Message</th>
<th>Sent At</th>

</tr>


<?php

if(mysqli_num_rows($query)>0){

while($row=mysqli_fetch_assoc($query)){

?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['tracking_no'] ?: '-'); ?>
</td>


<td>
<?php echo $row['courier_id']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['phone']); ?>
</td>


<td class="message">
<?php echo htmlspecialchars($row['message']); ?>
</td>


<td>
<?php echo $row['sent_at']; ?>
</td>


</tr>


<?php

}

}else{

?>


<tr>

<td colspan="6">

No SMS Found

</td>

</tr>


<?php } ?>


</table>


<div class="back">

<a href="dashboard.php">

← Back Dashboard

</a>

</div>


</div>


</div>


</body>

</html>