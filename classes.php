<?php
// Allied School Portal — Classes Page
// Path: classes.php

$pageTitle = "🏛️ Classes — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-classes">
            <div id="dept-breadcrumb" class="breadcrumb" style="display:none;"></div>
            <div id="departments-view-title" class="section-header"><h2 class="section-title">🏛️ Classes</h2></div>
            <div id="departments-view-area"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('classes', function(){ renderDeptView('list'); });
        });
    </script>
</body>
</html>
