<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Staff Dashboard</title>
  <style>
    :root {
      --primary: #FF4D4D;
      --secondary: #2B2B2B;
      --accent: #00E676;
      --text: #F5F5F5;
      --highlight: #FFD700;
      --shadow: rgba(0, 0, 0, 0.3);
    }

    body {
      margin: 0;
      font-family: 'Montserrat', 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1A1A2E, #16213E);
      color: var(--text);
      min-height: 100vh;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 260px;
      height: 100%;
      background-color: var(--secondary);
      padding-top: 60px;
      box-shadow: 2px 0 10px var(--shadow);
      z-index: 2;
    }

    .sidebar a {
      display: block;
      color: var(--text);
      padding: 18px 25px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background-color: var(--primary);
    }

    .main-content {
      margin-left: 260px;
      padding: 40px;
    }

    .section-title {
      font-size: 24px;
      color: var(--highlight);
      margin-bottom: 20px;
    }

    header {
      background-color: rgba(0, 0, 0, 0.7);
      color: var(--highlight);
      padding: 25px 40px;
      text-align: center;
      box-shadow: 0 4px 20px var(--shadow);
      border-bottom: 2px solid var(--primary);
      backdrop-filter: blur(10px);
    }

    header h1 {
      margin: 0;
      font-size: 34px;
      letter-spacing: 2px;
      text-shadow: 0 0 10px rgba(255, 77, 77, 0.5);
    }
  </style>
</head>
<body>
  <header>
    <h1>Staff Dashboard</h1>
  </header>
  <div class="sidebar">
    <a href="#">Available Seats</a>
    <a href="#">Booked Seats</a>
    <a href="ticket.html">Book Ticket</a>
    <a href="ticket.html">Cancel Ticket</a>
    <a href="trainMenu.html">See Train Schedule </a>
    <a href="#">Total Bookings</a>
    <a href="dashboard.html">Logout</a>
  </div>
  <div class="main-content">
    <h2 class="section-title">Manage Bookings and Seats</h2>
    <p>Welcome, staff member. Use the options on the left to view seat availability, manage bookings, and issue tickets for passengers.</p>
  </div>
</body>
</html>
