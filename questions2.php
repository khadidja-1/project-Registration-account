<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "MarksDB";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$msgType = "";
$msgText = "";
$records = [];

if (isset($_POST['save'])) {
    $student = mysqli_real_escape_string($conn, trim($_POST['student_name']));
    $roll    = mysqli_real_escape_string($conn, trim($_POST['roll_number']));
    $dept    = mysqli_real_escape_string($conn, trim($_POST['department']));
    $cat1    = floatval($_POST['cat1']);
    $cat2    = floatval($_POST['cat2']);
    $fat     = floatval($_POST['fat']);
    $total   = $cat1 + $cat2 + $fat;
    $average = round($total / 3, 2);

    $sql = "INSERT INTO RecordsTB (student_name, roll_number, department, cat1, cat2, fat, total, average)
            VALUES ('$student','$roll','$dept',$cat1,$cat2,$fat,$total,$average)";

    if (mysqli_query($conn, $sql)) { $msgType = "success"; $msgText = "Record saved successfully."; }
    else                           { $msgType = "error";   $msgText = "Error: " . mysqli_error($conn); }
}

if (isset($_POST['retrieve'])) {
    $result = mysqli_query($conn, "SELECT * FROM RecordsTB ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($result)) $records[] = $row;
    if (empty($records)) { $msgType = "error"; $msgText = "No records found."; }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Results – MarksDB</title>
<style>
/* ═══ RESET ═══ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: Arial, sans-serif;
    font-size: 12px;
    background: #b0c4d8;
    color: #000;
}

/* ═══ NAV ═══ */
nav {
    background: #000000;
    display: flex;
    align-items: center;
    padding: 0 15px;
    height: 55px;
    border-bottom: 1px solid #333;
}

.nav-logo {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 20px;
    flex-shrink: 0;
    border: 2px solid #fff;
}

.nav-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.nav-links {
    display: flex;
    list-style: none;
    height: 100%;
}

.nav-links li a {
    display: flex;
    align-items: center;
    height: 100%;
    padding: 0 25px;
    color: #ffffff;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-bottom: 3px solid transparent;
    transition: color 0.2s, border-color 0.2s;
}

.nav-links li a.active {
    color: #00bcd4;
    border-bottom-color: #00bcd4;
}

.nav-links li a:hover {
    color: #00bcd4;
    border-bottom-color: #00bcd4;
}

/* ═══ BANNER ═══ */
.banner {
    width: 100%;
    height: 80px;
    overflow: hidden;
}

.banner img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    object-position: center;
    display: block;
}

/* ═══ MAIN : 4 COLUMNS ═══ */
.main {
    display: grid;
    grid-template-columns: 160px 1fr 1fr 190px;
    gap: 6px;
    padding: 6px;
    max-width: 1300px;
    margin: 0 auto;
}

/* ═══ PANEL BASE ═══ */
.panel {
    background: #d0e4f4;
    border: 1px solid #7aaac8;
    border-radius: 2px;
    overflow: hidden;
}

.panel-header {
    padding: 5px 8px;
    font-weight: bold;
    font-size: 11px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #fff;
}

.panel-header.blue { background: #1a4a9a; }
.panel-header.teal { background: #007b7b; }

.panel-body { padding: 8px; }

/* ═══ COL 1 : Teacher image ═══ */
.col-teacher {
    display: flex;
    flex-direction: column;
}

.col-teacher img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    min-height: 350px;
}

/* ═══ COL 2 : TMS Info ═══ */
.sub-header {
    background: #1a4a9a;
    color: #fff;
    padding: 4px 8px;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin: 5px -8px 5px;
}

.info-text {
    font-size: 11px;
    color: #1a2a3a;
    line-height: 1.6;
    margin-bottom: 5px;
}

.info-list {
    padding-left: 14px;
    font-size: 11px;
    color: #1a2a3a;
    line-height: 1.9;
}

/* ═══ COL 3 : Marks Form ═══ */
.field {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 5px;
}

.field label {
    font-size: 9px;
    letter-spacing: 1px;
    color: #336;
    text-transform: uppercase;
    font-weight: bold;
}

.field input {
    background: #fff;
    border: 1px solid #7aaac8;
    border-radius: 1px;
    padding: 4px 6px;
    font-size: 11px;
    outline: none;
    width: 100%;
}

.field input:focus { border-color: #1a4a9a; }

input[readonly] {
    background: #e8f4e8;
    color: #006600;
    font-weight: bold;
}

.btn-row {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
    margin: 5px 0;
}

button {
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 5px 10px;
    border: none;
    border-radius: 2px;
    cursor: pointer;
    transition: filter 0.15s;
}

button:hover  { filter: brightness(1.1); }
button:active { filter: brightness(0.9); }

.btn-gold   { background: #f4c430; color: #000; }
.btn-purple { background: #7b1fa2; color: #fff; }
.btn-red    { background: #e53935; color: #fff; }
.btn-green  { background: #2e7d32; color: #fff; }
.btn-blue   { background: #0277bd; color: #fff; }
.btn-gray   { background: #546e7a; color: #fff; }

.result-row { display: flex; gap: 6px; margin: 4px 0; }
.result-row .field { flex: 1; }

/* ═══ MESSAGE ═══ */
.msg {
    font-size: 10px;
    padding: 4px 6px;
    border-radius: 2px;
    margin-bottom: 6px;
}
.success { background: #c8e6c9; color: #1b5e20; border-left: 3px solid #2e7d32; }
.error   { background: #ffcdd2; color: #b71c1c; border-left: 3px solid #c62828; }

/* ═══ COL 4 : CORE FEATURE image ═══ */
.col-core {
    display: flex;
    flex-direction: column;
}

.col-core img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    min-height: 350px;
}

/* ═══ RECORDS TABLE ═══ */
.table-wrap {
    max-width: 1300px;
    margin: 0 auto 16px;
    padding: 0 6px;
}

table { width: 100%; border-collapse: collapse; font-size: 11px; }

th {
    background: #1a4a9a; color: #fff;
    padding: 5px 8px; text-align: left;
    text-transform: uppercase; font-size: 10px;
}

td { padding: 4px 8px; border-bottom: 1px solid #7aaac8; background: #e8f4f8; }
tr:hover td { background: #d0e8f4; }
.td-total   { color: #006600; font-weight: bold; }
.td-average { color: #004499; }
</style>
</head>
<body>

<!-- ═══════════ NAV ═══════════ -->
<nav>
    <div class="nav-auca">
        <img src="auca.jpeg" alt="auca">
    </div>
    <ul class="nav-links">
        <li><a href="#">Home</a></li>
        <li><a href="#">Application</a></li>
        <li><a href="#" class="active">Students</a></li>
        <li><a href="#">Marks</a></li>
        <li><a href="#">Academics</a></li>
    </ul>
</nav>

<!-- ═══════════ BANNER ═══════════ -->
<div class="banner">
    <img src="results.jpeg" alt="Results">
</div>

<!-- ═══════════ MAIN : 4 COLUMNS ═══════════ -->
<div class="main">

    <!-- ── COL 1 : Teacher image ── -->
    <div class="panel col-teacher">
        <img src="teacher.jpeg" alt="teacher">
    </div>

    <!-- ── COL 2 : TMS Info ── -->
    <div class="panel">
        <div class="panel-header blue">Teacher Management System – TMS</div>
        <div class="panel-body">

            <p class="info-text">
                TMS provides an integrated solution for managing teacher data,
                promoting transparency, and enabling evidence-based decision making.
            </p>

            <div class="sub-header">Transforming Teacher Management in Rwanda</div>
            <p class="info-text">
                Rwanda's trusted platform for efficient teacher management,
                centralising recruitment, deployment, and career support to
                strengthen education nationwide.
            </p>

            <div class="sub-header">Comprehensive Teacher Management:</div>
            <ul class="info-list">
                <li>Post Distribution</li>
                <li>Post Management</li>
                <li>Teacher Transfers</li>
                <li>Maternity Leave</li>
                <li>Scholarship Management</li>
                <li>Continuing Professional Development</li>
            </ul>

        </div>
    </div>

    <!-- ── COL 3 : Marks Form ── -->
    <div class="panel">
        <div class="panel-header teal">Calculate Students Marks</div>
        <div class="panel-body">

            <?php if (!empty($msgText)): ?>
                <div class="msg <?= $msgType ?>"><?= htmlspecialchars($msgText) ?></div>
            <?php endif; ?>

            <form method="POST" action="questions2.php" id="marksForm">

                <div class="field">
                    <label>Student Name</label>
                    <input type="text" name="student_name" id="student_name" placeholder="Full name">
                </div>
                <div class="field">
                    <label>Roll Number</label>
                    <input type="text" name="roll_number" id="roll_number" placeholder="e.g. RW2024001">
                </div>
                <div class="field">
                    <label>Department</label>
                    <input type="text" name="department" id="department" placeholder="e.g. Computer Science">
                </div>
                <div class="field">
                    <label>CAT1 Marks / 30</label>
                    <input type="number" name="cat1" id="cat1" placeholder="0" min="0" max="30" step="0.5">
                </div>
                <div class="field">
                    <label>CAT2 Marks / 30</label>
                    <input type="number" name="cat2" id="cat2" placeholder="0" min="0" max="30" step="0.5">
                </div>
                <div class="field">
                    <label>FAT Marks / 40</label>
                    <input type="number" name="fat" id="fat" placeholder="0" min="0" max="40" step="0.5">
                </div>

                <div class="btn-row">
                    <button type="button" class="btn-gold"   onclick="calcTotal()">Total Marks</button>
                    <button type="button" class="btn-purple" onclick="calcAverage()">Average</button>
                    <button type="button" class="btn-red"    onclick="deleteFields()">Delete</button>
                </div>

                <div class="result-row">
                    <div class="field">
                        <label>Total</label>
                        <input type="number" id="total_display" name="total_display" readonly placeholder="0">
                    </div>
                    <div class="field">
                        <label>Average</label>
                        <input type="number" id="avg_display" name="avg_display" readonly placeholder="0.00">
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" name="save"     class="btn-green">Save in DB</button>
                    <button type="submit" name="retrieve" class="btn-blue">Retrieve from DB</button>
                    <button type="button" class="btn-gray" onclick="window.print()">Print</button>
                </div>

            </form>
        </div>
    </div>

    <!-- ── COL 4 : CORE FEATURE image ── -->
    <div class="panel col-core">
        <img src="school.jpeg" alt="school">
    </div>

</div><!-- /.main -->

<!-- ═══════════ RECORDS TABLE ═══════════ -->
<?php if (!empty($records)): ?>
<div class="table-wrap">
    <div class="panel">
        <div class="panel-header teal">All Records – MarksDB · RecordsTB</div>
        <div class="panel-body" style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Roll No.</th>
                        <th>Department</th>
                        <th>CAT1</th>
                        <th>CAT2</th>
                        <th>FAT</th>
                        <th>Total</th>
                        <th>Average</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['roll_number'])  ?></td>
                        <td><?= htmlspecialchars($row['department'])   ?></td>
                        <td><?= $row['cat1'] ?></td>
                        <td><?= $row['cat2'] ?></td>
                        <td><?= $row['fat']  ?></td>
                        <td class="td-total"><?= $row['total']   ?></td>
                        <td class="td-average"><?= $row['average'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════ JAVASCRIPT ═══════════ -->
<script>
    function calcTotal() {
        const cat1 = parseFloat(document.getElementById('cat1').value) || 0;
        const cat2 = parseFloat(document.getElementById('cat2').value) || 0;
        const fat  = parseFloat(document.getElementById('fat').value)  || 0;
        document.getElementById('total_display').value = cat1 + cat2 + fat;
    }

    function calcAverage() {
        calcTotal();
        const total = parseFloat(document.getElementById('total_display').value) || 0;
        document.getElementById('avg_display').value = (total / 3).toFixed(2);
    }

    function deleteFields() {
        ['student_name','roll_number','department','cat1','cat2','fat','total_display','avg_display']
            .forEach(id => document.getElementById(id).value = '');
    }
</script>

</body>
</html>