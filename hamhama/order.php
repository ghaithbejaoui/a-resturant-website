<?php
session_start();
require_once("connect.php");
include 'session_check.php';

// Ensure the user is logged in
if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit();
}

// Fetch plates
$sql = "SELECT * FROM plate";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Commander un Plat</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Position the navbar at top‑right */
        form{
            width:auto;
        }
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

        /* —— Admin Dashboard Section —— */
        .section {
            background-color: #fff;
            padding: 30px;
            margin-bottom: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 3px solid #e4b95b;
            padding-bottom: 6px;
        }

        /* —— Table Styles —— */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #e4b95b;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* —— Button Styles —— */
        button, input[type="submit"] {
            background-color: #383848;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        button:hover, input[type="submit"]:hover {
            background-color: #e4b95b;
            color: #333;
            transform: translateY(-2px);
        }

        /* —— Form Styling —— */
        form.inline {
            display: inline;
        }

        /* —— Dropdown Menu —— */
        .dropdown-content {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            border-radius: 8px;
            min-width: 160px;
            padding: 10px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .dropdown-content.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-content a {
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #e4b95b;
            color: #000;
        }

        .dropdown {
            position: relative;
        }
    body{
        width: 100%;
        height:100%;
        background: url("./img/home_bg.jpeg") center center/cover no-repeat;
    }
    .menu-order-page {
      padding: 50px 20px;
      background: #f4f4f4;
      min-height: 100vh;
    }

    .plate-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        justify-items: center;
        padding: 20px;
    }


    .plate-card {
      background-color: #fff;
      width: 320px;
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s;
    }

    .plate-card:hover {
      transform: scale(1.02);
    }

    .plate-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .plate-content {
      padding: 20px;
    }

    .plate-content h3 {
      margin-bottom: 10px;
      font-size: 20px;
      color: #383848;
    }

    .plate-content p {
      font-size: 14px;
      color: #666;
      margin-bottom: 10px;
    }

    .plate-price {
      margin-bottom: 15px;
      font-weight: bold;
      color: #e4b95b;
      font-size: 18px;
    }

    .strike-price {
      color: #999;
      text-decoration: line-through;
      margin-right: 10px;
      font-weight: normal;
    }

    .order-form {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .order-form input[type="number"] {
      width: 60px;
      padding: 6px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .order-form button {
      background-color: #383848;
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 10px;
      cursor: pointer;
    }

    .order-form button:hover {
      background-color: #e4b95b;
      color: #000;
    }
    .plate-card {
    position: relative;
    cursor: pointer;
    border: 3px solid transparent;
    transition: border 0.3s, transform 0.2s;
    }

    .plate-card:hover {
    transform: scale(1.02);
    }

    .plate-card input[type="checkbox"] {
    display: none;
    }

    .plate-card input[type="checkbox"]:checked + img,
    .plate-card input[type="checkbox"]:checked ~ .plate-content {
    background-color: #e8f5e9;
    }

    .plate-card input[type="checkbox"]:checked {
    border-color: #4caf50;
    }

    .plate-card.selected {
    border: 3px solid #4caf50;
    background: #e8f5e9;
    }

    /* Highlight selected card */
    .plate-card input[type="checkbox"]:checked ~ .plate-content::before {
    content: "✓";
    position: absolute;
    top: 10px;
    right: 10px;
    background: #4caf50;
    color: white;
    border-radius: 50%;
    padding: 4px 8px;
    font-weight: bold;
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

<section class="menu-order-page container">
  <h2 class="primary-text" style="text-align:center;">Commander un plat</h2>
  <form method="POST" action="submit_order.php">
  <div class="plate-grid">
    <?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
      <label class="plate-card">
      <input type="checkbox" name="id_plate[]" value="<?= $row['id_plate'] ?>" class="plate-toggle">

        <?php
          $imageData = base64_encode($row['img']);
          $src = 'data:image/jpeg;base64,' . $imageData;
        ?>
        <img src="<?= $src ?>" alt="<?= htmlspecialchars($row['nom_plate']) ?>">

        <div class="plate-content">
          <h3><?= htmlspecialchars($row['nom_plate']) ?></h3>
          <p><?= htmlspecialchars($row['description']) ?></p>
          
          <div class="plate-price">
            <?php if ($row['category'] === 'special'): ?>
              <span class="strike-price"><?= $row['prix_plate'] ?> DT</span>
              <span><?= $row['prix_special'] ?> DT</span>
            <?php else: ?>
              <?= $row['prix_plate'] ?> DT
            <?php endif; ?>
          </div>
          <div class="order-form">
            <input type="number" name="qte_plate_<?= $row['id_plate'] ?>" min="1" value="1" required>
          </div>
        </div>
      </label>
    <?php endwhile; ?>
  </div>

  <div style="text-align: center; margin-top: 30px;">
    <button type="submit" style="padding: 12px 25px; font-size: 16px; border-radius: 10px; background-color: #383848; color: #fff;">Commander la sélection</button>
  </div>
</form>

</section>

</body>
<script>
    document.querySelectorAll('.plate-toggle').forEach(toggle => {
    toggle.addEventListener('change', function () {
        if (this.checked) {
        this.closest('.plate-card').classList.add('selected');
        } else {
        this.closest('.plate-card').classList.remove('selected');
        }
    });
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
</html>

