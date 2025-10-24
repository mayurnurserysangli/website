<?php include 'db.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mayur Nursery | Fruit Plants</title>
  <link rel="stylesheet" href="styles/styles.css">
  <script defer src="scripts/script.js"></script>
</head>
<body>
    <?php include 'components/navbar.php' ?>


      <!-- Showcase Plants Page -->
      <div id="showcase-plants-page" class="">
        <!-- Header Section -->
  <header style="background-image: url('images/f.webp'); background-size: cover; background-position: center; color: white; padding: 60px 20px; text-align: center;">
            <h1 class="header-title-animated">Fruit Plants</h1>
            <p class="header-subtitle-animated">Discover our wide range of fruit plants perfect for growing fresh and healthy produce.</p>
        </header>
    <section class="showcase-plants">
        <h3>"Fruit Plants: A delicious blend of beauty and harvest for every garden."</h3>
        
        <div class="showcase-plants-gallery">
        <?php
                $sql = "SELECT * FROM plants where section = 'showcase' limit 24;";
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