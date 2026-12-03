<?php
// Allied School Portal — News Page
// Path: news.php

$pageTitle = "📰 News & Events — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-news">
            <div class="section-header"><h2 class="section-title">📰 News & Events</h2></div>
            <div class="grid" id="news-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('news', renderNews);
        });
    </script>
</body>
</html>
