<?php
session_start();
require "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Student</title>
<link rel="stylesheet" href="css/admin_style.css">

<style>
/* RESET & BASE */
* {
    box-sizing: border-box;
    font-family: Segoe UI, sans-serif;
    margin: 0;
    padding: 0;
}
body, html {
    margin: 0;
    padding: 0;
    height: 100%;
}

/* Sidebar fixed */
.sidebar {
    width: 500px;
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    background: #f5f5f5;
}

/* Wrapper for the main form */
.page-wrapper {
    margin-bottom:100px;
    margin-left: 500px; /* same as sidebar width */
    display: flex;
    justify-content: center; /* center horizontally */
    padding: 20px;
}
/* Form container */
.admin-container {
    width: 750px;
    max-width: 100%;
    background: #fff;
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 12px 28px rgba(0,0,0,.12);
    margin-left: 300px; /* or use margin-left: 20px; to shift right */
    margin-right: 0;
    padding-top: 20px; /* adjust as needed */
    padding-left: 25px;
}
/* HEADING */
h2 {
    text-align: center;
    color: #1f4ed8;
    margin-bottom: 30px;
}

/* FORM GRID */
.row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 25px;
    margin-bottom: 18px;
}

.row.full {
    grid-template-columns: 1fr;
}

/* LABELS */
label {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 6px;
    display: block;
}

/* INPUTS */
input, select, textarea {
    width: 100%;
    padding: 11px 12px;
    border-radius: 8px;
    border: 1px solid #d6dcff;
    font-size: 14px;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #1f4ed8;
    box-shadow: 0 0 0 2px rgba(31,78,216,0.1);
}

textarea {
    height: 80px;
    resize: none;
}

/* BUTTONS */
button {
    width: 100%;
    background: #1f4ed8;
    color: #fff;
    border: none;
    padding: 13px;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
}
.footer{
    position: bottom;
}
button:hover {
    background: #163aa9;
}

.fetch-btn {
    background: #2b6cff;
    margin-bottom: 15px;
}
.main-content{
    margin-top:100px;
}
.fetch-btn:hover {
    background: #1f4ed8;
}

/* RESPONSIVE */
@media screen and (max-width: 1024px) {
    .sidebar {
        position: relative;
        width: 100%;
    }

    .main-content {
        margin-left: 0;
        padding: 20px 15px;
    }
}

@media screen and (max-width: 768px) {
    .row {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<?php include "header.php"; ?>

<!-- SIDEBAR -->
<?php include "sidebar.php"; ?>

<!-- MAIN CONTENT -->
<div class="page-wrapper">

    <div class="main-content">
        <div class="admin-container">
            <h2>Update Student Details</h2>

            <form method="post" action="update.php" id="updateForm">

                <div class="row full">
                    <div>
                        <label>Enter Aadhar No</label>
                        <input type="text" id="aadhar" name="aadhar" required>
                    </div>
                </div>

                <button type="button" class="fetch-btn" onclick="fetchData()">Fetch Details</button>

                <div class="row">
                    <div>
                        <label>Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div>
                        <label>Father's Name</label>
                        <input type="text" id="father_name" name="father_name" required>
                    </div>
                </div>

                <div class="row">
                    <div>
                        <label>Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div>
                        <label>Phone</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>
                </div>

                <div class="row">
                    <div>
                        <label>Whatsapp</label>
                        <input type="text" id="whatsapp" name="whatsapp">
                    </div>
                    <div>
                        <label>DOB</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                </div>

                <div class="row">
                    <div>
                        <label>Age</label>
                        <input type="number" id="age" name="age" required>
                    </div>
                    <div>
                        <label>Gender</label>
                        <select id="gender" name="gender" required>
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
                        <select id="degree" name="degree" required>
                            <option value="">Select</option>
                            <option>BSc</option>
                            <option>BCA</option>
                            <option>B.Tech</option>
                            <option>B.E</option>
                            <option>MSc</option>
                            <option>MBA</option>
                            <option>M.Tech</option>
                        </select>
                    </div>
                    <div>
                        <label>Course</label>
                        <select id="course" name="course" required>
                            <option value="">Select</option>
                            <option>Group 4</option>
                        </select>
                    </div>
                </div>

                <div class="row full">
                    <div>
                        <label>Address</label>
                        <textarea id="address" name="address" required></textarea>
                    </div>
                </div>

                <button type="submit">Update Details</button>

            </form>
        </div>
    </div>

</div>

<script>
function fetchData(){
    let aadhar = document.getElementById("aadhar").value.trim();

    if(aadhar===""){
        alert("Enter Aadhar No");
        return;
    }

    fetch("fetch.php?aadhar=" + encodeURIComponent(aadhar))
    .then(res => res.json())
    .then(data => {

        if(data.status==="success"){
            document.getElementById("name").value = data.name;
            document.getElementById("father_name").value = data.father_name;
            document.getElementById("email").value = data.email;
            document.getElementById("phone").value = data.phone;
            document.getElementById("whatsapp").value = data.whatsapp;
            document.getElementById("dob").value = data.dob;
            document.getElementById("age").value = data.age;
            document.getElementById("gender").value = data.gender;
            document.getElementById("degree").value = data.degree;
            document.getElementById("course").value = data.course;
            document.getElementById("address").value = data.address;
        } 
        else{
            alert("No Record Found");
        }

    })
    .catch(error=>{
        console.error(error);
        alert("Error fetching data");
    });
}
</script>

<script src="clean-url.js"></script>
<?php include "footer.php"; ?>
</body>
</html>