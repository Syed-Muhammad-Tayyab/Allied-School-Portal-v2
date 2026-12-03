<?php
// Allied School Portal — Students Page
// Path: students.php

$pageTitle = "🎒 Students — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-students">
            <div class="section-header"><h2 class="section-title">🎒 Students</h2></div>
            <div id="students-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('students', renderStudentsPage);
        });
    </script>
</body>
</html>
