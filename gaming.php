<?php
// Allied School Portal — Gaming Page
// Path: gaming.php

$pageTitle = "🎮 Gaming — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-gaming">
            <div class="section-header"><h2 class="section-title">🎮 Gaming</h2></div>
            <div class="grid" id="gaming-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('gaming', renderGaming);
        });
    </script>
</body>
</html>
