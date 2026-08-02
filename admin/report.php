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
c.tracking_no,
s.name AS sender,
r.name AS receiver,
a.name AS agent,
c.status,
c.booking_date
FROM couriers c
JOIN customers s ON c.sender_id=s.id
JOIN customers r ON c.receiver_id=r.id
JOIN agents a ON c.agent_id=a.id
WHERE 1=1";


$params=[];
$types="";


if($search!=""){

$sql.=" AND c.tracking_no LIKE ?";

$params[]="%".$search."%";

$types.="s";

}


if($status!=""){

$sql.=" AND c.status=?";

$params[]=$status;

$types.="s";

}


$sql.=" ORDER BY c.id DESC";


$stmt=mysqli_prepare($con,$sql);


if(!empty($params)){

mysqli_stmt_bind_param($stmt,$types,...$params);

}


mysqli_stmt_execute($stmt);


$result=mysqli_stmt_get_result($stmt);


$total=mysqli_query($con,"SELECT COUNT(*) total FROM couriers");

$totalRows=mysqli_fetch_assoc($total)['total'];

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Courier Report</title>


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

max-width:1150px;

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

background:rgba(0,0,0,.25);

color:white;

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

background:#1d4ed8;

transform:translateY(-2px);

}


.reset{

padding:12px 25px;

border-radius:12px;

background:rgba(255,255,255,.15);

color:white;

text-decoration:none;

}


table{

width:100%;

border-collapse:collapse;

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

text-align:center;

background:rgba(255,255,255,.08);

color:white;

}


tr{

border-bottom:1px solid rgba(255,255,255,.15);

}


.back{

text-align:center;

margin-top:25px;

}


.back a{

color:white;

text-decoration:none;

background:rgba(255,255,255,.15);

padding:12px 25px;

border-radius:12px;

}


.back a:hover{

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
Courier Report
</h1>


<div class="total">

Total Couriers :
<strong>
<?php echo $totalRows; ?>
</strong>

</div>


<form method="GET">


<input 
type="text"
name="search"
placeholder="Tracking Number"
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


<a class="reset" href="report.php">
Reset
</a>


</form>
<table>

<tr>

<th>Tracking No</th>
<th>Sender</th>
<th>Receiver</th>
<th>Agent</th>
<th>Status</th>
<th>Booking Date</th>

</tr>


<?php if(mysqli_num_rows($result)>0){ ?>


<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>

<td>
<?php echo htmlspecialchars($row['tracking_no']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['sender']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['receiver']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['agent']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['booking_date']); ?>
</td>


</tr>


<?php } ?>


<?php }else{ ?>


<tr>

<td colspan="6">
No Record Found.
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


<?php mysqli_stmt_close($stmt); ?>


</body>

</html>