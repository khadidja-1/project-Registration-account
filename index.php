<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "AccountDB";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$loginMsgType = "";
$loginMsgText = "";
$regMsgType   = "";
$regMsgText   = "";

// ── HANDLE LOGIN ─────────────────────────────────────────────
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $result   = mysqli_query($conn, "SELECT * FROM Credentials WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['fname']    = $row['fname'];
            mysqli_close($conn);
            header("Location: questions2.php");
            exit();
        } else {
            $loginMsgType = "error";
            $loginMsgText = "Incorrect password.";
        }
    } else {
        $loginMsgType = "error";
        $loginMsgText = "Username not found.";
    }
}

// ── HANDLE REGISTRATION ──────────────────────────────────────
if (isset($_POST['register'])) {
    $fname     = mysqli_real_escape_string($conn, trim($_POST['fname']));
    $lname     = mysqli_real_escape_string($conn, trim($_POST['lname']));
    $address   = mysqli_real_escape_string($conn, trim($_POST['address']));
    $telephone = mysqli_real_escape_string($conn, trim($_POST['telephone']));
    $username  = mysqli_real_escape_string($conn, trim($_POST['reg_username']));
    $password  = password_hash($_POST['reg_password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT id FROM Credentials WHERE username = '$username'");

    if (mysqli_num_rows($check) > 0) {
        $regMsgType = "error";
        $regMsgText = "Username already taken.";
    } else {
        $sql = "INSERT INTO Credentials (fname, lname, address, telephone, username, password)
                VALUES ('$fname','$lname','$address','$telephone','$username','$password')";
        if (mysqli_query($conn, $sql)) {
            $regMsgType = "success";
            $regMsgText = "Account created! You can now log in.";
        } else {
            $regMsgType = "error";
            $regMsgText = "Error: " . mysqli_error($conn);
        }
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AccountDB – Login & Registration</title>
<style>
/* ═══ RESET ═══ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: #111;
}

/* ═══ CONTAINER ═══ */
.container {
    display: flex;
    width: 100%;
    max-width: 900px;
    border: 3px solid #444;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 0 30px rgba(0,0,0,0.8);
}

/* ═══ LOGIN PANEL (LEFT) ═══
   Background = key.jpg (clé rouge)
═══════════════════════════════ */
.login-panel {
    flex: 1;
    position: relative;
    overflow: hidden;
    min-height: 500px;
}

.login-bg {
    position: absolute;
    inset: 0;
    background-image: url('login.png');
    background-size: cover;
    background-position: center;
    background-color: #c0392b; /* fallback si image manque */
    background-image: url('login.png');
}

.login-overlay {
    position: absolute;
    inset: 0;
    background: rgba(150, 20, 10, 0.75);
}

.login-content {
    position: relative;
    z-index: 2;
    padding: 30px 25px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-title {
    font-size: 22px;
    font-weight: bold;
    color: #fff;
    margin-bottom: 20px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
}

/* ═══ REGISTER PANEL (RIGHT) ═══
   Background = sky.jpg (ciel étoilé)
═══════════════════════════════ */
.reg-panel {
    flex: 1;
    position: relative;
    overflow: hidden;
    min-height: 500px;
}

.reg-bg {
    position: absolute;
    inset: 0;
    background-image: url('back.jpeg');
    background-size: cover;
    background-position: center;
    background-color: #0a0a2a; /* fallback si image manque */
}

.reg-overlay {
    position: absolute;
    inset: 0;
    background: rgba(5, 5, 30, 0.80);
}

.reg-content {
    position: relative;
    z-index: 2;
    padding: 30px 25px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.reg-title {
    font-size: 20px;
    font-weight: bold;
    color: #fff;
    margin-bottom: 16px;
    text-align: center;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
}

/* ═══ FORM FIELDS ═══ */
.field {
    display: flex;
    flex-direction: column;
    gap: 3px;
    margin-bottom: 10px;
}

.field label {
    font-size: 11px;
    letter-spacing: 1px;
    color: #ddd;
    text-transform: uppercase;
    font-weight: bold;
}

.field input {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 2px;
    padding: 6px 8px;
    color: #fff;
    font-size: 12px;
    outline: none;
    width: 100%;
}

.field input::placeholder { color: rgba(255,255,255,0.5); }
.field input:focus { border-color: #fff; background: rgba(255,255,255,0.25); }

/* ═══ BUTTONS ═══ */
.btn-row {
    display: flex;
    gap: 8px;
    margin-top: 8px;
}

button {
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: uppercase;
    padding: 7px 18px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    transition: filter 0.15s;
}

button:hover  { filter: brightness(1.15); }
button:active { filter: brightness(0.9); }

.btn-login  { background: #c0392b; color: #fff; }
.btn-signup { background: #1a5276; color: #fff; }
.btn-ghost  { background: rgba(255,255,255,0.2); color: #fff; border: 1px solid rgba(255,255,255,0.5); }

/* ═══ MESSAGE ═══ */
.msg {
    font-size: 11px;
    padding: 5px 7px;
    border-radius: 3px;
    margin-bottom: 8px;
}
.success { background: rgba(39,174,96,0.3);  color: #aaffaa; border-left: 3px solid #27ae60; }
.error   { background: rgba(231,76,60,0.3);   color: #ffaaaa; border-left: 3px solid #e74c3c; }
</style>
</head>
<body>

<div class="container">

    <!-- ══════════════════════════
         LEFT : LOGIN PANEL
         Image background = key.jpg
    ══════════════════════════════ -->
    <div class="login-panel">
        <div class="login-bg"></div>
        <div class="login-overlay"></div>
        <div class="login-content">

            <div class="login-title">Login Form</div>

            <?php if (!empty($loginMsgText)): ?>
                <div class="msg <?= $loginMsgType ?>"><?= htmlspecialchars($loginMsgText) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <div class="field">
                    <label>User-Name</label>
                    <input type="text" name="username" placeholder="Enter username" required autocomplete="username">
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="btn-row">
                    <button type="submit" name="login" class="btn-login">Login</button>
                    <button type="reset" class="btn-ghost">Cancel</button>
                </div>
            </form>

        </div>
    </div>

    <!-- ══════════════════════════
         RIGHT : REGISTER PANEL
         Image background = back.jpeg
    ══════════════════════════════ -->
    <div class="reg-panel">
        <div class="reg-bg"></div>
        <div class="reg-overlay"></div>
        <div class="reg-content">

            <div class="reg-title">Registration Form</div>

            <?php if (!empty($regMsgText)): ?>
                <div class="msg <?= $regMsgType ?>"><?= htmlspecialchars($regMsgText) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <div class="field">
                    <label>First Name</label>
                    <input type="text" name="fname" placeholder="First name" required>
                </div>
                <div class="field">
                    <label>Last Name</label>
                    <input type="text" name="lname" placeholder="Last name" required>
                </div>
                <div class="field">
                    <label>Address</label>
                    <input type="text" name="address" placeholder="Street address" required>
                </div>
                <div class="field">
                    <label>Telephone</label>
                    <input type="tel" name="telephone" placeholder="+250 xxx xxx xxx" required>
                </div>
                <div class="field">
                    <label>User-Name</label>
                    <input type="text" name="reg_username" placeholder="Choose a username" required>
                </div>
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="reg_password" placeholder="••••••••" required>
                </div>
                <div class="btn-row">
                    <button type="submit" name="register" class="btn-signup">Signup</button>
                    <button type="reset" class="btn-ghost">Cancel</button>
                </div>
            </form>

        </div>
    </div>

</div>

</body>
</html>