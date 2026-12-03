<?php
// Allied School Portal — Announcements Page
// Path: announcements.php

$pageTitle = "📢 Announcements — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-announcements">
            <div class="section-header"><h2 class="section-title">📢 Announcements</h2></div>
            <div class="grid" id="announcements-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('announcements', renderAnnouncements);
        });
    </script>
</body>
</html>
