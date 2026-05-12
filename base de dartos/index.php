* {
box-sizing: border-box;
margin: 0;
padding: 0;
}
html {
font-family: 'Segoe UI', sans-serif;
text-align: center;
}
a{
text-decoration: none;
}
.users-form form{
display: flex;
flex-direction: column;
gap: 24px;
width: 30%;
margin: 20px auto;
text-align: center;
}
.users-form form input{
font-family: 'Segoe UI', sans-serif;
}
.users-form form input[type=text],
.users-form form input[type=password],
.users-form form input[type=email]{
padding: 8px;
border:2px solid #aaa;
border-radius:4px;
outline:none;
transition:.3s;
}
.users-form form input[type=text]:focus,
.users-form form input[type=password]:focus,
.users-form form input[type=password]:focus{
border-color:dodgerBlue;
box-shadow:0 0 6px 0 dodgerBlue;
}
.users-form form input[type=submit]{
border: none;
padding: 12px 50px;
text-decoration: none;
transition-duration: 0.4s;
cursor: pointer;
border-radius: 5px;
background-color: white;
color: black;
border: 2px solid #60a100;
}
.users-form form input[type=submit]:hover {
background-color: #60a100;
color: white;
}
.users-table table{
border: 1px solid #ccc;
border-collapse: collapse;
margin: 0;
padding: 0;
width: 100%;
table-layout: fixed;
}
table tr {
background-color: #f8f8f8;
border: 1px solid #ddd;
padding: 4px;
}
table th{
padding: 16px;
text-align: center;
font-size: .85em;
}
.users-table--edit{
background: #009688;
padding: 6px;
color: #fff;
text-align: center;
font-weight: bold;
}
.users-table--delete{
background: #b11e1e;
padding: 6px;
color: #fff;
text-align: center;
font-weight: bold;
}
Conection.php
<?php
function connection(){
$host = "localhost";
$user = "root";
$pass = "";
$bd = "users_crud_php";
$connect=mysqli_connect($host, $user, $pass);
mysqli_select_db($connect, $bd);
return $connect;
}
?>
<?php
include("connection.php");
$con = connection();
$sql = "SELECT * FROM users";
$query = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="CSS/style.css" rel="stylesheet">
<title>Users CRUD</title>
</head>
<body>
<div class="users-form">
<h1>Crear usuario</h1>
<form action="insert_user.php" method="POST">
<input type="text" name="name" placeholder="Nombre">
<input type="text" name="lastname" placeholder="Apellidos">
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<input type="email" name="email" placeholder="Email">
<input type="submit" value="Agregar">
</form>
</div>
<div class="users-table">
<h2>Usuarios registrados</h2>
<table>
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Apellidos</th>
<th>Username</th>
<th>Password</th>
<th>Email</th>
<th></th>
<th></th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_array($query)): ?>
<tr>
<th><?= $row['id'] ?></th>
<th><?= $row['name'] ?></th>
<th><?= $row['lastname'] ?></th>
<th><?= $row['username'] ?></th>
<th><?= $row['password'] ?></th>
<th><?= $row['email'] ?></th>00
<th><a href="delete_user.php?id=<?= $row['id'] ?>" class="users-table--delete" >Eliminar</a></th>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</body>
</html>
insert_user.php
<?php
include("connection.php");
$con = connection();
$id = null;
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$sql = "INSERT INTO users VALUES('$id','$name','$lastname','$username','$password','$email')";
$query = mysqli_query($con, $sql);
if($query){
Header("Location: index.php");
}else{
}
?>
delete_user.php
<?php
include("connection.php");
$con = connection();
$id=$_GET["id"];
$sql="DELETE FROM users WHERE id='$id'";
$query = mysqli_query($con, $sql);
if($query){
Header("Location: index.php");
}else{
}
?>
edit_user.php
<?php
include("connection.php");
$con = connection();
$id=$_POST["id"];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$sql="UPDATE users SET name='$name', lastname='$lastname', username='$username', password='$password',
email='$email' WHERE id='$id'";
$query = mysqli_query($con, $sql);
if($query){
Header("Location: index.php");
}else{
}
?>
update_user.php
<?php
include("connection.php");
$con=connection();
$id=$_GET['id'];
$sql="SELECT * FROM users WHERE id='$id'";
$query=mysqli_query($con, $sql);
$row=mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="css/style.css" rel="stylesheet">
<title>Editar usuarios</title>
</head>
<body>
<div class="users-form">
<form action="edit_user.php" method="POST">
<input type="hidden" name="id" value="<?= $row['id']?>">
<input type="text" name="name" placeholder="Nombre" value="<?= $row['name']?>">
<input type="text" name="lastname" placeholder="Apellidos" value="<?= $row['lastname']?>">
<input type="text" name="username" placeholder="Username" value="<?= $row['username']?>">
<input type="text" name="password" placeholder="Password" value="<?= $row['password']?>">
<input type="text" name="email" placeholder="Email" value="<?= $row['email']?>">
<input type="submit" value="Actualizar">
</form>
</div>
</body>
</html>