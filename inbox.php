<?php
// Allied School Portal — Inbox (Admission Applications + Contact Messages)
// Path: inbox.php

$pageTitle = "📥 Inbox — Allied School Portal";
include 'includes/header.php';
?>

    <div id="main-content">
        <section class="page-section active" id="page-inbox">
            <div class="section-header"><h2 class="section-title">📥 Inbox</h2></div>
            <div id="inbox-container"></div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        let inboxTab = (location.hash === '#messages') ? 'messages' : 'applications';
        let inboxData = { applications: [], messages: [] };

        function renderInbox() {
            const box = document.getElementById('inbox-container');
            if (!isLoggedIn()) {
                box.innerHTML = '<div class="empty-state"><div class="empty-icon">🔐</div><p>Admin login required.</p></div>';
                return;
            }
            const canApps = hasPerm('admission');
            if (!canApps) inboxTab = 'messages';
            const c = getStore('counts') || {};
            box.innerHTML = `
              <div class="tabs">
                ${canApps ? `<button class="${inboxTab === 'applications' ? 'active' : ''}" onclick="switchInbox('applications')">📝 Applications (${c.applications_pending || 0} pending)</button>` : ''}
                <button class="${inboxTab === 'messages' ? 'active' : ''}" onclick="switchInbox('messages')">✉️ Messages (${c.messages_unread || 0} unread)</button>
              </div>
              <div class="glass-card"><div class="toolbar">
                <input id="ib-search" placeholder="🔍 Search…" oninput="drawInbox()">
                ${inboxTab === 'applications' ? `<select id="ib-status" onchange="drawInbox()"><option value="">All statuses</option><option>pending</option><option>reviewed</option><option>accepted</option><option>rejected</option></select>
                <button class="btn btn-ghost btn-sm" onclick="exportApplications()"><i class="fa-solid fa-download"></i> Export CSV</button>` : ''}
              </div><div id="ib-list">Loading…</div></div>`;
            loadInbox();
        }

        function switchInbox(tab) { inboxTab = tab; location.hash = tab; renderInbox(); }

        function loadInbox() {
            const url = inboxTab === 'applications' ? 'api/applications.php?action=list' : 'api/messages.php?action=list';
            fetch(url).then(r => r.json()).then(res => {
                if (!res.success) { document.getElementById('ib-list').innerHTML = `<p style="color:var(--red);">${esc(res.error)}</p>`; return; }
                inboxData[inboxTab] = res.applications || res.messages || [];
                drawInbox();
            });
        }

        function drawInbox() {
            const q = (document.getElementById('ib-search')?.value || '').toLowerCase();
            const list = document.getElementById('ib-list');
            if (inboxTab === 'applications') {
                const st = document.getElementById('ib-status')?.value || '';
                const rows = inboxData.applications.filter(a => (!st || a.status === st) &&
                    (!q || [a.student_name, a.father_name, a.phone, a.email, a.class_applied].join(' ').toLowerCase().includes(q)));
                list.innerHTML = rows.length ? `<div class="table-wrap"><table class="data-table">
                  <thead><tr><th>Ref</th><th>Student</th><th>Class</th><th>Contact</th><th>Received</th><th>Status</th><th></th></tr></thead>
                  <tbody>${rows.map(a => `<tr>
                    <td><code>APP-${String(a.id).padStart(5, '0')}</code></td>
                    <td><strong>${esc(a.student_name)}</strong><br><small style="color:var(--text2);">${esc(a.father_name ? 'S/D/o ' + a.father_name : '')}${a.dob ? ' · DOB ' + esc(a.dob) : ''}</small>
                      ${a.previous_school ? `<br><small style="color:var(--text2);">Prev: ${esc(a.previous_school)}</small>` : ''}
                      ${a.message ? `<div class="msg-body">${esc(a.message)}</div>` : ''}</td>
                    <td>${esc(a.class_applied)}</td>
                    <td><a href="tel:${esc(a.phone)}" style="color:var(--accent2);">${esc(a.phone)}</a>${a.email ? `<br><a href="mailto:${esc(a.email)}" style="color:var(--accent2);">${esc(a.email)}</a>` : ''}${a.address ? `<br><small>${esc(a.address)}</small>` : ''}</td>
                    <td><small>${esc(a.created_at)}</small></td>
                    <td><select onchange="setAppStatus(${a.id}, this.value)">${['pending', 'reviewed', 'accepted', 'rejected'].map(s => `<option ${a.status === s ? 'selected' : ''}>${s}</option>`).join('')}</select></td>
                    <td class="row-actions">${a.status === 'accepted' && hasPerm('student_management') ? `<button class="btn btn-sm btn-success" title="Create student account" onclick="enrollFromApp(${a.id})"><i class="fa-solid fa-user-plus"></i></button>` : ''}
                      <button class="btn btn-sm btn-danger" onclick="deleteApp(${a.id})"><i class="fa-solid fa-trash"></i></button></td>
                  </tr>`).join('')}</tbody></table></div>`
                    : '<div class="empty-state"><div class="empty-icon">📭</div><p>No applications yet. Parents can apply from the Admissions page.</p></div>';
            } else {
                const rows = inboxData.messages.filter(m => !q || [m.name, m.email, m.phone, m.subject, m.body].join(' ').toLowerCase().includes(q));
                list.innerHTML = rows.length ? `<div class="table-wrap"><table class="data-table">
                  <thead><tr><th>From</th><th>Message</th><th>Received</th><th></th></tr></thead>
                  <tbody>${rows.map(m => `<tr class="${m.is_read ? '' : 'unread'}">
                    <td><strong>${esc(m.name)}</strong>${m.email ? `<br><a href="mailto:${esc(m.email)}" style="color:var(--accent2);">${esc(m.email)}</a>` : ''}${m.phone ? `<br><small>${esc(m.phone)}</small>` : ''}</td>
                    <td>${m.subject ? `<strong>${esc(m.subject)}</strong>` : ''}<div class="msg-body">${esc(m.body)}</div></td>
                    <td><small>${esc(m.created_at)}</small></td>
                    <td class="row-actions">${m.is_read ? '' : `<button class="btn btn-sm btn-ghost" title="Mark as read" onclick="readMsg(${m.id})"><i class="fa-solid fa-check"></i></button>`}
                      <button class="btn btn-sm btn-danger" onclick="deleteMsg(${m.id})"><i class="fa-solid fa-trash"></i></button></td>
                  </tr>`).join('')}</tbody></table></div>`
                    : '<div class="empty-state"><div class="empty-icon">📭</div><p>No messages yet. Visitors can write from the Contact section on the home page.</p></div>';
            }
        }

        function afterChange() { initPage('inbox', renderInbox); }
        function setAppStatus(id, status) { api('api/applications.php?action=status', { id, status }).then(r => r.success ? (toast('Status updated.'), afterChange()) : toast(r.error, 'error')); }
        function deleteApp(id) { if (confirm('Delete this application?')) api('api/applications.php?action=delete', { id }).then(r => r.success ? afterChange() : toast(r.error, 'error')); }
        function readMsg(id) { api('api/messages.php?action=read', { id }).then(r => r.success ? afterChange() : toast(r.error, 'error')); }
        function deleteMsg(id) { if (confirm('Delete this message?')) api('api/messages.php?action=delete', { id }).then(r => r.success ? afterChange() : toast(r.error, 'error')); }

        // Accepted application → pre-filled "new student" form
        function enrollFromApp(id) {
            const a = inboxData.applications.find(x => x.id === id);
            if (!a) return;
            openAddStudentForm();
            const cls = (getStore('departments') || []).find(d => d.name.toLowerCase() === String(a.class_applied).toLowerCase());
            document.getElementById('stud-name').value = a.student_name || '';
            document.getElementById('stud-father').value = a.father_name || '';
            document.getElementById('stud-phone').value = a.phone || '';
            document.getElementById('stud-address').value = a.address || '';
            if (cls) document.getElementById('stud-class').value = cls.id;
        }

        function exportApplications() {
            downloadCSV('admission-applications.csv', [['ref', 'student', 'father', 'dob', 'class', 'phone', 'email', 'address', 'previous school', 'status', 'received'],
                ...inboxData.applications.map(a => ['APP-' + String(a.id).padStart(5, '0'), a.student_name, a.father_name, a.dob, a.class_applied, a.phone, a.email, a.address, a.previous_school, a.status, a.created_at])]);
        }

        window.addEventListener('load', function() {
            initPage('inbox', renderInbox);
        });
    </script>
</body>
</html>
