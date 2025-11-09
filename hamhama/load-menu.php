<?php
include 'connect.php';

$category = $_GET['category'] ?? 'all';

try {
    if ($category === 'all') {
        $stmt = $conn->prepare("SELECT * FROM plate where category != 'special'");
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("SELECT * FROM plate WHERE category = :category");
        $stmt->bindParam(':category', $category);
        $stmt->execute();
    }

    $plates = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($plates) > 0) {
        foreach ($plates as $plate) {
            echo '<div class="menu-item">';
    
            // Detect MIME type and encode image
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($plate['img']);
            $imgData = base64_encode($plate['img']);
            echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="' . htmlspecialchars($plate['nom_plate']) . '">';
    
            echo '<div>';
            echo '<h3>' . htmlspecialchars($plate['nom_plate']) . ' <span>' . htmlspecialchars($plate['prix_plate']) . '.00 TND</span></h3>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo "<p>No plates available for this category.</p>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
