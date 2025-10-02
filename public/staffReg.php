<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Staff Registration Form</title>
  <style>
    
 * {
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #2C3E50, #4CA1AF);
  margin: 0;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  color: #fff;
}

.container {
  background: rgba(255, 255, 255, 0.10);
  padding: 40px 30px;
  border-radius: 20px;
  backdrop-filter: blur(12px);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
  width: 100%;
  max-width: 600px;
  animation: fadeIn 1s ease-in-out;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

h2 {
  text-align: center;
  margin-bottom: 30px;
  font-size: 30px;
  color: #FFD700;
  text-shadow: 1px 1px 2px #000;
}

label {
  display: block;
  margin-top: 18px;
  font-weight: 600;
  font-size: 15px;
  color: #fff;
  text-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
}

input, select, textarea {
  width: 100%;
  padding: 13px 15px;
  margin-top: 6px;
  border: none;
  border-radius: 10px;
  background-color: rgba(255, 255, 255, 0.95);
  color: #000;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus,
select:focus,
textarea:focus {
  outline: none;
  background-color: #fff;
  box-shadow: 0 0 6px #FFD700;
}

input[type="submit"] {
  background: linear-gradient(to right, #FFD700, #FFA500);
  color: #000;
  font-weight: bold;
  margin-top: 30px;
  cursor: pointer;
  border: none;
  font-size: 16px;
  transition: all 0.35s ease;
  box-shadow: 0 4px 10px rgba(255, 215, 0, 0.4);
}

input[type="submit"]:hover {
  background: linear-gradient(to right, #FFA500, #FFD700);
  transform: scale(1.03);
  box-shadow: 0 0 20px rgba(255, 215, 0, 0.7);
}


@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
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
    <h2>Staff Registration Form</h2>
    <form id="staffForm">
      <div>
        <label for="staffId">Staff ID</label>
        <input type="text" id="staffId" name="staffId" required>
      </div>

      <div>
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
        <div id="nameError" class="error"></div>
      </div>

      <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        <div id="emailError" class="error"></div>
      </div>

      <div>
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
        <div id="phoneError" class="error"></div>
      </div>

      <div>
        <label for="department">Department</label>
        <select id="department" name="department" required>
          <option value="">Select your department</option>
          <option value="HR">Human Resources</option>
          <option value="IT">Information Technology</option>
          <option value="Sales">Sales</option>
          <option value="Marketing">Marketing</option>
        </select>
        <div id="departmentError" class="error"></div>
      </div>

      <div>
        <label for="salary">Salary</label>
        <input type="number" id="salary" name="salary" required>
      </div>

      <div>
        <label for="shift">Shift Timing</label>
        <input type="text" id="shift" name="shift" placeholder="e.g., 9 AM - 5 PM" required>
      </div>

      <div>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
      </div>

      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>

      <input type="submit" value="Register">
      <a href="staff_login.html">Alreardy Registered </a>
    </form>
  </div>

  <script>
    document.getElementById("staffForm").addEventListener("submit", function(event) {
      event.preventDefault();

      let isValid = true;

      // Clear previous errors
      document.getElementById("nameError").textContent = "";
      document.getElementById("emailError").textContent = "";
      document.getElementById("phoneError").textContent = "";
      document.getElementById("departmentError").textContent = "";

      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const department = document.getElementById("department").value;

      const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
      const phonePattern = /^[0-9]{10}$/;

      if (name === "") {
        document.getElementById("nameError").textContent = "Full name is required.";
        isValid = false;
      }

      if (email === "") {
        document.getElementById("emailError").textContent = "Email is required.";
        isValid = false;
      } else if (!emailPattern.test(email)) {
        document.getElementById("emailError").textContent = "Please enter a valid email.";
        isValid = false;
      }

      if (phone === "") {
        document.getElementById("phoneError").textContent = "Phone number is required.";
        isValid = false;
      } else if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").textContent = "Enter valid 10-digit phone number.";
        isValid = false;
      }

      if (department === "") {
        document.getElementById("departmentError").textContent = "Department selection is required.";
        isValid = false;
      }

      if (isValid) {
        alert("Staff registration successful!");
        document.getElementById("staffForm").reset();
      }
    });
  </script>

</body>
</html>
