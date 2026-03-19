<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link rel="stylesheet" href="css/home.css">
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('hidden');
            const content = document.querySelector('.content');
            content.classList.toggle('expanded');
        }
    </script>
</head>
<body>
<header>
    <h1>Hospital Management System</h1>
    <button onclick="toggleSidebar()" class="toggle-button">=</button>
</header>

<div class="sidebar">
    <nav>
        <ul>
            <li><a class="button" href="register_patient.php">Patients</a></li>
            <li><a class="button" href="register_doctor.php">Doctors</a></li>
            <li><a class="button" href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
</div>

<div class="content">
    <h2>Welcome to the Hospital Management System</h2>
    <p>Manage patients, doctors, appointments, and billing efficiently.</p>
    <p>Use the sidebar to navigate through the system.</p>

    <section id="about-hospital">
        <h3>About Our Hospital</h3>
        <p>Our hospital has been serving the community for over 20 years, providing high-quality healthcare services with compassion and care.</p>
    </section>

    <section id="hospital-services">
        <h3>Hospital Services</h3>
        <ul>
            <li>Emergency Services</li>
            <li>Inpatient Care</li>
            <li>Outpatient Services</li>
            <li>Surgical Services</li>
            <li>Diagnostic Imaging</li>
            <li>Laboratory Services</li>
        </ul>
    </section>

    <section id="expertise">
        <h3>Our Expertise</h3>
        <p>We have a team of highly qualified doctors and specialists in various fields, including:</p>
        <ul>
            <li>Cardiology</li>
            <li>Orthopedics</li>
            <li>Pediatrics</li>
            <li>Neurology</li>
            <li>Oncology</li>
        </ul>
    </section>

    <section id="contact-details">
        <h3>Contact Details</h3>
        <p>If you have any questions or need assistance, please contact us:</p>
        <p>Email: <a href="mailto:info@hospital.com">info@hospital.com</a></p>
        <p>Phone: <a href="tel:+11234567890">(123) 456-7890</a></p>
        <p>Address: 123 Health St, Wellness City, State, ZIP</p>
    </section>

    <section id="customer-feedback">
        <h3>Customer Feedback</h3>
        <p>We value your feedback! Please let us know how we can improve our services:</p>
        <form action="submit_feedback.php" method="post">
            <textarea name="feedback" rows="4" cols="50" placeholder="Your feedback..." required></textarea><br>
            <input type="submit" value="Submit Feedback">
        </form>
    </section>
</div>

<?php include 'footer.php'; ?>
</body>
</html>