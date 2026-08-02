<?php
require __DIR__ . '/../connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($phone == "" || $email == "" || $password == "") {
        $message = "Please fill all fields.";
    } else {
        $check = mysqli_prepare($con, "
        SELECT id,user_id,name
        FROM customers
        WHERE phone=?
        ");

        mysqli_stmt_bind_param($check, "s", $phone);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) == 0) {
            $message = "You are not a registered customer.";
        } else {
            $customer = mysqli_fetch_assoc($result);

            if ($customer['user_id'] != NULL) {
                $message = "Account already exists.";
            } else {
                $customer_id = $customer['id'];
                $name = $customer['name'];

                $checkEmail = mysqli_prepare($con, "
                SELECT id
                FROM users
                WHERE email=?
                ");

                mysqli_stmt_bind_param($checkEmail, "s", $email);
                mysqli_stmt_execute($checkEmail);

                $emailResult = mysqli_stmt_get_result($checkEmail);

                if (mysqli_num_rows($emailResult) > 0) {
                    $message = "Email already registered.";
                } else {
                    $hash_password = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $stmt = mysqli_prepare($con, "
                    INSERT INTO users
                    (name,email,password)
                    VALUES(?,?,?)
                    ");

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sss",
                        $name,
                        $email,
                        $hash_password
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        $user_id = mysqli_insert_id($con);

                        $update = mysqli_prepare($con, "
                        UPDATE customers
                        SET user_id=?
                        WHERE id=?
                        ");

                        mysqli_stmt_bind_param(
                            $update,
                            "ii",
                            $user_id,
                            $customer_id
                        );

                        mysqli_stmt_execute($update);

                        mysqli_stmt_close($update);

                        $message = "Registration Successful. Now Login.";
                    } else {
                        $message = "Registration Failed.";
                    }

                    mysqli_stmt_close($stmt);
                }

                mysqli_stmt_close($checkEmail);
            }
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>User Register</title>

<link rel="stylesheet" href="../style.css">


<style>

body{

min-height:100vh;

background:linear-gradient(135deg,#4f46e5,#0ea5e9,#06b6d4);

background-size:400% 400%;

animation:bg 12s ease infinite;

font-family:'Segoe UI',sans-serif;

display:flex;

justify-content:center;

align-items:center;

}



@keyframes bg{

0%{background-position:0% 50%}

50%{background-position:100% 50%}

100%{background-position:0% 50%}

}



.card{

width:420px;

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

margin-bottom:25px;

}



label{

color:white;

font-weight:600;

}



input{

width:100%;

padding:12px;

margin-top:8px;

border-radius:12px;

border:1px solid rgba(255,255,255,.25);

background:rgba(255,255,255,.18);

color:white;

}



input::placeholder{

color:rgba(255,255,255,.7);

}



input:focus{

outline:none;

border-color:white;

}



button{

width:100%;

padding:12px;

margin-top:20px;

border:none;

border-radius:12px;

background:white;

color:#2563eb;

font-weight:700;

font-size:16px;

cursor:pointer;

}



button:hover{

background:#2563eb;

color:white;

}



.message{

background:rgba(255,255,255,.2);

color:white;

padding:12px;

border-radius:12px;

text-align:center;

margin-bottom:20px;

}



.login{

display:block;

text-align:center;

margin-top:20px;

color:white;

text-decoration:none;

background:rgba(255,255,255,.2);

padding:12px;

border-radius:12px;

}



.login:hover{

background:white;

color:#2563eb;

}



</style>


</head>


<body>


<div class="card">


<h1>
User Registration
</h1>



<?php if ($message != "") { ?>


<div class="message">

<strong>

<?php echo htmlspecialchars($message); ?>

</strong>

</div>


<?php } ?>



<form method="POST">


<label>
Phone Number
</label>


<input
type="text"
name="phone"
placeholder="Enter registered phone number"
required>



<label>
Email
</label>


<input
type="email"
name="email"
placeholder="Enter email"
required>



<label>
Password
</label>


<input
type="password"
name="password"
placeholder="Create password"
required>



<button type="submit">

Register

</button>



</form>



<a class="login" href="../index.php">

← Login

</a>


</div>


</body>

</html>