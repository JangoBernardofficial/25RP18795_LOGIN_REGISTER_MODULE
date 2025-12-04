<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareRide - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
        .welcome { color: #28a745; font-size: 24px; margin-bottom: 20px; }
        .user-info { background-color: #e9ecef; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .logout-btn { background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
        .logout-btn:hover { background-color: #c82333; }
        .nav-links { margin: 20px 0; }
        .nav-links a { margin: 0 10px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome">🎉 Well logged in, <?php echo htmlspecialchars($_SESSION['user_firstname']); ?>! 🎉</div>
        
        <div class="user-info">
            <h3>Welcome to ShareRide Dashboard</h3>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <p>User ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>
        </div>
        
        <div class="nav-links">
            <a href="index.php">Home</a> | 
            <a href="profile.php">Profile</a> | 
            <a href="rides.php">Find Rides</a> | 
            <a href="post_ride.php">Post a Ride</a>
        </div>
        
        <h3>Available Features:</h3>
        <ul style="text-align: left; display: inline-block;">
            <li>Post your rides with departure time and location</li>
            <li>Find available rides to your destination</li>
            <li>Manage your bookings and ride history</li>
            <li>Connect with other ride-sharers</li>
        </ul>
        
        <div style="margin-top: 30px;">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>