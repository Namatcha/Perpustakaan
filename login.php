<?php
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"SELECT * FROM users 
        WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['id']=$data['id'];
        $_SESSION['role']=$data['role'];

        if($data['role']=='admin'){
            header("Location: dashboard_admin.php");
        }else{
            header("Location: dashboard_siswa.php");
        }
        exit();
    }
}
?>

<h2>Login</h2>
<form method="POST">
Username: <input type="text" name="username"><br>
Password: <input type="password" name="password"><br>
<button name="login">Login</button>
</form>

<br>
<a href="register.php">Register sebagai Siswa</a>