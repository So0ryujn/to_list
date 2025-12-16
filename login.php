<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    background: #f5f5f5;
}

/* ===== Layout Center ===== */
.wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* ===== Login Box ===== */
.login-box {
    width: 100%;
    max-width: 380px;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

.login-box h3 {
    text-align: center;
    margin-bottom: 25px;
}

/* ===== Form ===== */
label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
}

input {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 18px;
    font-size: 14px;
}

/* ===== Button ===== */
button {
    width: 100%;
    padding: 10px;
    background: #0d6efd;
    border: none;
    color: #fff;
    font-size: 15px;
    border-radius: 6px;
    cursor: pointer;
    margin-bottom: 15px;
}

button:hover {
    background: #0b5ed7;
}

/* ===== Text & Link ===== */
.text-center {
    text-align: center;
}

.text-center a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: bold;
}

.text-center a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="wrapper">
    <div class="login-box">
        <h3>Login</h3>

        <form action="proses_login.php" method="post">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>

            <p class="text-center">
                Belum punya akun?
                <a href="register.php">Register Disini</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>
