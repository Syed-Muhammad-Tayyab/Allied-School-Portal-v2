<?php
// Allied School Portal — Footer Component Template
// Path: includes/footer.php
?>
    <!-- Authentication Modal (Universal) -->
    <div id="login-modal" class="modal-overlay" style="display:none;">
        <div class="modal" style="max-width:420px;">
            <button class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">✕</button>
            <h3>🔐 Login</h3>
            <div id="login-type-tabs">
                <button class="active-tab" onclick="setLoginType('admin')">👤 Admin</button>
                <button onclick="setLoginType('student')">🎒 Student</button>
            </div>
            <div id="login-admin-fields">
                <div class="form-group"><label class="form-label">Username</label><input id="login-username" placeholder="Username" autocomplete="username"></div>
                <div class="form-group"><label class="form-label">Password</label><input id="login-password" type="password" placeholder="Password" autocomplete="current-password"></div>
            </div>
            <div id="login-student-fields" style="display:none;">
                <div class="form-group"><label class="form-label">Student ID Number</label><input id="login-student-id" placeholder="e.g. ALLIED-2025-001" autocomplete="username"></div>
                <div class="form-group"><label class="form-label">Password</label><input id="login-student-password" type="password" placeholder="Password" autocomplete="current-password"></div>
            </div>
            <button class="btn btn-primary" onclick="doLogin()">Login</button>
            <p id="login-error" style="color:var(--red);margin-top:10px;"></p>
        </div>
    </div>

    <!-- Admin Management Overlay Modal -->
    <div id="admin-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
        <div class="modal" id="admin-modal-content"></div>
    </div>

    <footer class="app-footer">
        <span>© <?php echo date('Y'); ?> Allied School Portal · All rights reserved</span>
        <span>Developed by <strong>Syed Muhammad Tayyab</strong></span>
    </footer>

    <!-- Core Javascript Shared Library -->
    <script src="shared.js?v=2"></script>
