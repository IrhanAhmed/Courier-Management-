<?php
session_start();

if (!isset($_SESSION['agent_id'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$agent_id = $_SESSION['agent_id'];

$result = mysqli_query(
    $con,
    "SELECT
        couriers.id,
        couriers.tracking_no,
        couriers.status,
        customers.name AS receiver_name
    FROM couriers
    JOIN customers
    ON couriers.receiver_id = customers.id
    WHERE couriers.agent_id='$agent_id'
    ORDER BY couriers.id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage My Couriers</title>
<link rel="stylesheet" href="../style.css">

<style>

body{
min-height:100vh;
background:linear-gradient(135deg,#4f46e5,#0ea5e9,#06b6d4);
background-size:400% 400%;
animation:bg 12s ease infinite;
font-family:'Segoe UI',sans-serif;
}

@keyframes bg{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}


.container{

width:90%;
margin:50px auto;

background:rgba(255,255,255,.12);

backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,.25);

border-radius:22px;

padding:30px;

box-shadow:0 10px 35px rgba(0,0,0,.25);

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

background:rgba(255,255,255,.18);

}



.action{

background:white;

color:#2563eb;

padding:8px 15px;

border-radius:10px;

text-decoration:none;

font-weight:600;

}



.action:hover{

background:#2563eb;

color:white;

}



.back{

display:inline-block;

margin-top:25px;

background:rgba(255,255,255,.2);

color:white;

padding:12px 25px;

border-radius:12px;

text-decoration:none;

}



.back:hover{

background:white;

color:#2563eb;

}



@media(max-width:700px){

table{

display:block;

overflow-x:auto;

}

}


</style>

</head>

<body>


<div class="container">


<h1>
My Assigned Couriers
</h1>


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



<?php while ($row = mysqli_fetch_assoc($result)) { ?>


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

<a class="action" href="update-status.php?id=<?php echo $row['id']; ?>">

Update Status

</a>

</td>


</tr>


<?php } ?>


</table>


<a class="back" href="dashboard.php">

← Back Dashboard

</a>


</div>


</body>
</html>