<?php include 'db.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mayur Nursery | Indoor</title>
    <link rel="stylesheet" href="styles/styles.css">
    
    <script defer src="scripts/script.js"></script>
</head>
<body>
    <?php include 'components/navbar.php' ?>


      <!-- Indoor Plants Page -->
<div id="indoor-plants-page" class="">
    <!-- Header Section -->
    <header style="background-image: url('images/id.webp'); background-size: cover; background-position: center; color: white; padding: 60px 20px; text-align: center;">
        <h1 class="header-title-animated">Indoor Plants</h1>
        <p class="header-subtitle-animated">Explore our wide selection of plants perfect for your indoor spaces.</p>
    </header>


        <!-- Indoor Plants Section -->
        <section class="indoor-plants">
            <h3>"Bring freshness and greenery into your home with our low-maintenance indoor plants."</h3>
            

            <div class="indoor-plants-gallery">
                <?php
                $sql = "SELECT * FROM plants where section = 'indoor' limit 40;";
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
                <!-- <a href="#" onclick="window.location.href='plant-care.html?plant=indoor1'; return false;" target="_self">
                    <img src="images/ind1.webp" alt="Cactus 1">
                </a>                
                <a href="#" onclick="window.location.href='plant-care.html?plant=indoor2'; return false;" target="_self">
                    <img src="images/ind2.webp" alt="Cactus 2">
                </a>     
                <a href="#" onclick="window.location.href='plant-care.html?plant=indoor3'; return false;" target="_self">
                    <img src="images/indoor.webp" alt="Indoor 1">
                </a>      -->
            </div>
        </section>
    </div>

    
    <?php include 'components/footer.php'; ?>
</body>
</html>