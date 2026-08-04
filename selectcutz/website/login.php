<?php
session_start();
include 'db.php';

$message = '';

if($_SERVER['REQUEST_METHOD']=='POST'){

    $username = strtolower(trim($_POST['username']));
    $pass = trim($_POST['password']);
    $type = $_POST['type'];

    if($type == 'admin'){
        $s = $conn->prepare('SELECT AdminID, FullName FROM admins WHERE LOWER(Username)=? AND Password=?');
        $s->bind_param('ss', $username, $pass);
    } else {
        $s = $conn->prepare('SELECT CustomerID, FullName FROM customers WHERE LOWER(Email)=? AND Password=?');
        $s->bind_param('ss', $username, $pass);
    }

    $s->execute();
    $r = $s->get_result();

    if($row = $r->fetch_assoc()){
        if($type == 'admin'){
            $_SESSION['admin_id'] = $row['AdminID'];
            $_SESSION['admin_name'] = $row['FullName'];
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $_SESSION['customer_id'] = $row['CustomerID'];
            $_SESSION['customer_name'] = $row['FullName'];
            header('Location: customer_dashboard.php');
            exit;
        }
    } else {
        $message = '<div class="alert error">Invalid login. Please check the account type, email/username, and password.</div>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | SELECT CUTZ</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<main class="login-bg">

    <div class="auth">

        <h2 class="gold">Login</h2>

        <?php echo $message; ?>

        <form method="POST">

            <label>Account Type</label>

            <select name="type">
                <option value="customer">Customer</option>
                <option value="admin">Admin</option>
            </select>

            <label>Email / Admin Username</label>
            <input name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit">Login</button>

        </form>

        <p>
            New customer?
            <a class="gold" href="register.php">Register here</a>
        </p>

    </div>

</main>

<?php include 'footer.php'; ?>

</body>
</html>