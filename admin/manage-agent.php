<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';

$result=mysqli_query(
$con,
"SELECT id,name,city,username FROM agents ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Manage Agents</title>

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
max-width:1100px;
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

table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:15px;
}

th{
padding:15px;
background:rgba(0,0,0,.3);
color:white;
}

td{
padding:15px;
text-align:center;
background:rgba(255,255,255,.08);
color:white;
}
tr{
border-bottom:1px solid rgba(255,255,255,.15);
}

.action a{
color:white;
text-decoration:none;
padding:8px 15px;
border-radius:10px;
margin:3px;
display:inline-block;
font-weight:600;
transition:.3s;
}

.edit{
background:#2563eb;
}

.delete{
background:#dc2626;
}

.action a:hover{
transform:translateY(-2px);
opacity:.8;
}

.back{
text-align:center;
margin-top:25px;
}

.back a{
text-decoration:none;
color:white;
background:rgba(255,255,255,.15);
padding:12px 25px;
border-radius:12px;
display:inline-block;
transition:.3s;
}

.back a:hover{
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

<div class="card">

<h1>
Manage Agents
</h1>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>City</th>
<th>Username</th>
<th>Actions</th>

</tr>


<?php while($agent=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $agent['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($agent['name']); ?>
</td>

<td>
<?php echo htmlspecialchars($agent['city']); ?>
</td>

<td>
<?php echo htmlspecialchars($agent['username']); ?>
</td>


<td class="action">

<a class="edit" href="edit-agent.php?id=<?php echo $agent['id']; ?>">
Edit
</a>


<a class="delete" 
href="delete-agent.php?id=<?php echo $agent['id']; ?>"
onclick="return confirm('Are You sure you want to delete this agent?');">

Delete

</a>

</td>


</tr>

<?php } ?>


</table>
<div class="back">

<a href="dashboard.php">
← Back to Dashboard
</a>

</div>


</div>

</div>


</body>
</html>