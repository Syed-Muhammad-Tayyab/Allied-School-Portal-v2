<?php
// Allied School Portal — Past Papers Page
// Path: papers.php

$pageTitle = "📄 Past Papers — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-papers">
            <div class="section-header"><h2 class="section-title">📄 Past Papers</h2></div>
            <div class="grid" id="papers-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('papers', renderPapers);
        });
    </script>
</body>
</html>
