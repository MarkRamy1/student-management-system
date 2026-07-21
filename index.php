<?php require_once 'includes/header.php'; ?>

<div style="text-align: center; margin-top: 80px; padding: 0 20px;">
    
    <h1 style="font-size: 3.5rem; color: #005A9E; margin-bottom: 10px;">
        Welcome to SMS
    </h1>
    
    <p style="font-size: 1.2rem; color: #555; max-width: 600px; margin: 0 auto 40px; line-height: 1.6;">
        The internal Student Management System for the Microsoft Solutions HR Department. Seamlessly register students, manage records, and track performance data.
    </p>
    
    <div style="display: flex; gap: 20px; justify-content: center;">
        
        <a href="register.php" style="background-color: #005A9E; color: white; padding: 15px 35px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 1.1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s;">
            Register Student
        </a>
        
        <a href="students.php" style="background-color: white; color: #005A9E; padding: 15px 35px; text-decoration: none; border-radius: 6px; border: 2px solid #005A9E; font-weight: bold; font-size: 1.1rem; transition: background-color 0.2s;">
            View Directory
        </a>
        
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>