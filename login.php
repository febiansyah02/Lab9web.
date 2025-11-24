<?php include __DIR__ . "/../../views/header.php"; ?>

<h2>Login</h2>

<?php
if (isset($_POST['submit'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    if ($u === "admin" && $p === "admin123") {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $u;
        header("Location: /lab9_php_modular/project/index.php?page=dashboard");
        exit;
    } else {
        echo "<p class='error'>Login gagal!</p>";
    }
}
?>

<form method="POST">
    <label>Username</label>
    <input type="text" name="username">

    <label>Password</label>
    <input type="password" name="password">

    <button name="submit">Login</button>
</form>

<?php include __DIR__ . "/../../views/footer.php"; ?>
