<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Train Menu</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #e9f5f9;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #004d40;
      margin-bottom: 30px;
    }

    .train-menu {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .train-card {
      background-color: #ffffff;
      border: 2px solid #b2dfdb;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .train-card:hover {
      background: #e0f7fa;
      transform: scale(1.03);
      border-color: #4db6ac;
    }

    .train-card h3 {
      margin: 0 0 10px;
      color: #00695c;
    }

    .train-card p {
      margin: 4px 0;
      color: #444;
    }

    .details {
      margin-top: 40px;
      background-color: #ffffff;
      padding: 25px;
      border-radius: 12px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
      border-left: 6px solid #009688;
    }

    .details h2 {
      color: #004d40;
      margin-bottom: 15px;
    }

    .details div {
      margin: 10px 0;
      font-size: 16px;
      color: #333;
    }

    .label {
      font-weight: bold;
      color: #00796b;
    }
  </style>
</head>
<body>

  <h1>Train Menu</h1>

  <div class="train-menu" id="trainMenu">
    <!-- Cards will be injected here by JavaScript -->
  </div>

  <div class="details" id="trainDetails" style="display: none;">
    <h2 id="detailTitle">Train Details</h2>
    <div><span class="label">Route:</span> <span id="route"></span></div>
    <div><span class="label">Departure:</span> <span id="departure"></span></div>
    <div><span class="label">Arrival:</span> <span id="arrival"></span></div>
    <div><span class="label">Total Seats:</span> <span id="total"></span></div>
    <div><span class="label">Booked Seats:</span> <span id="booked"></span></div>
    <div><span class="label">Available Seats:</span> <span id="available"></span></div>
  </div>

  <script>
    const trainData = [
      "1|Green Line Express|Karachi|Islamabad|22:00|13:00",
      "2|Khyber Mail|Karachi|Peshawar|22:15|22:00",
      "3|Tezgam|Karachi|Rawalpindi|17:30|17:00",
      "4|Awam Express|Karachi|Peshawar|07:00|08:00",
      "5|Allama Iqbal Express|Karachi|Sialkot|15:30|18:00",
      "6|Bahauddin Zakaria Express|Karachi|Multan|18:00|12:30",
      "7|Millat Express|Karachi|Malakwal|16:00|17:30",
      "8|Shalimar Express|Karachi|Lahore|06:00|20:00",
      "9|Jaffer Express|Quetta|Peshawar|09:00|20:00",
      "10|Bolan Mail|Karachi|Quetta|18:00|15:30",
      "11|Hazara Express|Karachi|Havelian|08:00|20:00",
      "12|Karachi Express|Karachi|Lahore|21:00|15:00",
      "13|Pak Business Express|Karachi|Lahore|16:00|09:00",
      "14|Jinnah Express|Karachi|Lahore|15:00|07:00",
      "15|Sir Syed Express|Rawalpindi|Karachi|21:00|13:00",
      "16|Subak Raftar|Lahore|Rawalpindi|07:00|11:30",
      "17|Subak Kharam|Lahore|Rawalpindi|16:30|21:00",
      "18|Islamabad Express|Lahore|Islamabad|18:00|23:30",
      "19|Musa Pak Express|Lahore|Multan|07:00|12:00",
      "20|Rawal Express|Lahore|Rawalpindi|00:30|04:30",
      "21|Lasani Express|Lahore|Sialkot|07:00|10:00",
      "22|Karakoram Express|Lahore|Karachi|16:00|09:00",
      "23|Fareed Express|Lahore|Karachi|19:00|21:00",
      "24|Samarra Express|Lahore|Sialkot|18:00|21:00",
      "25|Mehran Express|Karachi|Mirpurkhas|07:00|12:00"
    ];

    const seatData = {};
    trainData.forEach(train => {
      const id = train.split('|')[0];
      const total = Math.floor(Math.random() * 50) + 120;
      const booked = Math.floor(Math.random() * total);
      seatData[id] = { total, booked };
    });

    const trainMenu = document.getElementById("trainMenu");

    trainData.forEach(item => {
      const [id, name, from, to, depart, arrive] = item.split('|');

      const card = document.createElement("div");
      card.className = "train-card";
      card.innerHTML = `
        <h3>${name}</h3>
        <p><strong>From:</strong> ${from}</p>
        <p><strong>To:</strong> ${to}</p>
        <p><strong>Departs:</strong> ${depart}</p>
      `;

      card.onclick = () => showDetails(id, name, from, to, depart, arrive);
      trainMenu.appendChild(card);
    });

    function showDetails(id, name, from, to, depart, arrive) {
      document.getElementById("detailTitle").innerText = name;
      document.getElementById("route").innerText = `${from} → ${to}`;
      document.getElementById("departure").innerText = depart;
      document.getElementById("arrival").innerText = arrive;
      document.getElementById("total").innerText = seatData[id].total;
      document.getElementById("booked").innerText = seatData[id].booked;
      document.getElementById("available").innerText = seatData[id].total - seatData[id].booked;
      document.getElementById("trainDetails").style.display = "block";
    }
  </script>

</body>
</html>
