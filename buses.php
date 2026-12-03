<?php
// Allied School Portal — Buses Page
// Path: buses.php

$pageTitle = "🚌 Buses — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-buses">
            <div class="section-header"><h2 class="section-title">🚌 Buses</h2></div>
            <div class="grid" id="buses-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('buses', renderBuses);
        });
    </script>
</body>
</html>
