<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: ../index.php");
exit();
}

require __DIR__ . '/../connect.php';

$result=null;
$history=null;
$message="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$tracking_no=trim($_POST['tracking_no']);

if($tracking_no==""){

$message="Enter Tracking Number.";

}else{

$stmt=mysqli_prepare($con,"
SELECT
couriers.id,
couriers.tracking_no,
couriers.courier_type,
couriers.booking_date,
couriers.expected_delivery,
couriers.status,
sender.name AS sender_name,
receiver.name AS receiver_name,
agents.name AS agent_name
FROM couriers
JOIN customers sender
ON couriers.sender_id=sender.id
JOIN customers receiver
ON couriers.receiver_id=receiver.id
JOIN agents
ON couriers.agent_id=agents.id
WHERE couriers.tracking_no=?
");

mysqli_stmt_bind_param(
$stmt,
"s",
$tracking_no
);

mysqli_stmt_execute($stmt);

$query=mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($query)>0){

$result=mysqli_fetch_assoc($query);
$billStmt=mysqli_prepare(
$con,
"SELECT amount,payment_status 
FROM bills 
WHERE courier_id=?"
);

mysqli_stmt_bind_param(
$billStmt,
"i",
$result['id']
);

mysqli_stmt_execute($billStmt);

$billQuery=mysqli_stmt_get_result($billStmt);

$bill=null;

if(mysqli_num_rows($billQuery)>0){

$bill=mysqli_fetch_assoc($billQuery);

}

$historyStmt=mysqli_prepare(
$con,
"SELECT
status,
remarks,
updated_at,
updated_by
FROM tracking_history
WHERE courier_id=?
ORDER BY updated_at ASC"
);

mysqli_stmt_bind_param(
$historyStmt,
"i",
$result['id']
);

mysqli_stmt_execute($historyStmt);

$history=mysqli_stmt_get_result($historyStmt);

}else{

$message="Courier not found.";

}

}

}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Track Shipment</title>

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

.container{
max-width:1100px;
margin:auto;
}

.card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.25);
border-radius:22px;
padding:30px;
box-shadow:0 20px 40px rgba(0,0,0,.3);
}

h1,h2{
color:#fff;
text-align:center;
margin-bottom:25px;
}
form{
display:flex;
gap:15px;
justify-content:center;
align-items:center;
flex-wrap:wrap;
margin-bottom:25px;
}

input{
width:320px;
padding:13px;
border:none;
border-radius:12px;
outline:none;
font-size:15px;
}

button{
padding:13px 24px;
border:none;
border-radius:12px;
background:#fff;
color:#2563eb;
font-weight:700;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#2563eb;
color:#fff;
}

.alert{
text-align:center;
background:rgba(255,255,255,.15);
color:#fff;
padding:15px;
border-radius:12px;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
margin:20px 0;
}

th{
background:rgba(0,0,0,.35);
color:#fff;
padding:14px;
text-align:left;
}

td{
background:rgba(255,255,255,.08);
color:#fff;
padding:14px;
border-bottom:1px solid rgba(255,255,255,.15);
}

tr:hover td{
background:rgba(255,255,255,.15);
}

.actions{
text-align:center;
margin-top:25px;
}

.btn{
display:inline-block;
padding:12px 22px;
margin:5px;
background:#fff;
color:#2563eb;
text-decoration:none;
border-radius:12px;
font-weight:600;
transition:.3s;
}

.btn:hover{
background:#2563eb;
color:#fff;
}

@media(max-width:768px){

body{
padding:15px;
}

.card{
padding:20px;
}

table{
display:block;
overflow-x:auto;
white-space:nowrap;
}

form{
flex-direction:column;
}

input,
button{
width:100%;
}

}

</style>

</head><body>

<div class="container">

<div class="card">

<h1>

Track Shipment

</h1>

<form method="POST">

<input
type="text"
name="tracking_no"
value="<?php echo isset($_POST['tracking_no']) ? htmlspecialchars($_POST['tracking_no']) : ''; ?>"
placeholder="Enter Tracking Number"
required>

<button type="submit">

Track Shipment

</button>

</form>


<?php if($message!=""){ ?>

<div class="alert">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>

<?php if($result){ ?>

<h2>

Shipment Information

</h2>

<table>

<tr>
<th>Tracking Number</th>
<td><?php echo htmlspecialchars($result['tracking_no']); ?></td>
</tr>

<tr>
<th>Sender</th>
<td><?php echo htmlspecialchars($result['sender_name']); ?></td>
</tr>

<tr>
<th>Receiver</th>
<td><?php echo htmlspecialchars($result['receiver_name']); ?></td>
</tr>

<tr>
<th>Agent</th>
<td><?php echo htmlspecialchars($result['agent_name']); ?></td>
</tr>

<tr>
<th>Courier Type</th>
<td><?php echo htmlspecialchars($result['courier_type']); ?></td>
</tr>

<tr>
<th>Booking Date</th>
<td><?php echo htmlspecialchars($result['booking_date']); ?></td>
</tr>

<tr>
<th>Expected Delivery</th>
<td><?php echo htmlspecialchars($result['expected_delivery']); ?></td>
</tr>

<tr>
<th>Current Status</th>
<td><strong><?php echo htmlspecialchars($result['status']); ?></strong></td>
</tr>

<?php if($bill){ ?>

<tr>

<th>
Delivery Charges
</th>

<td>
<?php echo htmlspecialchars($bill['amount']); ?>
</td>

</tr>


<tr>

<th>
Payment Status
</th>

<td>

<strong>
<?php echo htmlspecialchars($bill['payment_status']); ?>
</strong>

</td>

</tr>

<?php } ?>

</table>

<h2>

Tracking History

</h2>

<table>

<tr>

<th>Status</th>

<th>Remarks</th>

<th>Updated By</th>

<th>Date & Time</th>

</tr>
<?php if(mysqli_num_rows($history)>0){ ?>

<?php while($row=mysqli_fetch_assoc($history)){ ?>

<tr>

<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['remarks']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['updated_by'] ?: 'Admin'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['updated_at']); ?>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>

<td colspan="4" style="text-align:center;">

No Tracking History Found.

</td>

</tr>

<?php } ?>

</table>

<div class="actions">

<a
class="btn"
href="print-status.php?tracking_no=<?php echo urlencode($result['tracking_no']); ?>">

Print Shipment

</a>

<a
class="btn"
href="dashboard.php">

Back Dashboard

</a>

</div>

<?php } ?>

</div>

</div>

</body>

</html>