<?php
// student_registration.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <!-- COMMON STYLES -->
    <link rel="stylesheet" href="css/admin_style.css">

    <style>
        *{
            box-sizing:border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body{
            margin:0;
            background:linear-gradient(135deg,#e8f1ff,#ffffff);
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        /* MAIN CONTENT AREA */
        main{
            margin-top:100px;
            margin-right:300px;
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px 0;
        }

        /* FORM CARD */
        .student-container{
            width:700px;
            background:#fff;
            padding:40px;
            border-radius:14px;
            box-shadow:0 12px 28px rgba(0,0,0,.12);
        }

        h2{
            text-align:center;
            color:#1f4ed8;
            margin-bottom:30px;
        }

        .row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px 25px;
            margin-bottom:18px;
        }

        .row.full{
            grid-template-columns:1fr;
        }

        label{
            font-weight:600;
            font-size:14px;
            margin-bottom:6px;
            display:block;
        }

        input,select,textarea{
            width:100%;
            padding:11px 12px;
            border-radius:8px;
            border:1px solid #d6dcff;
            font-size:14px;
        }

        textarea{
            height:80px;
            resize:none;
        }

        button{
            width:100%;
            background:#1f4ed8;
            color:#fff;
            border:none;
            padding:13px;
            border-radius:10px;
            font-size:16px;
            cursor:pointer;
            margin-top:10px;
        }

        button:hover{
            background:#163aa9;
        }

        @media(max-width:768px){
            .container{
                width:92%;
                padding:30px;
            }

            .row{
                grid-template-columns:1fr;
            }
        }
        
    </style>
</head>

<body>
<?php include "sidebar.php"; ?>
<!-- ✅ HEADER -->
<?php include "header.php"; ?>

<div class="main">
<!-- ✅ MAIN CONTENT -->
<main>
    <div class="student-container">
        <h2>Student Registration Form</h2>

        <form method="POST" action="register.php">

            <div class="row">
                <div>
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div>
                    <label>Father's Name</label>
                    <input type="text" name="father_name" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="tel" name="phone" pattern="[0-9]{10}" maxlength="10" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Whatsapp</label>
                    <input type="tel" name="whatsapp" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div>
                    <label>Date of Birth</label>
                    <input type="date" id="dob" name="dob">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Age</label>
                    <input id="age" name="age" readonly>
                </div>
                <div>
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Degree</label>
                    <select name="degree">
                        <option value="">Select</option>
                        <option>BSc</option>
                        <option>BCA</option>
                        <option>B.Tech</option>
                        <option>B.E</option>
                        <option>MSc</option>
                        <option>MBA</option>
                    </select>
                </div>
                <div>
                    <label>Course</label>
                    <select name="course">
                        <option value="">Select</option>
                        <option>TNPSC Group 4</option>
                    </select>
                </div>
            </div>

            <div class="row full">
                <div>
                    <label>Address</label>
                    <textarea name="address"></textarea>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Aadhar No</label>
                    <input type="text" name="aadhar">
                </div>
                <div>
                    <label>Community</label>
                    <select name="community">
                        <option value="">Select</option>
                        <option>OC</option>
                        <option>BC</option>
                        <option>MBC</option>
                        <option>SC/ST</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Caste</label>
                    <input type="text" name="caste">
                </div>
                <div>
                    <label>Religion</label>
                    <input type="text" name="religion">
                </div>
                <div>
                    <label>Nationality</label>
                    <input type="text" name="nationality" value="Indian">
                </div>
            </div>

            <button type="submit">Register</button>

        </form>
    </div>
</main>


<script>
document.getElementById("dob").addEventListener("change", function () {
    const dob = new Date(this.value);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    document.getElementById("age").value = age;
});
</script>
</div>
<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>