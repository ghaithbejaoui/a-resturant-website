<?php
include 'connect.php';

try {
    $stmt = $conn->prepare("SELECT * FROM plate WHERE category = 'special'");
    $stmt->execute();
    $specials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($specials) > 0) {
        foreach ($specials as $plate) {
            echo '<div>';

            // Convert BLOB to base64 and detect MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($plate['img']);
            $imgData = base64_encode($plate['img']);
            echo '<img src="data:' . $mime . ';base64,' . $imgData . '" alt="' . htmlspecialchars($plate['nom_plate']) . '">';

            echo '<div>';
            echo '<h3>' . htmlspecialchars($plate['nom_plate']) . '</h3>';
            echo '<p>' . htmlspecialchars($plate['description']) . '</p>';
            echo '<p><del>' . htmlspecialchars($plate['prix_plate']) . ' TND</del> <span class="primary-text">' . htmlspecialchars($plate['prix_special']) . ' TND</span></p>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p style="color: white;">No special offers available right now.</p>';
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
