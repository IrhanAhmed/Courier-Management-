<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$message = '';
$alertType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO agents (name, city, username, password)
        VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $city,
        $username,
        $password
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Agent added successfully.";
        $alertType = "success";
    } else {
        $message = "Error: " . mysqli_error($con);
        $alertType = "danger";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Agent</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

@keyframes bg{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.container{
    width:100%;
    max-width:550px;
}

.card{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.25);
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,.3);
}

.card-header{
    padding:25px;
    text-align:center;
    background:rgba(0,0,0,.25);
    color:white;
}

.card-header h3{
    font-size:28px;
    margin-bottom:8px;
}

.card-header p{
    color:#ddd;
}

.card-body{
    padding:35px;
}
.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    color:white;
    font-weight:600;
    margin-bottom:8px;
}

input{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,.3);
    background:rgba(255,255,255,.15);
    color:white;
    outline:none;
    font-size:15px;
}

input::placeholder{
    color:#ddd;
}

input:focus{
    border-color:#06b6d4;
    box-shadow:0 0 10px #06b6d4;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#06b6d4);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(6,182,212,.4);
}

.alert{
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    color:white;
    background:rgba(0,0,0,.3);
}

.card-footer{
    padding:20px;
    text-align:center;
    background:rgba(0,0,0,.2);
}

.back-btn{
    display:inline-block;
    padding:12px 25px;
    border-radius:12px;
    background:#334155;
    color:white;
    text-decoration:none;
    font-weight:600;
}

.back-btn:hover{
    background:#475569;
}

@media(max-width:600px){
    body{
        padding:15px;
    }

    .card-body{
        padding:20px;
    }
}

</style>

</head>

<body>

<div class="container">
<div class="card">

<div class="card-header">
<h3>Add New Agent</h3>
<p>Fill in the details below</p>
</div>

<div class="card-body">

<?php if ($message): ?>
<div class="alert">
<?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<form method="post">

<div class="form-group">
<label>Agent Name</label>
<input type="text" name="name" placeholder="Enter Agent Name" required>
</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city" placeholder="Enter City" required>
</div>

<div class="form-group">
<label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>
</div>

<button type="submit">
Add Agent
</button>

</form>

</div>
<div class="card-footer">

<a href="dashboard.php" class="back-btn">
← Back to Dashboard
</a>

</div>

</div>
</div>

</body>
</html>