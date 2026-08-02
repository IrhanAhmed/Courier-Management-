<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

function getCount($con,$sql)
{
$result=mysqli_query($con,$sql);

if(!$result){
return 0;
}

$row=mysqli_fetch_assoc($result);

return (int)$row['total'];
}

$totalCouriers=getCount($con,"SELECT COUNT(*) AS total FROM couriers");
$pending=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE status='Pending'");
$picked=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE status='Picked Up'");
$transit=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE status='In Transit'");
$delivered=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE status='Delivered'");
$totalCustomers=getCount($con,"SELECT COUNT(*) AS total FROM customers");
$totalAgents=getCount($con,"SELECT COUNT(*) AS total FROM agents");
$todayBookings=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE booking_date=CURDATE()");
$thisMonthBookings=getCount($con,"SELECT COUNT(*) AS total FROM couriers WHERE MONTH(booking_date)=MONTH(CURDATE()) AND YEAR(booking_date)=YEAR(CURDATE())");

$recentQuery=mysqli_query($con,"
SELECT
c.tracking_no,
c.status,
c.booking_date,
s.name AS sender,
r.name AS receiver
FROM couriers c
JOIN customers s ON c.sender_id=s.id
JOIN customers r ON c.receiver_id=r.id
ORDER BY c.id DESC
LIMIT 5
");

$deliveryRate=0;

if($totalCouriers>0){
$deliveryRate=round(($delivered/$totalCouriers)*100);
}

$totalSms=getCount($con,"SELECT COUNT(*) AS total FROM sms_logs");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../style.css">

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
color:white;
}

@keyframes bg{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

.dashboard{
max-width:1200px;
margin:auto;
}
.card{
background:rgba(255,255,255,.12);
backdrop-filter:blur(15px);
border:1px solid rgba(255,255,255,.25);
border-radius:20px;
padding:25px;
box-shadow:0 20px 40px rgba(0,0,0,.25);
margin-bottom:25px;
}

h1{
text-align:center;
font-size:35px;
margin-bottom:10px;
}

.welcome{
text-align:center;
margin-bottom:30px;
color:#ddd;
}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:20px;
}

.stat-box{
background:rgba(0,0,0,.25);
padding:20px;
border-radius:18px;
text-align:center;
}

.stat-box h3{
font-size:16px;
color:#ddd;
margin-bottom:10px;
}

.stat-box p{
font-size:30px;
font-weight:bold;
}

table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:15px;
}

th{
background:rgba(0,0,0,.35);
padding:15px;
color:white;
}

td{
padding:15px;
text-align:center;
background:rgba(255,255,255,.08);
color:white;
}

tr{
border-bottom:1px solid rgba(255,255,255,.1);
}

.action-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
gap:15px;
}

.action-box{
background:rgba(0,0,0,.25);
padding:20px;
border-radius:15px;
text-align:center;
}

.action-box a{
display:block;
color:white;
text-decoration:none;
padding:10px;
margin:5px;
border-radius:10px;
background:rgba(255,255,255,.15);
transition:.3s;
}

.action-box a:hover{
background:white;
color:#2563eb;
transform:translateY(-3px);
}

.summary p{
margin:10px 0;
font-size:17px;
}

.footer{
text-align:center;
padding:20px;
color:#ddd;
}

@media(max-width:700px){

body{
padding:15px;
}

table{
display:block;
overflow-x:auto;
}

}

</style>

</head>

<body>

<div class="dashboard">

<h1>Admin Dashboard</h1>

<p class="welcome">
Welcome,
<strong>
<?php echo htmlspecialchars($_SESSION['admin']); ?>
</strong>
</p>


<div class="card">

<h2>Dashboard Statistics</h2>

<br>

<div class="stats">

<div class="stat-box">
<h3>Total Couriers</h3>
<p><?php echo $totalCouriers; ?></p>
</div>

<div class="stat-box">
<h3>Pending</h3>
<p><?php echo $pending; ?></p>
</div>

<div class="stat-box">
<h3>Picked Up</h3>
<p><?php echo $picked; ?></p>
</div>

<div class="stat-box">
<h3>In Transit</h3>
<p><?php echo $transit; ?></p>
</div>

<div class="stat-box">
<h3>Delivered</h3>
<p><?php echo $delivered; ?></p>
</div>

<div class="stat-box">
<h3>Customers</h3>
<p><?php echo $totalCustomers; ?></p>
</div>

<div class="stat-box">
<h3>Agents</h3>
<p><?php echo $totalAgents; ?></p>
</div>

<div class="stat-box">
<h3>SMS Sent</h3>
<p><?php echo $totalSms; ?></p>
</div>

</div>

</div>
<div class="card">

<h2>Recent Courier Activity</h2>

<br>

<table>

<tr>
<th>Tracking No</th>
<th>Sender</th>
<th>Receiver</th>
<th>Status</th>
<th>Booking Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($recentQuery)){ ?>

<tr>

<td><?php echo htmlspecialchars($row['tracking_no']); ?></td>

<td><?php echo htmlspecialchars($row['sender']); ?></td>

<td><?php echo htmlspecialchars($row['receiver']); ?></td>

<td><?php echo htmlspecialchars($row['status']); ?></td>

<td><?php echo $row['booking_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>


<div class="card">

<h2>Quick Actions</h2>

<br>

<div class="action-grid">


<div class="action-box">

<h3>Agent Management</h3>

<a href="add-agent.php">
Add Agent
</a>

<a href="manage-agent.php">
Manage Agents
</a>

</div>


<div class="action-box">

<h3>Customer Management</h3>

<a href="add-customer.php">
Add Customer
</a>

<a href="manage-customer.php">
Manage Customers
</a>

</div>


<div class="action-box">

<h3>Courier Management</h3>

<a href="add-courier.php">
Add Courier
</a>

<a href="manage-courier.php">
Manage Couriers
</a>

</div>


<div class="action-box">

<h3>Reports</h3>

<a href="report.php">
View Reports
</a>

<a href="export-report.php">
Export Report
</a>

</div>


<div class="action-box">

<h3>SMS</h3>

<a href="send-sms.php">
Send SMS
</a>

<a href="sms-logs.php">
SMS Logs
</a>

</div>


<div class="action-box">

<h3>Account</h3>

<a href="../logout.php">
Logout
</a>

</div>


</div>

</div>
<div class="card summary">

<h2>System Summary</h2>

<br>

<p>
Total Couriers :
<strong><?php echo $totalCouriers; ?></strong>
</p>

<p>
Total Customers :
<strong><?php echo $totalCustomers; ?></strong>
</p>

<p>
Total Agents :
<strong><?php echo $totalAgents; ?></strong>
</p>

<p>
Delivered Couriers :
<strong><?php echo $delivered; ?></strong>
</p>

<p>
Pending Couriers :
<strong><?php echo $pending; ?></strong>
</p>

<p>
Delivery Performance :
<strong><?php echo $deliveryRate; ?>%</strong>
</p>

</div>


<div class="footer">

Courier Management System | Admin Panel | <?php echo date("Y"); ?>

</div>


</div>

</body>
</html>