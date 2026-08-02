<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: ../index.php");
exit();
}

require __DIR__ . '/../connect.php';

$customer_id=$_SESSION['customer_id'];

$stmt=mysqli_prepare(
$con,
"SELECT
sms_logs.phone,
sms_logs.message,
sms_logs.sent_at,
couriers.tracking_no
FROM sms_logs
JOIN couriers
ON sms_logs.courier_id=couriers.id
WHERE sms_logs.customer_id=?
ORDER BY sms_logs.id DESC"
);

mysqli_stmt_bind_param(
$stmt,
"i",
$customer_id
);

mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>My SMS Notifications</title>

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
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.sms-container{
max-width:1000px;
margin:auto;
}

.sms-card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.25);
border-radius:22px;
padding:30px;
box-shadow:0 20px 40px rgba(0,0,0,.3);
}

.sms-title{
text-align:center;
color:#fff;
margin-bottom:30px;
font-size:32px;
font-weight:700;
}
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:rgba(0,0,0,.35);
color:#fff;
padding:15px;
text-align:center;
}

td{
background:rgba(255,255,255,.08);
color:#fff;
padding:15px;
text-align:center;
border-bottom:1px solid rgba(255,255,255,.15);
}

tr:hover td{
background:rgba(255,255,255,.15);
}

.sms-message{
text-align:left;
max-width:320px;
word-break:break-word;
line-height:1.6;
}

.empty-box{
text-align:center;
color:#fff;
padding:50px 20px;
}

.empty-box h2{
margin-bottom:10px;
}

.page-actions{
text-align:center;
margin-top:30px;
}

.btn-back{
display:inline-block;
padding:12px 24px;
background:#fff;
color:#2563eb;
text-decoration:none;
border-radius:12px;
font-weight:600;
transition:.3s;
}

.btn-back:hover{
background:#2563eb;
color:#fff;
}

@media(max-width:768px){

body{
padding:15px;
}

.sms-card{
padding:20px;
}

table{
display:block;
overflow-x:auto;
white-space:nowrap;
}

}

</style>

</head>
<body>

<div class="sms-container">

<div class="sms-card">

<h1 class="sms-title">

My SMS Notifications

</h1>

<?php if(mysqli_num_rows($result)>0){ ?>

<table>

<tr>

<th>Tracking No</th>

<th>Phone</th>

<th>Message</th>

<th>Date & Time</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo htmlspecialchars($row['tracking_no']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['phone']); ?>
</td>

<td class="sms-message">
<?php echo nl2br(htmlspecialchars($row['message'])); ?>
</td>

<td>
<?php echo htmlspecialchars($row['sent_at']); ?>
</td>

</tr>

<?php } ?>

</table>

<?php } else { ?>

<div class="empty-box">

<h2>No SMS Notifications</h2>

<p>You don't have any SMS notifications yet.</p>

</div>

<?php } ?>
<div class="page-actions">

<a href="dashboard.php" class="btn-back">

← Back Dashboard

</a>

</div>

</div>

</div>

</body>

</html>