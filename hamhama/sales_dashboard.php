<?php
session_start();
include 'connect.php';
if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
  header("Location: index.php");
  exit();
}

// Total number of orders
$totalOrders = $conn->query("SELECT COUNT(*) FROM reservation")->fetchColumn();

// Total revenue
$totalRevenue = $conn->query("SELECT SUM(prix_total) FROM reservation")->fetchColumn();

// Best-selling plate (using SUM of quantity)
$bestPlate = $conn->query("
    SELECT plate.nom_plate, SUM(reservation.qte_plate) AS total_vendu
    FROM reservation
    JOIN plate ON reservation.id_plate = plate.id_plate
    GROUP BY plate.nom_plate
    ORDER BY total_vendu DESC
    LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

// Top 5 plates for chart
$topPlates = $conn->query("
    SELECT plate.nom_plate, SUM(reservation.qte_plate) AS total_vendu
    FROM reservation
    JOIN plate ON reservation.id_plate = plate.id_plate
    GROUP BY plate.nom_plate
    ORDER BY total_vendu DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord des ventes</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 20px;
    }
    /*navbar start*/
    #navbar {
            width:auto;
            height:5vh;
            display: inline-flex;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            background: rgba(0, 0, 0, 0.6);
            padding: 8px 16px;
            border-radius: 12px;
        }

        #navbar ul {
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        #navbar ul li {
            list-style: none;
        }

        #navbar ul li a,
        #navbar ul li .dropdown-toggle {
            color: #fff;
            font-weight: 500;
            font-size: 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 8px;
        }

        #navbar ul li a:hover,
        #navbar ul li .dropdown-toggle:hover {
            border-bottom: 2px solid #e4b95b;
        }

        
        .dropdown-content {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            border-radius: 8px;
            min-width: 140px;
            padding: 8px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            z-index: 1001;
        }

        .dropdown-content.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }


        .dropdown-content a {
            display: block;
            color: #fff;
            padding: 8px 16px;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #e4b95b;
            color: #000;
        }
    /*navbar end*/
    h1 {
      text-align: center;
    }
    .dashboard-box {
      padding: 20px;
      margin: 15px auto;
      border-radius: 8px;
      background: white;
      border-left: 5px solid #007BFF;
      width: 80%;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .chart-container {
      width: 80%;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<nav id="navbar">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li>
            <?php if (isset($_SESSION['client'])): ?>
                <div class="dropdown">
                    <div class="connect-btn dropdown-toggle" onclick="toggleDropdown()">
                        <img src="pngegg.png" alt="account icon" width="20">
                        <span><?= htmlspecialchars($_SESSION['client']['prenom']); ?></span>
                    </div>
                    <div class="dropdown-content" id="dropdownMenu">
                        <a href="account.php">My Account</a>
                        <?php if ($_SESSION['client']['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php">Admin Dashboard</a>
                        <?php endif; ?>
                        <a href="order.php">Order Now</a>
                        <a href="myorder.php">My Order</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="inscription.php" class="connect-btn">
                    <img src="pngegg.png" alt="login icon" width="20">
                    <span>Connect</span>
                </a>
            <?php endif; ?>
        </li>
    </ul>
</nav>


  <h1>📊 Tableau de bord des ventes</h1>

  <div class="dashboard-box">🧾 Total commandes : <strong><?= $totalOrders ?></strong></div>
  <div class="dashboard-box">💰 Revenu total : <strong><?= number_format($totalRevenue, 2) ?> TND</strong></div>
  <div class="dashboard-box">🍽️ Plat le plus vendu : 
    <strong><?= $bestPlate ? htmlspecialchars($bestPlate['nom_plate']) . " (" . $bestPlate['total_vendu'] . " ventes)" : "Aucun" ?></strong>
  </div>

  <div class="chart-container">
    <h2 style="text-align:center;">🥇 Top 5 des plats les plus vendus</h2>
    <canvas id="topPlatesChart"></canvas>
  </div>

  <script>
    const ctx = document.getElementById('topPlatesChart').getContext('2d');
    const topPlatesChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_column($topPlates, 'nom_plate')) ?>,
        datasets: [{
          label: 'Quantité vendue',
          data: <?= json_encode(array_column($topPlates, 'total_vendu')) ?>,
          backgroundColor: [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Quantité'
            }
          }
        }
      }
    });
  </script>
    <script>
function toggleDropdown() {
    const menu = document.getElementById('dropdownMenu');
    menu.classList.toggle('show');
}

document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.dropdown');
    if (!dropdown.contains(event.target)) {
        document.getElementById('dropdownMenu').classList.remove('show');
    }
});
</script>
</body>
</html>
