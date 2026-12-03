<?php
// Allied School Portal — Sports Page
// Path: sports.php

$pageTitle = "⚽ Sports — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-sports">
            <div class="section-header"><h2 class="section-title">⚽ Sports</h2></div>
            <div class="grid" id="sports-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('sports', renderSports);
        });
    </script>
</body>
</html>
