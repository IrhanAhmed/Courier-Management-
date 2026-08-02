<?php
session_start();
if (!isset($_SESSION['agent_id'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$agent_id = $_SESSION['agent_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Courier ID missing");
}

$id = (int)$_GET['id'];

$result = mysqli_query(
    $con,
    "SELECT * FROM couriers
     WHERE id='$id'
     AND agent_id='$agent_id'"
);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Courier not found";
    exit();
}

$courier = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = mysqli_real_escape_string($con, $_POST['status']);

    $update = mysqli_query(
        $con,
        "UPDATE couriers
         SET status='$status'
         WHERE id='$id'
         AND agent_id='$agent_id'"
    );

    mysqli_query(
        $con,
        "INSERT INTO tracking_history
        (courier_id, status, remarks)
        VALUES
        ('$id', '$status', 'Status Updated by Agent')"
    );

    if ($update) {
        header("Location: dashboard.php");
        exit();
    }

    echo "Error: " . mysqli_error($con);
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Update Status</title>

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

min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

}



.card{

width:450px;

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

margin-bottom:30px;

}



.info{

color:white;

font-size:18px;

background:rgba(255,255,255,.1);

padding:15px;

border-radius:12px;

margin-bottom:20px;

}



label{

color:white;

font-weight:600;

}



select{

width:100%;

padding:12px;

margin-top:10px;

border-radius:12px;

border:none;

background:rgba(255,255,255,.2);

color:white;

}



select option{

background:#1e3a8a;

color:white;

}



button{

width:100%;

margin-top:25px;

padding:12px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-weight:700;

font-size:16px;

cursor:pointer;

transition:.3s;

}



button:hover{

background:#2563eb;

color:white;

}



.back{

display:block;

text-align:center;

margin-top:20px;

color:white;

text-decoration:none;

padding:12px;

background:rgba(255,255,255,.2);

border-radius:12px;

}



.back:hover{

background:white;

color:#2563eb;

}



</style>


</head>


<body>


<div class="container">


<div class="card">


<h1>
Update Courier Status
</h1>



<div class="info">

<strong>Tracking No:</strong>

<br>

<?php echo htmlspecialchars($courier['tracking_no']); ?>

<br><br>


<strong>Current Status:</strong>

<br>

<?php echo htmlspecialchars($courier['status']); ?>


</div>



<form method="POST">


<label>
Select Status
</label>


<select name="status">


<option value="Pending" <?php if ($courier['status']=="Pending") echo "selected"; ?>>
Pending
</option>


<option value="Picked Up" <?php if ($courier['status']=="Picked Up") echo "selected"; ?>>
Picked Up
</option>


<option value="In Transit" <?php if ($courier['status']=="In Transit") echo "selected"; ?>>
In Transit
</option>


<option value="Delivered" <?php if ($courier['status']=="Delivered") echo "selected"; ?>>
Delivered
</option>


</select>



<button type="submit">
Update Status
</button>


</form>



<a class="back" href="dashboard.php">
← Back Dashboard
</a>


</div>


</div>


</body>
</html>