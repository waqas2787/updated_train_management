<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Train Form</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e0f7fa, #ffffff);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      padding: 20px;
    }

    h1 {
      color: #01497c;
      font-size: 32px;
      margin-bottom: 20px;
    }

    .form-container {
      background: #ffffff;
      padding: 35px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      transition: transform 0.3s ease-in-out;
    }

    .form-container:hover {
      transform: scale(1.02);
    }

    h2 {
      text-align: center;
      color: #01497c;
      margin-bottom: 25px;
      font-size: 26px;
    }

    label {
      margin-top: 15px;
      display: block;
      font-weight: 600;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: border-color 0.3s;
    }

    input:focus {
      outline: none;
      border-color: #219ebc;
      box-shadow: 0 0 0 2px rgba(33, 158, 188, 0.2);
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      background-color: #219ebc;
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 17px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #126782;
    }
  </style>
</head>
<body>

  <h1>Manage Trains</h1>

  <div class="form-container">
    <h2>Train Details</h2>
    <form id="addTrain">
      <label for="trainId">Train ID</label>
      <input type="text" id="trainId" required>

      <label for="trainName">Train Name</label>
      <input type="text" id="trainName" required>

      <label for="source">Source Station</label>
      <input type="text" id="source" required>

      <label for="destination">Destination Station</label>
      <input type="text" id="destination" required>

      <label for="departTime">Departure Time</label>
      <input type="time" id="departTime" required>

      <label for="arrivalTime">Arrival Time</label>
      <input type="time" id="arrivalTime" required>

      <button type="submit">Add Train</button>
      <button type="submit">Remove Train</button>
    </form>
  </div>

  <script>
    document.getElementById('addTrain').addEventListener('submit', async (e) => {
      e.preventDefault();

      const data = {
        trainId: document.getElementById('trainId').value,
        trainName: document.getElementById('trainName').value,
        sourceStation: document.getElementById('source').value,
        destination: document.getElementById('destination').value,
        departureTime: document.getElementById('departTime').value,
        arrivalTime: document.getElementById('arrivalTime').value
      };

      try {
        const response = await fetch('http://localhost:5500/api/train/add', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });

        const result = await response.text();

        if (response.ok) {
          alert(result);
          document.getElementById('addTrain').reset();
        } else {
          alert('Failed: ' + result);
        }
      } catch (error) {
        alert('Error: ' + error.message);
      }
    });
  </script>

</body>
</html>
