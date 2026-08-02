<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

require __DIR__ . '/../connect.php';


$search="";


if(isset($_GET['search'])){

$search=mysqli_real_escape_string($con,$_GET['search']);


$query="
SELECT id,name,phone,email,address
FROM customers
WHERE
name LIKE '%$search%'
OR phone LIKE '%$search%'
OR email LIKE '%$search%'
ORDER BY id DESC
";


}else{


$query="
SELECT id,name,phone,email,address
FROM customers
ORDER BY id DESC
";


}


$result=mysqli_query($con,$query);

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Manage Customers</title>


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
.search-box{

display:flex;

gap:15px;

margin-bottom:25px;

flex-wrap:wrap;

}


input{

padding:12px;

border-radius:12px;

border:1px solid rgba(255,255,255,.3);

background:rgba(255,255,255,.15);

color:white;

outline:none;

flex:1;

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


.action a{

display:inline-block;

padding:8px 15px;

border-radius:10px;

text-decoration:none;

color:white;

margin:3px;

font-weight:600;

}


.edit{

background:#2563eb;

}


.delete{

background:#dc2626;

}


.action a:hover{

opacity:.8;

transform:translateY(-2px);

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
Manage Customers
</h1>


<form method="GET" class="search-box">


<input 
type="text"
name="search"
placeholder="Search Name / Phone / Email"
value="<?php echo htmlspecialchars($search); ?>">


<button type="submit">
Search
</button>


</form>
<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>


<?php while($customer=mysqli_fetch_assoc($result)){ ?>


<tr>

<td>
<?php echo $customer['id']; ?>
</td>


<td>
<?php echo htmlspecialchars($customer['name']); ?>
</td>


<td>
<?php echo htmlspecialchars($customer['phone']); ?>
</td>


<td>
<?php echo htmlspecialchars($customer['email']); ?>
</td>


<td>
<?php echo htmlspecialchars($customer['address']); ?>
</td>


<td class="action">


<a class="edit"
href="edit-customer.php?id=<?php echo $customer['id']; ?>">
Edit
</a>


<a class="delete"
href="delete-customer.php?id=<?php echo $customer['id']; ?>"
onclick="return confirm('Delete this customer?');">

Delete

</a>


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


</body>

</html>