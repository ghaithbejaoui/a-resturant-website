<?php
session_start();
require_once("connect.php");
include 'session_check.php';

// Check admin access
if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch all plates
$plates = $conn->query("SELECT * FROM plate")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all reservations
$reservations = $conn->query("
    SELECT r.*, p.nom_plate,p.img, c.nom, c.prenom 
    FROM reservation r
    JOIN plate p ON r.id_plate = p.id_plate
    JOIN client c ON r.id_client = c.id_client
    ORDER BY r.date_res DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* —— General Styles —— */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            color: #333;
            margin: 0;
            padding: 40px;
        }

        h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 40px;
        }

        /* —— Navbar Styles —— */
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
        /** end the navbar**/
        /* Style the select box */
        select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #fff;
            font-size: 16px;
            color: #333;
            width: 150px;
            cursor: pointer;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        /* Add hover effect to select box */
        select:hover {
            border-color: #e4b95b;
            background-color: #f5f5f5;
        }

        /* Add focus effect to select box */
        select:focus {
            outline: none;
            border-color: #e4b95b;
            background-color: #fff;
        }

        /* Style options inside select */
        select option {
            padding: 10px;
            background-color: #fff;
            color: #333;
        }

        /* Add hover effect on options */
        select option:hover {
            background-color: #e4b95b;
            color: #000;
        }


    </style>
</head>
<body>

<h1>Admin Dashboard</h1>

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

<div class="section">
    <h2>Gestion des Plats</h2>
    <a href="add_plate.php"><button>Ajouter un Plat</button></a>
    <table>
        <thead>
            <tr>
                <th>image</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Prix Spécial</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($plates as $plate): ?>
            <tr>
                <td><img src="data:image/jpeg;base64,<?= base64_encode($plate['img']) ?>" alt="plate image" style="width: 90px;"></td>
                <td><?= htmlspecialchars($plate['nom_plate']) ?></td>
                <td><?= htmlspecialchars($plate['category']) ?></td>
                <td><?= htmlspecialchars($plate['prix_plate']) ?> DT</td>
                <td><?= $plate['prix_special'] ?? '-' ?> DT</td>
                <td>
                    <a href="edit_plate.php?id=<?= $plate['id_plate'] ?>"><button>Modifier</button></a>
                    <form class="inline" method="POST" action="delete_plate.php" onsubmit="return confirm('Supprimer ce plat ?');">
                        <input type="hidden" name="id_plate" value="<?= $plate['id_plate'] ?>">
                        <input type="submit" value="Supprimer">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="section">
    <h2>Commandes</h2>
    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Plat</th>
                <th>Quantité</th>
                <th>Statut</th>
                <th>Date</th>
                <th>prix_total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $res): ?>
            <tr>
                <td><?= $res['prenom'] . ' ' . $res['nom'] ?></td>
                <td><?= $res['nom_plate'] ?></td>
                <td><?= $res['qte_plate'] ?></td>
                <td><?= $res['statut'] ?></td>
                <td><?= $res['date_res'] ?></td>
                <td><?= $res['prix_total'] ?> DT</td>
                <td>
                    <form class="inline" method="POST" action="update_reservation_status.php">
                        <input type="hidden" name="id_res" value="<?= $res['id_res'] ?>">
                        <select name="new_statut">
                            <option value="en attente" <?= $res['statut'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                            <option value="en cours" <?= $res['statut'] == 'en cours' ? 'selected' : '' ?>>En cours</option>
                            <option value="livree" <?= $res['statut'] == 'livree' ? 'selected' : '' ?>>livree</option>
                            <option value="annulé" <?= $res['statut'] == 'annulé' ? 'selected' : '' ?>>Annulé</option>
                        </select>
                        <input type="submit" value="Changer">
                    </form>
                    <form class="inline" method="POST" action="delete_reservation.php" onsubmit="return confirm('Supprimer cette commande ?');">
                        <input type="hidden" name="id_res" value="<?= $res['id_res'] ?>">
                        <input type="submit" value="Supprimer">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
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
