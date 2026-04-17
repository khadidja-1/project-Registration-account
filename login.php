<?php
session_start();

// ── DATABASE CONNECTION ──────────────────────────────────────
$host = "localhost";
$user = "root";
$pass = "";
$db   = "AccountDB";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ── HANDLE FORM SUBMISSION ───────────────────────────────────
$msgType = "";
$msgText = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $sql    = "SELECT * FROM Credentials WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            // Login successful → save session and redirect
            $_SESSION['username'] = $row['username'];
            $_SESSION['fname']    = $row['fname'];

            mysqli_close($conn);
            header("Location: question2.php");
            exit();
        } else {
            $msgType = "error";
            $msgText = "Incorrect password. Please try again.";
        }
    } else {
        $msgType = "error";
        $msgText = "Username not found.";
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – AccountDB</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">

    <style>
        /* ════════ RESET & VARIABLES ════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy   : #0d0d0d;
            --red    : #e74c3c;
            --green  : #27ae60;
            --text   : #e0e6ef;
            --muted  : #7a8599;
            --border : #2a2f38;
            --input  : #1a1f2b;
        }

        /* ════════ BODY ════════ */
        body {
            min-height: 100vh;
            background: var(--navy);
            font-family: 'Share Tech Mono', monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background-image:
                radial-gradient(ellipse 80% 60% at 20% 20%, rgba(192,57,43,0.08) 0%, transparent 60%),
                repeating-linear-gradient(0deg,  transparent, transparent 39px, rgba(255,255,255,0.02) 40px),
                repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(255,255,255,0.02) 40px);
        }

        /* ════════ CARD ════════ */
        .card {
            background: linear-gradient(160deg, #1a0a08 0%, #200e0a 60%, #2a1008 100%);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 0 40px rgba(192,57,43,0.15);
        }

        /* ════════ BADGE ════════ */
        .badge {
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            color: var(--green);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.8rem;
        }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--green);
            border-radius: 50%;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* ════════ TITLE ════════ */
        h2 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #ff6b5b;
            margin-bottom: 1.5rem;
        }

        /* ════════ FORM FIELDS ════════ */
        .field {
            display: flex;
            flex-direction: column;
            gap: 0.28rem;
            margin-bottom: 1rem;
        }

        label {
            font-size: 0.6rem;
            letter-spacing: 0.2em;
            color: var(--muted);
            text-transform: uppercase;
        }

        input {
            background: var(--input);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 0.5rem 0.7rem;
            color: var(--text);
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.82rem;
            outline: none;
            width: 100%;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 2px rgba(231,76,60,0.15);
        }

        /* ════════ BUTTONS ════════ */
        .btn-row {
            display: flex;
            gap: 0.6rem;
            margin-top: 1rem;
        }

        button {
            font-family: 'Rajdhani', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.55rem 1.4rem;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            transition: filter 0.15s, transform 0.1s;
        }

        button:active { transform: scale(0.97); }
        button:hover  { filter: brightness(1.15); }

        .btn-red   { background: var(--red); color: #fff; box-shadow: 0 2px 12px rgba(231,76,60,0.4); }
        .btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); border-color: var(--text); }

        /* ════════ MESSAGE ════════ */
        .msg {
            font-size: 0.7rem;
            padding: 0.4rem 0.6rem;
            border-radius: 2px;
            margin-bottom: 0.9rem;
        }

        .success { background: rgba(39,174,96,0.15); color: #66bb6a; border-left: 2px solid var(--green); }
        .error   { background: rgba(231,76,60,0.15);  color: #ef9a9a; border-left: 2px solid var(--red);   }

        /* ════════ FOOTER LINK ════════ */
        .footer-link {
            text-align: center;
            margin-top: 1.2rem;
            font-size: 0.7rem;
            color: var(--muted);
        }

        .footer-link a { color: #ff6b5b; text-decoration: none; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">

    <div class="badge">AccountDB · Credentials · Connected</div>

    <h2>Login Form</h2>

    <!-- PHP Message -->
    <?php if ($msgText): ?>
        <div class="msg <?= $msgType ?>">
            <?= htmlspecialchars($msgText) ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" action="login.php">

        <div class="field">
            <label>User-Name</label>
            <input type="text" name="username" placeholder="Enter username" required autocomplete="username">
        </div>

        <div class="field">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
        </div>

        <div class="btn-row">
            <button type="submit" class="btn-red">Login</button>
            <button type="reset"  class="btn-ghost">Cancel</button>
        </div>

    </form>

    <div class="footer-link">
        No account yet? <a href="register.php">Sign up here</a>
    </div>

</div>

</body>
</html>