```php
<?php
session_start();
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Registrations</title>
<link rel="stylesheet" href="css/admin_style.css">

<style>

/* ===== GLOBAL ===== */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',Tahoma,sans-serif;
}

body{
display:flex;
flex-direction:column;
min-height:100vh;
background:#eef5ff;
}

/* ===== WRAPPER ===== */
.wrapper{
display:flex;
flex:1;
}

/* ===== SIDEBAR ===== */
.sidebar-container{
width:220px;
}

/* ===== MAIN CONTENT ===== */
.main-content{
flex:1;
padding:150px 30px 60px 30px;
display:flex;
justify-content:center;
align-items:flex-start;
}

/* ===== CARD ===== */
.main-container{
background:#fff;
padding:30px;
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,0.1);
width:100%;
max-width:900px;
}

/* ===== HEADINGS ===== */
h2{
color:#1b3c73;
margin-bottom:25px;
text-align:center;
}

/* ===== SEARCH ===== */
#searchInput{
padding:12px 15px;
width:100%;
max-width:400px;
margin-bottom:20px;
border-radius:6px;
border:1px solid #ccc;
font-size:15px;
display:block;
margin-left:auto;
margin-right:auto;
}

/* ===== TABLE ===== */
table{
width:100%;
border-collapse:collapse;
font-size:15px;
margin-top:15px;
}

th, td{
padding:12px 15px;
border-bottom:1px solid #e0e0e0;
text-align:left;
}

th{
background:#1b3c73;
color:#fff;
text-transform:uppercase;
}

tr:nth-child(even){
background:#f9fafc;
}

tr:hover{
background:#e0e7ff;
}

/* ===== FOOTER ===== */
footer{
background:#1b3c73;
color:white;
text-align:center;
padding:15px 0;
width:100%;
}

/* ===== RESPONSIVE ===== */
@media(max-width:992px){

.wrapper{
flex-direction:column;
}

.sidebar-container{
width:100%;
}

.main-content{
padding:40px 15px;
}

#searchInput{
max-width:100%;
}

}

</style>
</head>

<body>

<?php include "header.php"; ?>

<div class="wrapper">

<div class="sidebar-container">
<?php include 'sidebar.php'; ?>
</div>

<div class="main-content">

<div class="main-container">

<h2>Registered Users</h2>

<input type="text" id="searchInput" placeholder="Search users...">

<table id="registrationTable">

<thead>
<tr>
<th>S.No</th>
<th>Full Name</th>
<th>Email</th>
</tr>
</thead>

<tbody>

<?php
$query = "SELECT name, email FROM registration ORDER BY name ASC";
$result = mysqli_query($conn, $query);

if(!$result){
die("SQL ERROR: " . mysqli_error($conn));
}

$sn = 1;

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$sn++."</td>
<td>".htmlspecialchars($row['name'])."</td>
<td>".htmlspecialchars($row['email'])."</td>
</tr>";

}

}else{

echo "<tr><td colspan='3' style='text-align:center;'>No registrations found</td></tr>";

}
?>

</tbody>
</table>

</div>

</div>

</div>

<script>

document.getElementById('searchInput').addEventListener('keyup', function(){

let filter=this.value.toLowerCase();
let rows=document.querySelectorAll('#registrationTable tbody tr');

rows.forEach(row=>{
row.style.display=row.textContent.toLowerCase().includes(filter)?'':'none';
});

});

</script>

<?php include "footer.php"; ?>

</body>
</html>
```
