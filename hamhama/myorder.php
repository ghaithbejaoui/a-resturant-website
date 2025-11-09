<?php
session_start();
include 'connect.php';
include 'session_check.php';

if (!isset($_SESSION['client'])) {
    header("Location: inscription.php");
    exit();
}


$id_client = $_SESSION['client']['id_client'];

$stmt = $conn->prepare("
    SELECT r.*, p.nom_plate, p.img, p.prix_plate, p.prix_special, p.category
    FROM reservation r
    JOIN plate p ON r.id_plate = p.id_plate
    WHERE r.id_client = :id_client
    ORDER BY r.date_res DESC
");
$stmt->execute([':id_client' => $id_client]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mes Commandes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: url("./img/home_bg.jpeg") center/cover no-repeat fixed;
            color: #333;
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

        .container {
            max-width: 1100px;
            margin: 100px auto 50px;
            padding: 20px;
            background-color: rgba(255,255,255,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #383848;
        }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .order-card {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            position: relative;
        }

        .order-card:hover {
            transform: scale(1.02);
        }

        .order-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .order-info {
            padding: 16px;
        }

        .order-info h3 {
            margin: 0 0 8px;
            color: #383848;
        }

        .order-info p {
            margin: 6px 0;
            font-size: 14px;
        }

        .price {
            font-weight: bold;
            color: #e4b95b;
        }

        .strike-price {
            text-decoration: line-through;
            color: #888;
            margin-right: 10px;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status.en-attente {
            background-color: #fff3cd;
            color: #856404;
        }
        .status.en-cours {
            background-color:rgb(150, 253, 245);
            color:rgb(6, 191, 247);
        }

        .status.livree {
            background-color: #d4edda;
            color: #155724;
        }

        .status.annulé {
            background-color: #f8d7da;
            color: #721c24;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        @media (max-width: 500px) {
            .order-card img {
                height: 140px;
            }
        }
        #confirmBox {
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .confirm-content {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .confirm-content p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .confirm-content button {
            margin: 0 10px;
            padding: 8px 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .confirm-content button:first-child {
            background-color: #27ae60;
            color: white;
        }

        .confirm-content button:last-child {
            background-color: #e74c3c;
            color: white;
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

<div class="container">
    <h2>Mes Commandes</h2>

    <?php if (count($orders) === 0): ?>
        <p style="text-align: center;">Aucune commande trouvée.</p>
    <?php else: ?>
        <div class="orders-grid">
            <?php foreach ($orders as $order): 
                $price = ($order['category'] === 'special') ? $order['prix_special'] : $order['prix_plate'];
                $total = $price * $order['qte_plate'];
            ?>
                <div class="order-card">
                <img src="data:image/jpeg;base64,<?= base64_encode($order['img']) ?>" alt="<?= htmlspecialchars($order['nom_plate']) ?>">
                    <div class="order-info">
                        <h3><?= htmlspecialchars($order['nom_plate']) ?></h3>
                        <p>Quantité : <?= $order['qte_plate'] ?></p>
                        <p>
                            Prix :
                            <?php if ($order['category'] === 'special'): ?>
                                <span class="strike-price"><?= $order['prix_plate'] ?> DT</span>
                                <span class="price"><?= $order['prix_special'] ?> DT</span>
                            <?php else: ?>
                                <span class="price"><?= $order['prix_plate'] ?> DT</span>
                            <?php endif; ?>
                        </p>
                        <p><strong>Total :</strong> <?= number_format($total, 2) ?> DT</p>
                        <p>Statut :
                            <span class="status <?= strtolower(str_replace(' ', '-', $order['statut'])) ?>">
                                <?= htmlspecialchars($order['statut']) ?>
                            </span>
                        </p>
                        <p>Date : <?= htmlspecialchars($order['date_res']) ?></p>

                        <form method="POST" action="delete_order.php" class="delete-form">
                        <input type="hidden" name="id_reservation" value="<?= $order['id_res'] ?>">
                        <button type="button" class="delete-btn" onclick="showConfirmation(this)">cancel order</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>


<div id="confirmBox" style="display:none;">
    <div class="confirm-content">
        <p>Voulez-vous vraiment annuler cette commande ?</p>
        <button onclick="confirmDelete()">Oui</button>
        <button onclick="cancelDelete()">Non</button>
    </div>
</div>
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
<script>
let formToDelete = null;

function showConfirmation(button) {
    formToDelete = button.closest('form');
    document.getElementById('confirmBox').style.display = 'flex';
}

function confirmDelete() {
    if (formToDelete) {
        formToDelete.submit();
    }
}

function cancelDelete() {
    formToDelete = null;
    document.getElementById('confirmBox').style.display = 'none';
}
</script>

</body>
</html>
