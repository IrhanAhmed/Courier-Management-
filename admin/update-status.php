<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';


if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid Courier ID.");
}


$id=(int)$_GET['id'];


$stmt=mysqli_prepare(
$con,
"SELECT * FROM couriers WHERE id=?"
);


mysqli_stmt_bind_param(
$stmt,
"i",
$id
);


mysqli_stmt_execute($stmt);


$result=mysqli_stmt_get_result($stmt);


if(mysqli_num_rows($result)==0){

    die("Courier not found.");

}


$courier=mysqli_fetch_assoc($result);


$message="";


if(isset($_POST['update'])){


$status=trim($_POST['status']);

$remarks=trim($_POST['remarks']);

$updatedBy=$_SESSION['admin'];



if($remarks==""){


$message="Remarks are required.";


}else{


$update=mysqli_prepare(
$con,
"UPDATE couriers SET status=? WHERE id=?"
);


mysqli_stmt_bind_param(
$update,
"si",
$status,
$id
);



if(mysqli_stmt_execute($update)){


$history=mysqli_prepare(
$con,
"INSERT INTO tracking_history
(courier_id,status,remarks,updated_by)
VALUES(?,?,?,?)"
);



mysqli_stmt_bind_param(
$history,
"isss",
$id,
$status,
$remarks,
$updatedBy
);



mysqli_stmt_execute($history);



$message="Courier status updated successfully.";


}else{


$message="Status update failed.";


}



}


}


?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Update Courier Status</title>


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

0%{
background-position:0% 50%;
}

50%{
background-position:100% 50%;
}

100%{
background-position:0% 50%;
}

}



.container{

max-width:800px;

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



h2,h3{

color:white;

text-align:center;

margin-bottom:25px;

}



.alert{

background:rgba(255,255,255,.15);

color:white;

padding:15px;

border-radius:12px;

margin-bottom:20px;

text-align:center;

}



table{

width:100%;

border-collapse:collapse;

margin-bottom:25px;

}



th{

background:rgba(0,0,0,.35);

color:white;

padding:15px;

text-align:left;

}



td{

background:rgba(255,255,255,.08);

color:white;

padding:15px;

}



label{

color:white;

font-weight:600;

display:block;

margin-top:15px;

}



select,
textarea{

width:100%;

padding:13px;

border-radius:12px;

border:1px solid rgba(255,255,255,.3);

background:rgba(255,255,255,.15);

color:white;

margin-top:10px;

outline:none;

}



select option{

background:#1e3a8a;

color:white;

}



textarea{

height:130px;

resize:none;

}
button{

width:100%;

padding:14px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-size:16px;

font-weight:700;

cursor:pointer;

margin-top:20px;

transition:.3s;

}


button:hover{

background:#2563eb;

color:white;

transform:translateY(-2px);

}



.cancel{

display:block;

text-align:center;

margin-top:15px;

padding:12px;

background:rgba(255,255,255,.15);

border-radius:12px;

color:white;

text-decoration:none;

}



.cancel:hover{

background:white;

color:#2563eb;

}



.guide{

margin-top:25px;

background:rgba(255,255,255,.1);

padding:20px;

border-radius:15px;

color:white;

}



.guide li{

margin:10px 0;

}



</style>

</head>


<body>


<div class="container">


<div class="card">


<h2>
Update Courier Status
</h2>



<?php if($message!=""){ ?>

<div class="alert">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>



<table>


<tr>

<th>
Tracking Number
</th>

<td>
<?php echo htmlspecialchars($courier['tracking_no']); ?>
</td>

</tr>



<tr>

<th>
Current Status
</th>

<td>
<?php echo htmlspecialchars($courier['status']); ?>
</td>

</tr>



<tr>

<th>
Booking Date
</th>

<td>
<?php echo htmlspecialchars($courier['booking_date']); ?>
</td>

</tr>



<tr>

<th>
Expected Delivery
</th>

<td>
<?php echo htmlspecialchars($courier['expected_delivery']); ?>
</td>

</tr>


</table>



<form method="POST">


<label>
Update Status
</label>



<select name="status" required>


<option value="Pending"
<?php if($courier['status']=="Pending") echo "selected"; ?>>
Pending
</option>



<option value="Picked Up"
<?php if($courier['status']=="Picked Up") echo "selected"; ?>>
Picked Up
</option>



<option value="In Transit"
<?php if($courier['status']=="In Transit") echo "selected"; ?>>
In Transit
</option>



<option value="Delivered"
<?php if($courier['status']=="Delivered") echo "selected"; ?>>
Delivered
</option>



</select>



<label>
Remarks
</label>


<textarea
name="remarks"
placeholder="Enter courier update remarks..."
required></textarea>



<button type="submit" name="update">
Update Status
</button>



<a class="cancel" href="manage-courier.php">
Cancel
</a>



</form>
<div class="guide">

<h3>
Status Guide
</h3>


<ul>

<li>
Pending → Courier has been booked.
</li>


<li>
Picked Up → Courier collected from sender.
</li>


<li>
In Transit → Courier is moving towards destination.
</li>


<li>
Delivered → Courier successfully delivered.
</li>


</ul>


</div>


</div>

</div>


</body>

</html>