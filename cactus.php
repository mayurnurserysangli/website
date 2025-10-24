<?php include 'db.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mayur Nursery | Cactus</title>
    <link rel="stylesheet" href="styles/styles.css">
    <script defer src="scripts/script.js"></script>
</head>
<body>
    <?php include 'components/navbar.php' ?>

    <!-- Cactus Page -->
    <div id="cactus-page" class="">
        <!-- Header Section -->
    <header style="background-image: url('images/cactush.webp'); background-size: cover; background-position: center; color: white; padding: 60px 20px; text-align: center;">
            <h1 class="header-title-animated">Cactus & Succulents</h1>
            <p class="header-subtitle-animated">Discover our collection of unique and hardy cactus plants perfect for every space.</p>
        </header>

        <!-- Cactus Section -->
        <section class="cactus">
            <h3>"Our cactus collection includes a variety of species, each offering a unique aesthetic and minimal care requirements."</h3>
            
            <div class="cactus-gallery">
            <?php
                $sql = "SELECT * FROM plants where section = 'cactus' limit 28;";
                $result = $conn->query($sql);
                
                                if ($result->num_rows > 0) {
                                    // output data of each row
                                    while($row = $result->fetch_assoc()) {
                                        $imagePath = $row['image'] ?? '';
                                        // Ensure relative paths target the relocated images directory.
                                        if (!preg_match('/^(https?:)?\/\//i', $imagePath) && strpos($imagePath, 'images/') !== 0) {
                                            $imagePath = 'images/' . ltrim($imagePath, '/');
                                        }
                                        $imagePath = htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8');
                                        $plantName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                                        echo "<div class='plant-card'>
                                                <a href=\"plant-care.php?plant=" . (int)$row['id'] . "\">
                                                        <img src=\"{$imagePath}\" alt=\"{$plantName}\">
                                                </a>
                                                <p>{$plantName}</p>
                                            </div>";
                                    }
                                } else {
                  echo "0 results";
                }
                ?>
            </div>
        </section>
    </div>

    
    <?php include 'components/footer.php'; ?>
</body>
</html>