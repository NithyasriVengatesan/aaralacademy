<?php
session_start();
require "db.php"; // optional if you have DB
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TNPSC Group 4 | AARAL ACADEMY</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Card */
        .group4-card {
            position: relative; /* required for bell positioning */
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            margin-bottom: 40px;
        }

        /* Notification bell */
        .notification-bell {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            color: #2563eb;
            text-decoration: none;
            cursor: pointer;
        }

        .notification-bell:hover {
            color:var(--primary);
        }

        /* Red dot for new notification */
        #notification-dot {
            display: none; /* hidden by default */
            position: absolute;
            top: 0px;
            right: 0px;
            width: 10px;
            height: 10px;
            background: red;
            border-radius: 50%;
            border: 1px solid #fff;
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>

    <!-- Group 4 Content -->
    <section class="group4-section">
        <div class="container">
            <div class="group4-card">
                <h1>TNPSC Group 4</h1>
                <p class="subtitle">Official Recruitment – Apply Online</p>
                <div class="group4-details">
                    <h3>Exam Includes</h3>
                    <ul>
                        <li>Village Administrative Officer (VAO)</li>
                        <li>Junior Assistant</li>
                        <li>Typist</li>
                        <li>Steno-Typist</li>
                    </ul>
                </div>

                <a href="contact.php"
                   class="apply-btn">
                   Enquire
                </a>

                <!-- Notification Bell always visible -->
                <a href="https://apply.tnpscexams.in/notification?app_id=UElZMDAwMDAwMQ==" 
                   target="_blank" 
                   class="notification-bell" 
                   title="Check latest notifications">
                    <i class="fa-solid fa-bell"></i>
                    <span id="notification-dot"></span>
                </a>
            </div>
        </div>
    </section>  

    <?php include 'footer.php'; ?>

    <script>
        async function checkNotification() {
            try {
                const response = await fetch('fetch_notification.php');
                const data = await response.json();

                const dot = document.getElementById('notification-dot');

                if(data.new_notification){
                    dot.style.display = 'block'; // show red dot
                    // optional: set tooltip dynamically
                    document.querySelector('.notification-bell').title = data.message;
                } else {
                    dot.style.display = 'none'; // hide dot
                    document.querySelector('.notification-bell').title = "Check latest notifications";
                }
            } catch(err){
                console.error("Error fetching notification:", err);
            }
        }

        // Initial check
        checkNotification();

        // Check every 60 seconds
        setInterval(checkNotification, 60000);
    </script>
</body>
</html>