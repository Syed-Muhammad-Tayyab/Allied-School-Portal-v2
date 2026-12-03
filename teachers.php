<?php
// Allied School Portal — Teachers Page
// Path: teachers.php

$pageTitle = "👩‍🏫 Teachers — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-teachers">
            <div class="section-header"><h2 class="section-title">👩‍🏫 Faculty</h2></div>
            <div class="grid" id="teachers-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('teachers', renderTeachers);
        });
    </script>
</body>
</html>
