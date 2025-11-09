<?php
session_start();
require_once("connect.php");
require_once("secure.php");
include 'session_check.php';

if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_dashboard.php");
    exit();
}

$plate = $conn->prepare("SELECT * FROM plate WHERE id_plate = ?");
$plate->execute([$id]);
$plate = $plate->fetch(PDO::FETCH_ASSOC);

if (!$plate) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom          =  secure($_POST['nom_plate']);
    $prix         =  secure($_POST['prix_plate']);
    $prix_special =  secure($_POST['prix_special'] ?? null);
    $category     =  secure($_POST['category']);
    $description  =  secure($_POST['description']);
    
    if (!empty($_FILES['img']['tmp_name'])) {
      $img = file_get_contents($_FILES['img']['tmp_name']);
      $update = $conn->prepare("UPDATE plate SET nom_plate=?, prix_plate=?, prix_special=?, category=?, description=?, img=? WHERE id_plate=?");
      $update->execute([$nom, $prix, $prix_special ?: null, $category, $description, $img, $id]);
  } else {
      $update = $conn->prepare("UPDATE plate SET nom_plate=?, prix_plate=?, prix_special=?, category=?, description=? WHERE id_plate=?");
      $update->execute([$nom, $prix, $prix_special ?: null, $category, $description, $id]);
  }
  

    $update = $conn->prepare("
      UPDATE plate 
      SET 
        nom_plate    = ?, 
        prix_plate   = ?, 
        prix_special = ?, 
        category     = ?, 
        description  = ?, 
        img          = ?
      WHERE id_plate = ?
    ");
    $update->execute([
      $nom,
      $prix,
      $prix_special ?: null,
      $category,
      $description,
      $img,
      $id
    ]);

    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier le Plat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url("./img/home_bg.jpeg") center/cover no-repeat fixed;
      color: #333;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    .form-container {
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
      margin: 0 auto;
    }
    .form-container input,
    .form-container select,
    .form-container textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
    }
    .form-container textarea {
      resize: vertical;
      min-height: 120px;
    }
    .form-container input[type="submit"] {
      background-color: #383848;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .form-container input[type="submit"]:hover {
      background-color: #e4b95b;
      color: #000;
      transform: translateY(-2px);
    }
    .form-container input:focus,
    .form-container select:focus,
    .form-container textarea:focus {
      border-color: #e4b95b;
      outline: none;
    }
    .form-container .prix-special {
      display: none;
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
  </style>
  <script>
    function toggleSpecialPrice() {
      const sel = document.getElementById('category');
      const specialField = document.getElementById('prix_special_field');
      if (sel.value === 'special') {
        specialField.style.display = 'block';
      } else {
        specialField.style.display = 'none';
      }
    }
    window.addEventListener('DOMContentLoaded', () => {
      // show on load if category is special
      toggleSpecialPrice();
    });
  </script>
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

<div class="form-container">
  <h2>Modifier le Plat</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="text"
           name="nom_plate"
           value="<?= htmlspecialchars($plate['nom_plate']) ?>"
           placeholder="Nom"
           required>

    <input type="number"
           name="prix_plate"
           value="<?= htmlspecialchars($plate['prix_plate']) ?>"
           placeholder="Prix"
           required>

    <select id="category"
            name="category"
            onchange="toggleSpecialPrice()"
            required>
      <?php
        $categories = ['special','lunch','breakfast','dinner','desert'];
        foreach ($categories as $cat) {
          $sel = $plate['category'] === $cat ? 'selected' : '';
          echo "<option value=\"$cat\" $sel>" . ucfirst($cat) . "</option>";
        }
      ?>
    </select>

    <div id="prix_special_field" class="prix-special">
      <input type="number"
             name="prix_special"
             value="<?= htmlspecialchars($plate['prix_special']) ?>"
             placeholder="Prix Spécial">
    </div>

    <textarea name="description"
              placeholder="Description du plat"
    ><?= htmlspecialchars($plate['description']) ?></textarea>

    <input type="file" name="img" accept="image/*">
    <small>Laisser vide si vous ne souhaitez pas modifier l'image.</small>


    <input type="submit" value="Modifier">
    
  </form>
</div>
<script>
    function toggleDropdown() {
        var dropdown = document.getElementById("dropdownMenu");
        dropdown.classList.toggle("show");
    }

    window.onclick = function(event) {
        if (!event.target.matches('.dropdown-toggle') && !event.target.matches('.dropdown-toggle *')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
    }
</script>
</body>
</html>
