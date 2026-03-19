<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('hidden');
            const content = document.querySelector('.content');
            content.classList.toggle('expanded');
        }
    </script>
    <style> 
     h1{
        color:white;
    }</style>
   
</head>
<body>
    
    <div class="sidebar">
        <nav>
            <h1 >Hospital Management System</h1>
            <ul>
                
                <li><a class="button" href="admin_login.php">Admin Login</a></li>
                <li><a class="button" href="register_patient.php">Patients</a></li>             
                <li><a class="button" href="register_doctor.php">Doctors</a></li>
                <li><a class="button" href="book_appointment.php">Appointments</a></li>                 
                <li><a class="button" href="generate_bill.php">Bills</a></li>
               

                  <li><a class="button" href="admin_patients.php">Admin Patients</a></li>
                  <li><a class="button" href="list_doctors.php">List of Doctors</a></li>
                  <li><a class="button" href="admin_view_appointments.php">Appointments Admin</a></li>
                  <li><a class="button" href="admin_view_bills.php">Bills Admin</a></li>


            </ul>
        </nav>
    </div>
    <div class="content">