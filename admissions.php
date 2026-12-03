<?php
// Allied School Portal — Admissions Page
// Path: admissions.php

$pageTitle = "🎟️ Admissions — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-admissions">
            <div class="section-header"><h2 class="section-title">🎟️ Admissions</h2></div>
            <div id="admissions-content"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('admissions', renderAdmissions);
        });
    </script>
</body>
</html>
