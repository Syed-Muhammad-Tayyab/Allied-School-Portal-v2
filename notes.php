<?php
// Allied School Portal — Notes Page
// Path: notes.php

$pageTitle = "📝 Notes — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-notes">
            <div class="section-header"><h2 class="section-title">📝 General Notes</h2></div>
            <div class="grid" id="notes-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('notes', renderNotes);
        });
    </script>
</body>
</html>
