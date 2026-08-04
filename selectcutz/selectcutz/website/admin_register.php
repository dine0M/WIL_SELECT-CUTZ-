<?php
include 'db.php'; $message='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']); $username=strtolower(trim($_POST['username'])); $pass=trim($_POST['password']);
    $check=$conn->prepare('SELECT AdminID FROM admins WHERE Username=?');
    $check->bind_param('s',$username); $check->execute(); $check->store_result();
    if($check->num_rows>0){$message='<div class="alert error">Admin username already exists.</div>';}
    else{
        $role='Administrator';
        $s=$conn->prepare('INSERT INTO admins(FullName,Username,Password,Role) VALUES(?,?,?,?)');
        $s->bind_param('ssss',$name,$username,$pass,$role);
        $message=$s->execute()?'<div class="alert">Admin account created. You can now login as admin.</div>':'<div class="alert error">Admin registration failed.</div>';
    }
}
?><!DOCTYPE html><html><head><title>Admin Register</title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="center"><div class="auth"><h2 class="gold">Create Admin Account</h2><?php echo $message; ?><form method="POST"><label>Full Name</label><input name="name" required><label>Admin Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button class="btn" type="submit">Create Admin</button></form><p><a class="gold" href="login.php">Go to Login</a></p></div></main></body></html>
