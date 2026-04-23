<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OUTR Exam Page</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#ececec;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:20px;
}

.container{
    width:520px;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* ===== FIXED BANNER ===== */
.banner{
    height:120px;
    background-image: linear-gradient(rgba(0,0,0,0.15), rgba(0,0,0,0.15)), url('assets/images/outr_bg.jpg');
    background-size:cover;
    background-position:center 60%; /* THIS FIXES IMAGE VISIBILITY */
    background-repeat:no-repeat;
    position:relative;
}

.banner h2{
    position:absolute;
    top:8px;
    left:15px;
    right:15px;
    text-align:center;
    color:#fff;
    background:rgba(0,0,0,0.35);
    padding:6px;
    border-radius:6px;
    font-size:14px;
    font-weight:bold;
}

/* ===== LOGO ===== */
.logo{
    text-align:center;
    padding:15px;
}

.logo img{
    width:120px;
    height:120px;
    object-fit:contain;
}

.logo h3{
    margin-top:10px;
    font-size:20px;
    font-weight:bold;
}

/* ===== TABS ===== */
.tabs{
    display:flex;
    border-top:2px solid #7b7eff;
}

.tabs button{
    flex:1;
    padding:12px;
    border:none;
    background:#fff;
    font-weight:bold;
    cursor:pointer;
}

.tabs button.active{
    background:#2d7dd2;
    color:#fff;
}

/* ===== FORM ===== */
.panel-area{
    padding:20px;
}

.panel{ display:none; }
.panel.active{ display:block; }

.form-group{
    margin-bottom:15px;
}

.form-group label{
    font-size:12px;
    font-weight:bold;
    color:#555;
}

.form-group input{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
    margin-top:5px;
}

.row-links{
    display:flex;
    justify-content:space-between;
    font-size:13px;
    margin-bottom:10px;
}

.row-links a{
    text-decoration:none;
    color:#5a67f2;
}

.login-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:linear-gradient(90deg,#6d6dff,#5a67f2);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.footer{
    text-align:center;
    font-size:12px;
    margin-top:15px;
    color:#555;
}
</style>

</head>

<body>

<div class="container">

    <!-- ===== BANNER ===== -->
    <div class="banner">
        <h2>ODISHA UNIVERSITY OF TECHNOLOGY AND RESEARCH</h2>
    </div>

    <!-- ===== LOGO ===== -->
    <div class="logo">
        <img src="assets/images/outr_logo.png" alt="OUTR Logo">
        <h3>OUTR EXAM PAGE</h3>
    </div>

    <!-- ===== TABS ===== -->
    <div class="tabs">
        <button class="active" onclick="showTab('student',this)">STUDENT</button>
        <button onclick="showTab('advisor',this)">Advisor</button>
        <button onclick="showTab('admin',this)">Admin</button>
    </div>

    <!-- ===== FORMS ===== -->
    <div class="panel-area">

        <!-- STUDENT -->
        <div class="panel active" id="student">
            <form action="student/login.php" method="POST">
                <div class="form-group">
                    <label>Registration Number</label>
                    <input type="text" name="reg_no" placeholder="Enter Reg No" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="row-links">
                    <span></span>
                    <a href="#">Forgot Password?</a>
                </div>

                <div class="row-links">
                    <span></span>
                    <a href="student/register.php">Register Account</a>
                </div>

                <button class="login-btn">Login as Student</button>
            </form>
        </div>

        <!-- ADVISOR -->
        <div class="panel" id="advisor">
            <form action="advisor/login.php" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="row-links">
                    <span></span>
                    <a href="#">Forgot Password?</a>
                </div>

                <button class="login-btn">Login as Advisor</button>
            </form>
        </div>

        <!-- ADMIN -->
        <div class="panel" id="admin">
            <form action="admin/login.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="row-links">
                    <span></span>
                    <a href="#">Forgot Password?</a>
                </div>

                <button class="login-btn">Login as Admin</button>
            </form>
        </div>

        <div class="footer">
            Online Examination Registration System Portal
        </div>

    </div>

</div>

<!-- ===== SCRIPT ===== -->
<script>
function showTab(id,btn){
    let panels=document.querySelectorAll('.panel');
    let buttons=document.querySelectorAll('.tabs button');

    panels.forEach(p=>p.classList.remove('active'));
    buttons.forEach(b=>b.classList.remove('active'));

    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}
</script>

</body>
</html>