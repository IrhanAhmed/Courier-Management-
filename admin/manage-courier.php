<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

$search=trim($_GET['search'] ?? '');
$status=trim($_GET['status'] ?? '');

$sql="SELECT
couriers.id,
couriers.tracking_no,
couriers.courier_type,
couriers.booking_date,
couriers.status,
sender.name AS sender_name,
receiver.name AS receiver_name,
agents.name AS agent_name
FROM couriers
JOIN customers sender ON couriers.sender_id=sender.id
JOIN customers receiver ON couriers.receiver_id=receiver.id
JOIN agents ON couriers.agent_id=agents.id
WHERE 1=1";


$params=[];
$types="";


if($search!=""){

$sql.=" AND couriers.tracking_no LIKE ?";

$params[]="%".$search."%";

$types.="s";

}


if($status!=""){

$sql.=" AND couriers.status=?";

$params[]=$status;

$types.="s";

}


$sql.=" ORDER BY couriers.id DESC";


$stmt=mysqli_prepare($con,$sql);


if(!empty($params)){

mysqli_stmt_bind_param($stmt,$types,...$params);

}


mysqli_stmt_execute($stmt);

$result=mysqli_stmt_get_result($stmt);


$totalResult=mysqli_query($con,"SELECT COUNT(*) total FROM couriers");

$totalCouriers=mysqli_fetch_assoc($totalResult)['total'];

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Manage Couriers</title>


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

max-width:1250px;

margin:auto;

}


.card{

background:rgba(255,255,255,.12);

backdrop-filter:blur(15px);

border:1px solid rgba(255,255,255,.25);

border-radius:25px;

padding:30px;

box-shadow:0 20px 40px rgba(0,0,0,.3);

}


h1{

text-align:center;

color:white;

margin-bottom:25px;

}
.total{

color:white;

background:rgba(0,0,0,.25);

padding:15px;

border-radius:15px;

text-align:center;

font-size:18px;

margin-bottom:25px;

}


form{

display:flex;

gap:15px;

flex-wrap:wrap;

margin-bottom:25px;

}


input,select{

padding:12px;

border-radius:12px;

border:1px solid rgba(255,255,255,.3);

background:rgba(255,255,255,.15);

color:white;

outline:none;

}


select option{

background:#1e3a8a;

}


input::placeholder{

color:#ddd;

}


button{

padding:12px 25px;

border:none;

border-radius:12px;

background:#2563eb;

color:white;

font-weight:600;

cursor:pointer;

transition:.3s;

}


button:hover{

transform:translateY(-2px);

background:#1d4ed8;

}


.reset{

padding:12px 25px;

background:rgba(255,255,255,.15);

color:white;

text-decoration:none;

border-radius:12px;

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

}


td{

padding:14px;

text-align:center;

background:rgba(255,255,255,.08);

color:white;

}


tr{

border-bottom:1px solid rgba(255,255,255,.15);

}


.action a{

display:inline-block;

padding:7px 12px;

border-radius:10px;

text-decoration:none;

color:white;

margin:3px;

font-size:14px;

}


.edit{

background:#2563eb;

}


.status{

background:#0891b2;

}


.delete{

background:#dc2626;

}


.action a:hover{

opacity:.8;

transform:translateY(-2px);

}


.bottom{

text-align:center;

margin-top:25px;

}


.bottom a{

color:white;

text-decoration:none;

background:rgba(255,255,255,.15);

padding:12px 20px;

border-radius:12px;

margin:5px;

display:inline-block;

}


.bottom a:hover{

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
Manage Couriers
</h1>


<div class="total">

Total Couriers :
<strong>
<?php echo $totalCouriers; ?>
</strong>

</div>


<form method="GET">


<input 
type="text"
name="search"
placeholder="Search Tracking Number"
value="<?php echo htmlspecialchars($search); ?>">


<select name="status">

<option value="">
All Status
</option>


<option value="Pending" <?php if($status=="Pending") echo "selected"; ?>>
Pending
</option>


<option value="Picked Up" <?php if($status=="Picked Up") echo "selected"; ?>>
Picked Up
</option>


<option value="In Transit" <?php if($status=="In Transit") echo "selected"; ?>>
In Transit
</option>


<option value="Delivered" <?php if($status=="Delivered") echo "selected"; ?>>
Delivered
</option>


</select>


<button type="submit">
Search
</button>


<a class="reset" href="manage-courier.php">
Reset
</a>


</form>
<table>

<tr>

<th>ID</th>
<th>Tracking No</th>
<th>Sender</th>
<th>Receiver</th>
<th>Agent</th>
<th>Courier Type</th>
<th>Booking Date</th>
<th>Status</th>
<th>Actions</th>

</tr>


<?php if(mysqli_num_rows($result)>0){ ?>


<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>

<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['tracking_no']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['sender_name']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['receiver_name']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['agent_name']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['courier_type']); ?>
</td>


<td>
<?php echo $row['booking_date']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>


<td class="action">


<a class="edit" 
href="edit-courier.php?id=<?php echo $row['id']; ?>">
Edit
</a>


<a class="status"
href="update-status.php?id=<?php echo $row['id']; ?>">
Status
</a>


<a class="delete"
href="delete-courier.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this courier?');">
Delete
</a>

<a class="edit"
href="create-bill.php?id=<?php echo $row['id']; ?>">
Bill
</a>


</td>


</tr>


<?php } ?>


<?php }else{ ?>


<tr>

<td colspan="9">

No courier record found.

</td>

</tr>


<?php } ?>


</table>


<div class="bottom">


<a href="add-courier.php">
+ Add New Courier
</a>


<a href="dashboard.php">
← Dashboard
</a>


</div>


</div>


</div>


<?php mysqli_stmt_close($stmt); ?>


</body>

</html>