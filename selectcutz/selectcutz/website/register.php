<?php
include 'db.php';

$message = '';

if($_SERVER['REQUEST_METHOD']=='POST'){

    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $phone = trim($_POST['phone']);
    $pass = trim($_POST['password']);

    $check = $conn->prepare('SELECT CustomerID FROM customers WHERE Email=?');
    $check->bind_param('s', $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        $message = '<div class="alert error">Email already registered. Please login.</div>';
    } else {
        $s = $conn->prepare('INSERT INTO customers(FullName,Email,PhoneNumber,Password) VALUES(?,?,?,?)');
        $s->bind_param('ssss', $name, $email, $phone, $pass);

        if($s->execute()){
            $message = '<div class="alert">Account created successfully. You can now login using the same email and password.</div>';
        } else {
            $message = '<div class="alert error">Registration failed. Please try again.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | SELECT CUTZ</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include 'header.php'; ?>

<div class="register-bg" style="background:linear-gradient(rgba(0,0,0,0.75),rgba(0,0,0,0.75)), url('assets/uploads/1779904200_logo.jpg'); background-size:cover; background-position:center; background-repeat:no-repeat; min-height:100vh;">

    <main class="center">

        <div class="auth">

            <h2 class="gold">Create Customer Account</h2>

            <?php echo $message; ?>

            <form method="POST">

                <label>Full Name</label>
                <input name="name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Phone Number</label>
                <input name="phone" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <button class="btn" type="submit">Register</button>

            </form>

            <p>
                Already have an account?
                <a class="gold" href="login.php">Login here</a>
            </p>

        </div>

    </main>

</div>

<?php include 'footer.php'; ?>

</body>
</html>