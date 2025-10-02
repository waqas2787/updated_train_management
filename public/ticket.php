<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pakistani Trains</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e0f2f1, #ffffff);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }


.form-container {
  background: #ffffff;
  padding: 30px 35px;
  border-radius: 14px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  max-width: 480px;
  width: 100%;
}

h2 {
  text-align: center;
  color: #00695c;
  margin-bottom: 25px;
  font-size: 26px;
}

label {
  display: block;
  margin-top: 15px;
  font-weight: 600;
  color: #333;
}

select, input {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 15px;
  transition: border-color 0.3s;
}

input:focus, select:focus {
  outline: none;
  border-color: #00897b;
  box-shadow: 0 0 0 2px rgba(0, 137, 123, 0.2);
}

button {
  margin-top: 25px;
  width: 100%;
  padding: 12px;
  background-color: #00897b;
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s;
}

button:hover {
  background-color: #00695c;
}


  </style>
</head>
<body>
  <div class="form-container">
    <h2>Ticket Form </h2>
    <form>
       <label for="ticket_id">Ticket ID</label>
        <input type="text" id="ticket_id" required>
        <label for="passenger_id">Passenger ID</label>
        <input type="number" id="passenger_id" required>
         <label for="travel_date">Travel Date</label>
        <input type="date" id="travel_date" required>
      <label for="trainSelect">Choose Train</label>
      <select id="trainSelect" onchange="fillTrainDetails()">
        <option value="">-- Select Train --</option>
        <!-- Format: ID|Name|Source|Destination|Departure|Arrival -->
        <option value="1|Green Line Express|Karachi|Islamabad|22:00|13:00">Green Line Express</option>
        <option value="2|Khyber Mail|Karachi|Peshawar|22:15|22:00">Khyber Mail</option>
        <option value="3|Tezgam|Karachi|Rawalpindi|17:30|17:00">Tezgam</option>
        <option value="4|Awam Express|Karachi|Peshawar|07:00|08:00">Awam Express</option>
        <option value="5|Allama Iqbal Express|Karachi|Sialkot|15:30|18:00">Allama Iqbal Express</option>
        <option value="6|Bahauddin Zakaria Express|Karachi|Multan|18:00|12:30">Bahauddin Zakaria Express</option>
        <option value="7|Millat Express|Karachi|Malakwal|16:00|17:30">Millat Express</option>
        <option value="8|Shalimar Express|Karachi|Lahore|06:00|20:00">Shalimar Express</option>
        <option value="9|Jaffer Express|Quetta|Peshawar|09:00|20:00">Jaffer Express</option>
        <option value="10|Bolan Mail|Karachi|Quetta|18:00|15:30">Bolan Mail</option>
        <option value="11|Hazara Express|Karachi|Havelian|08:00|20:00">Hazara Express</option>
        <option value="12|Karachi Express|Karachi|Lahore|21:00|15:00">Karachi Express</option>
        <option value="13|Pak Business Express|Karachi|Lahore|16:00|09:00">Pak Business Express</option>
        <option value="14|Jinnah Express|Karachi|Lahore|15:00|07:00">Jinnah Express</option>
        <option value="15|Sir Syed Express|Rawalpindi|Karachi|21:00|13:00">Sir Syed Express</option>
        <option value="16|Subak Raftar|Lahore|Rawalpindi|07:00|11:30">Subak Raftar</option>
        <option value="17|Subak Kharam|Lahore|Rawalpindi|16:30|21:00">Subak Kharam</option>
        <option value="18|Islamabad Express|Lahore|Islamabad|18:00|23:30">Islamabad Express</option>
        <option value="19|Musa Pak Express|Lahore|Multan|07:00|12:00">Musa Pak Express</option>
        <option value="20|Rawal Express|Lahore|Rawalpindi|00:30|04:30">Rawal Express</option>
        <option value="21|Lasani Express|Lahore|Sialkot|07:00|10:00">Lasani Express</option>
        <option value="22|Karakoram Express|Lahore|Karachi|16:00|09:00">Karakoram Express</option>
        <option value="23|Fareed Express|Lahore|Karachi|19:00|21:00">Fareed Express</option>
        <option value="24|Samarra Express|Lahore|Sialkot|18:00|21:00">Samarra Express</option>
        <option value="25|Mehran Express|Karachi|Mirpurkhas|07:00|12:00">Mehran Express</option>
        <!-- Add more up to 50... -->
      </select>


  <label for="trainId">Train ID</label>
  <input type="text" id="trainId" readonly>

  <label for="trainName">Train Name</label>
  <input type="text" id="trainName" readonly>

  <label for="source">Source Station</label>
  <input type="text" id="source" readonly>

  <label for="destination">Destination Station</label>
  <input type="text" id="destination" readonly>

  <label for="departTime">Departure Time</label>
  <input type="time" id="departTime" readonly>

  <label for="arrivalTime">Arrival Time</label>
  <input type="time" id="arrivalTime" readonly>
   <label for="fare">Fare</label>
    <select id="fare" required>
      <option value="">Select Fare</option>
      <option value="500">Rs.500 </option>
      <option value="1000">Rs1000</option>
      <option value="1500">Rs1500</option>
      <option value="2000">Rs2000</option>
      <option value="3000">Rs3000</option>
      <option value="2500">Rs2500</option>

    </select>
  <label for="payment_status">Payment Status</label>
    <select id="payment_status" required>
      <option value="">Select Status</option>
      <option value="Paid">Paid</option>
      <option value="Pending">Pending</option>
    </select>

   <button type="submit">Book Now</button>
          <button type="submit">Cancel Ticket</button>
          <p>NOTE:In case of cancellation of ticket only 50% of amount will be refunded. </p>
</form>


  </div>

  <script>
    function fillTrainDetails() {
      const select = document.getElementById('trainSelect');
      const value = select.value;

      if (!value) return;

      const [id, name, source, destination, depart, arrive] = value.split('|');
      document.getElementById('trainId').value = id;
      document.getElementById('trainName').value = name;
      document.getElementById('source').value = source;
      document.getElementById('destination').value = destination;
      document.getElementById('departTime').value = depart;
      document.getElementById('arrivalTime').value = arrive;
    }
  </script>

</body>
</html>
