<?php
// Allied School Portal — Dashboard Page
// Path: dashboard.php

$pageTitle = "🛡️ Dashboard — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-dashboard">
            <div id="dashboard-content"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('dashboard', renderDashboard);
        });
    </script>
</body>
</html>
