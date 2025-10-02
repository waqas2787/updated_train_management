<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Registration</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1f1c2c, #928dab);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      padding: 40px;
      border-radius: 20px;
      backdrop-filter: blur(12px);
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 500px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      animation: fadeIn 0.8s ease-in-out;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 28px;
      color: #FFD700;
      text-shadow: 0 0 6px #000;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
      font-size: 15px;
      color: #f1f1f1;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-top: 6px;
      border: none;
      border-radius: 10px;
      background-color: rgba(255, 255, 255, 0.95);
      color: #000;
      font-size: 15px;
      transition: 0.3s;
    }

    input:focus {
      outline: none;
      background-color: #fff;
      box-shadow: 0 0 6px #FFD700;
    }

    button {
      background: linear-gradient(to right, #FFD700, #FFA500);
      color: #000;
      font-weight: bold;
      margin-top: 30px;
      padding: 14px;
      width: 100%;
      font-size: 16px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.35s ease;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
    }

    button:hover {
      background: linear-gradient(to right, #FFA500, #FFD700);
      transform: scale(1.03);
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 600px) {
      .container {
        padding: 30px 20px;
      }

      h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Admin Registration</h2>
    <form action="submit_admin_registration.php" method="POST">

      <label for="adminId">Admin ID</label>
      <input type="text" id="adminId" name="adminId" placeholder="Enter Admin ID" required>

      <label for="name">Name</label>
      <input type="text" id="name" name="name" placeholder="Full Name" required>

      <label for="role">Role</label>
      <input type="text" id="role" name="role" placeholder="e.g., System Administrator" required>

      <label for="contact">Contact</label>
      <input type="tel" id="contact" name="contact" placeholder="10-digit number" required>

      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Register Admin</button>
      <a href="admin_login.php">Already register </a>
    </form>
  </div>

</body>
</html>
