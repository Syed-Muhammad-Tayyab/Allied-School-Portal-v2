<?php
// Allied School Portal — Campus Page
// Path: campus.php

$pageTitle = "🏫 Campus — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-campus">
            <div class="section-header"><h2 class="section-title">🏫 Campus</h2></div>
            <div class="grid" id="campus-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('campus', renderCampus);
        });
    </script>
</body>
</html>
