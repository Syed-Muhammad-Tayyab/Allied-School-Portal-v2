<?php
// Allied School Portal — Fee Challan Page
// Path: challan.php

$pageTitle = "💳 Fee Challan — Allied School Portal";
include 'includes/header.php';
?>
    <style>
        /* Challan page custom styles */
        .challan-grid { display:grid; grid-template-columns:1.5fr 1fr; gap:20px; align-items:start; }
        .ch-card { background:var(--glass); border:1px solid var(--border); border-radius:16px; padding:22px; }
        .ch-card h3 { font-size:.95em; font-weight:700; color:var(--text); margin-bottom:16px; display:flex; align-items:center; gap:8px; }
        .ch-step-badge { background:var(--accent); color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:.72em; font-weight:800; flex-shrink:0; }
        .ch-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .ch-form-grid .span2 { grid-column:span 2; }
        .ch-label { font-size:.72em; font-weight:700; color:var(--text2); text-transform:uppercase; letter-spacing:.07em; margin-bottom:5px; display:block; }
        .ch-input { width:100%; padding:11px 14px; background:var(--glass2); border:1.5px solid var(--border); border-radius:10px; color:var(--text); font-size:.88em; outline:none; font-family:inherit; transition:border .2s; }
        .ch-input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(41,171,226,.1); }
        .ch-input::placeholder { color:var(--text2); opacity:.6; }
        .class-selector { display:grid; grid-template-columns:repeat(auto-fill,minmax(170px,1fr)); gap:8px; max-height:240px; overflow-y:auto; padding-right:4px; margin-bottom:12px; }
        .class-item { background:var(--glass2); border:1.5px solid var(--border); border-radius:10px; padding:10px 12px; cursor:pointer; transition:all .2s; }
        .class-item:hover { border-color:var(--accent); background:rgba(41,171,226,.08); }
        .class-item.selected { border-color:var(--accent); background:rgba(41,171,226,.12); }
        .class-item-head { display:flex; align-items:center; gap:8px; margin-bottom:6px; }
        .class-item-head input[type=checkbox] { accent-color:var(--accent); width:15px; height:15px; cursor:pointer; }
        .class-item-head strong { font-size:.85em; color:var(--text); }
        .class-item-secs { display:flex; flex-direction:column; gap:4px; padding-left:22px; }
        .class-item-secs label { display:flex; align-items:center; gap:6px; font-size:.75em; color:var(--text2); cursor:pointer; }
        .class-item-secs input[type=checkbox] { accent-color:var(--accent); cursor:pointer; }
        .class-count { font-size:.7em; color:var(--text2); margin-top:4px; padding-left:22px; }
        .ch-stats { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:14px; }
        .ch-stat-tile { background:var(--glass2); border:1px solid var(--border); border-radius:12px; padding:14px; text-align:center; }
        .ch-stat-num { font-size:1.6em; font-weight:800; color:var(--accent); line-height:1; }
        .ch-stat-lbl { font-size:.7em; color:var(--text2); margin-top:4px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; }
        .btn-generate { width:100%; padding:14px; background:linear-gradient(135deg,var(--accent),var(--accent3)); color:#fff; border:none; border-radius:12px; font-family:inherit; font-size:1em; font-weight:700; cursor:pointer; transition:all .25s; margin-top:14px; letter-spacing:.02em; display:flex; align-items:center; justify-content:center; gap:8px; }
        .btn-generate:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(41,171,226,.35); }
        .ch-actions { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; padding:16px; background:var(--glass); border:1px solid var(--border); border-radius:12px; align-items:center; }
        .ch-actions span { color:var(--text2); font-size:.85em; margin-left:auto; }
        #challan-print-area { background:transparent; }
        .challan-slip { width:100%; max-width:900px; margin:0 auto 20px; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 20px rgba(0,0,0,.12); border:1px solid #ddd; page-break-after:always; font-family:'Segoe UI', Arial, sans-serif; }
        .slip-header { background:linear-gradient(135deg,#0a1628,#1a3a6e); color:#fff; padding:14px 22px; display:flex; justify-content:space-between; align-items:center; }
        .sh-left .sh-name { font-size:1.25em; font-weight:800; letter-spacing:.5px; }
        .sh-left .sh-addr { font-size:.72em; opacity:.75; margin-top:2px; }
        .sh-right { text-align:right; }
        .sh-right .sh-month { font-size:.82em; opacity:.85; }
        .sh-right .sh-due { font-size:.72em; opacity:.7; margin-top:2px; }
        .slip-gold-bar { height:3px; background:linear-gradient(to right,#C9A84C,#e8c55a,#C9A84C); }
        .slip-copies { display:grid; grid-template-columns:1fr 1fr 1fr; }
        .slip-copy { padding:14px 12px; border-right:1.5px dashed #ccc; }
        .slip-copy:last-child { border-right:none; }
        .sc-title { text-align:center; font-weight:800; font-size:.78em; padding:5px 8px; border-radius:6px; margin-bottom:10px; background:#f0f6ff; color:#1a2a3a; border:1px solid #dde9f3; }
        .sc-row { display:flex; justify-content:space-between; font-size:.7em; margin-bottom:5px; border-bottom:1px dotted #eee; padding-bottom:3px; }
        .sc-row .sc-k { color:#666; }
        .sc-row .sc-v { font-weight:700; color:#222; text-align:right; max-width:55%; word-break:break-word; }
        .sc-fee { text-align:center; margin:10px 0; padding:8px; background:#e8f5ff; border-radius:7px; border:1px solid #bee3f8; }
        .sc-fee .sc-amt { font-size:1.4em; font-weight:900; color:#29ABE2; }
        .sc-fee .sc-lbl { font-size:.68em; color:#5a7080; margin-top:2px; }
        .sc-fine { color:#e74c3c; font-size:.7em; font-weight:700; text-align:center; margin:5px 0; }
        .sc-bank { background:#f9f9f9; border:1px solid #eee; border-radius:6px; padding:7px 9px; margin:8px 0; font-size:.68em; color:#444; line-height:1.7; }
        .sc-bank strong { color:#1a2a3a; }
        .sc-sig { display:flex; justify-content:space-between; font-size:.64em; color:#999; border-top:1px solid #e0e0e0; padding-top:6px; margin-top:8px; }
        .sc-challan-no { background:#1a3a6e; color:#fff; font-size:.62em; font-weight:700; padding:2px 8px; border-radius:4px; letter-spacing:.5px; display:inline-block; margin-bottom:6px; }
        .slip-footer { background:#f7f8fa; border-top:1px solid #e8e8e8; padding:7px 22px; display:flex; justify-content:space-between; font-size:.65em; color:#999; }
        .auth-guard { text-align:center; padding:60px 20px; max-width:480px; margin:0 auto; }
        @media print {
            #sidebar, #hamburger, .ch-actions, .section-header, .challan-grid { display:none !important; }
            #main-content { margin:0 !important; padding:0 !important; }
            .page-section { padding:0 !important; }
            #challan-print-area { display:block !important; }
            .challan-slip { box-shadow:none; border:1px solid #000; margin:0; border-radius:0; page-break-after:always; }
            .slip-copies { grid-template-columns:1fr 1fr 1fr !important; }
            .slip-copy { border-right:1.5px dashed #000 !important; }
            .slip-copy:last-child { border-right:none !important; }
            @page { size:A4 landscape; margin:6mm; }
            body * { visibility:hidden; }
            #challan-print-area, #challan-print-area * { visibility:visible; }
            #challan-print-area { position:absolute; left:0; top:0; width:100%; }
        }
        @media (max-width:768px) {
            .challan-grid { grid-template-columns:1fr; }
            .ch-form-grid { grid-template-columns:1fr; }
            .ch-form-grid .span2 { grid-column:span 1; }
            .slip-copies { grid-template-columns:1fr; }
            .slip-copy { border-right:none; border-bottom:1.5px dashed #ccc; }
            .slip-copy:last-child { border-bottom:none; }
        }
    </style>

    <div id="main-content">
        <section class="page-section active" id="page-challan">
            <div id="ch-guard" style="display:none;">
                <div class="auth-guard glass-card">
                    <div style="font-size:4em;margin-bottom:16px;">🔐</div>
                    <h3 style="margin-bottom:12px;">Admin Login Required</h3>
                    <p style="color:var(--text2);margin-bottom:20px;">Only admins can generate fee challans.</p>
                    <button class="btn btn-primary" onclick="document.getElementById('login-modal').style.display='flex'">Login as Admin</button>
                </div>
            </div>
            <div id="ch-ui" style="display:none;">
                <div class="section-header">
                    <h2 class="section-title">💳 Fee Challan Generator</h2>
                    <p style="color:var(--text2);font-size:.85em;margin-top:4px;">Generate A4 bank challans · 3 copies per student (Student · School · Bank) · every challan is saved in the database</p>
                </div>
                <div class="tabs" id="ch-tabs">
                    <button class="active" onclick="chTab('new', this)">🖨️ Generate</button>
                    <button onclick="chTab('history', this)">📚 History &amp; Payments</button>
                </div>
                <div id="ch-history" style="display:none;">
                    <div class="stat-bar" id="ch-hist-stats" style="margin-bottom:16px;"></div>
                    <div class="glass-card">
                        <div class="toolbar">
                            <input id="h-q" placeholder="🔍 Student, ID or challan #" oninput="debouncedHistory()">
                            <select id="h-status" onchange="loadHistory()"><option value="">All</option><option value="unpaid">Unpaid</option><option value="paid">Paid</option></select>
                            <select id="h-month" onchange="loadHistory()"><option value="">All months</option></select>
                            <button class="btn btn-ghost btn-sm" onclick="exportHistory()"><i class="fa-solid fa-download"></i> Export CSV</button>
                        </div>
                        <div class="table-wrap"><table class="data-table">
                            <thead><tr><th>Challan #</th><th>Student</th><th>Class</th><th>Month</th><th>Amount</th><th>Due</th><th>Status</th><th></th></tr></thead>
                            <tbody id="h-rows"><tr><td colspan="8" style="text-align:center;padding:20px;">Loading…</td></tr></tbody>
                        </table></div>
                    </div>
                </div>
                <div id="ch-new">
                <div class="challan-grid">
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div class="ch-card">
                            <h3><span class="ch-step-badge">1</span> Select Classes &amp; Sections</h3>
                            <div class="class-selector" id="ch-class-grid">
                                <div style="color:var(--text2);font-size:.85em;padding:12px;">Loading classes…</div>
                            </div>
                            <div style="font-size:.78em;color:var(--text2);">
                                ✅ Selected: <strong id="ch-selected-count">0</strong> section(s) ·
                                <strong id="ch-selected-students">0</strong> active student(s)
                            </div>
                        </div>
                        <div class="ch-card">
                            <h3><span class="ch-step-badge">2</span> Challan Details</h3>
                            <div class="ch-form-grid">
                                <div>
                                    <label class="ch-label">Fee Amount (PKR) *</label>
                                    <input class="ch-input" type="number" id="ch-amount" placeholder="5000" min="0">
                                </div>
                                <div>
                                    <label class="ch-label">Due Date</label>
                                    <input class="ch-input" type="date" id="ch-due">
                                </div>
                                <div>
                                    <label class="ch-label">Bank Name *</label>
                                    <input class="ch-input" type="text" id="ch-bank" placeholder="HBL / MCB / UBL">
                                </div>
                                <div>
                                    <label class="ch-label">Account Number *</label>
                                    <input class="ch-input" type="text" id="ch-account" placeholder="0123-4567890123">
                                </div>
                                <div class="span2">
                                    <label class="ch-label">Account Title / Owner</label>
                                    <input class="ch-input" type="text" id="ch-owner" placeholder="Allied School Education Trust">
                                </div>
                                <div>
                                    <label class="ch-label">Fee Month</label>
                                    <input class="ch-input" type="text" id="ch-month" placeholder="May 2025">
                                </div>
                                <div>
                                    <label class="ch-label">Late Fine (PKR)</label>
                                    <input class="ch-input" type="number" id="ch-fine" placeholder="0" min="0">
                                </div>
                                <label class="span2" style="display:flex;gap:8px;align-items:center;font-size:.8em;color:var(--text2);cursor:pointer;">
                                    <input type="checkbox" id="ch-skip" checked style="accent-color:var(--accent);"> Skip students who already have a challan for this month
                                </label>
                            </div>
                            <button class="btn-generate" onclick="generateChallan()">
                                🖨️ Generate Challans
                            </button>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div class="ch-card">
                            <h3>🏫 School Information</h3>
                            <div style="display:flex;flex-direction:column;gap:12px;">
                                <div>
                                    <label class="ch-label">School Name</label>
                                    <input class="ch-input" type="text" id="sch-name" placeholder="Allied School">
                                </div>
                                <div>
                                    <label class="ch-label">Address</label>
                                    <input class="ch-input" type="text" id="sch-addr" placeholder="Lahore, Pakistan">
                                </div>
                                <div>
                                    <label class="ch-label">Phone</label>
                                    <input class="ch-input" type="text" id="sch-phone" placeholder="+92-42-...">
                                </div>
                                <div>
                                    <label class="ch-label">Principal</label>
                                    <input class="ch-input" type="text" id="sch-principal" placeholder="Mr. / Ms. ...">
                                </div>
                                <p style="font-size:.75em;color:var(--text2);margin:0;">Bank, account and title entered in step 2 are also remembered when you save.</p>
                                <button class="btn btn-ghost" style="padding:10px;" onclick="saveSchoolInfo()">💾 Save School Info</button>
                            </div>
                        </div>
                        <div class="ch-card">
                            <h3>📊 Quick Stats</h3>
                            <div class="ch-stats" id="ch-stats"></div>
                        </div>
                    </div>
                </div>
                <div id="ch-preview-wrap" style="display:none; margin-top:24px;">
                    <div class="ch-actions">
                        <button class="btn btn-primary" onclick="window.print()">🖨️ Print All Challans</button>
                        <button class="btn btn-ghost" onclick="window.print()">💾 Save as PDF (choose “Save as PDF” in the print dialog)</button>
                        <button class="btn btn-ghost btn-sm" onclick="clearChallans()">✕ Clear</button>
                        <span id="ch-count-info"></span>
                    </div>
                    <div id="challan-print-area"></div>
                </div>
                </div><!-- /#ch-new -->
            </div>
        </section>
    </div>

<?php include 'includes/footer.php'; ?>
    <script>
        window.addEventListener('load', function() {
            initPage('challan', checkAuth);
        });

        function checkAuth() {
            const ok = isLoggedIn() && hasPerm('fee');
            document.getElementById('ch-guard').style.display = ok ? 'none' : 'block';
            document.getElementById('ch-ui').style.display = ok ? 'block' : 'none';
            if (ok) initChallan();
        }

        function initChallan() {
            loadSchoolInfo();
            buildClassGrid();
            renderStats();
            const dueDate = new Date(Date.now() + 15 * 86400000).toISOString().split('T')[0];
            if (!document.getElementById('ch-due').value) document.getElementById('ch-due').value = dueDate;
            if (!document.getElementById('ch-month').value) {
                document.getElementById('ch-month').value = new Date().toLocaleString('en-US', { month: 'long', year: 'numeric' });
            }
            if (location.hash === '#history') chTab('history', document.querySelectorAll('#ch-tabs button')[1]);
        }

        function chTab(tab, btn) {
            document.querySelectorAll('#ch-tabs button').forEach(b => b.classList.toggle('active', b === btn));
            document.getElementById('ch-new').style.display = tab === 'new' ? 'block' : 'none';
            document.getElementById('ch-history').style.display = tab === 'history' ? 'block' : 'none';
            history.replaceState(null, '', tab === 'history' ? '#history' : location.pathname);
            if (tab === 'history') loadHistory();
        }

        // ---------- School info (stored in MySQL settings table) ----------
        function loadSchoolInfo() {
            const si = getStore('school_info') || {};
            const set = (id, v) => { const el = document.getElementById(id); if (el && !el.value) el.value = v || ''; };
            set('sch-name', si.name || 'Allied School');
            set('sch-addr', si.addr || '');
            set('sch-phone', si.phone);
            set('sch-principal', si.principal);
            set('ch-bank', si.bank);
            set('ch-account', si.account);
            set('ch-owner', si.owner);
        }

        function saveSchoolInfo() {
            const v = id => document.getElementById(id).value.trim();
            api('api/settings.php?action=school_info', {
                name: v('sch-name') || 'Allied School', addr: v('sch-addr'), phone: v('sch-phone'), principal: v('sch-principal'),
                bank: v('ch-bank'), account: v('ch-account'), owner: v('ch-owner')
            }).then(res => {
                if (res.success) { window.alliedData.school_info = res.school_info; toast('School info saved to the database.'); }
                else toast(res.error || 'Could not save school info.', 'error');
            });
        }

        function renderStats() {
            const all = getStore('students') || [];
            const active = all.filter(s => s.status !== 'inactive');
            const depts = getStore('departments') || [];
            const c = getStore('counts') || {};
            document.getElementById('ch-stats').innerHTML = `
                <div class="ch-stat-tile"><div class="ch-stat-num">${active.length}</div><div class="ch-stat-lbl">Active Students</div></div>
                <div class="ch-stat-tile"><div class="ch-stat-num">${depts.length}</div><div class="ch-stat-lbl">Classes</div></div>
                <div class="ch-stat-tile"><div class="ch-stat-num">${c.challans_unpaid || 0}</div><div class="ch-stat-lbl">Unpaid Challans</div></div>
                <div class="ch-stat-tile"><div class="ch-stat-num" style="font-size:1.05em;">${fmtPKR(c.fee_collected)}</div><div class="ch-stat-lbl">Collected</div></div>`;
        }

        // ---------- Class / section picker ----------
        function studentsIn(deptId, sec) {
            return (getStore('students') || []).filter(s => String(s.classId) === String(deptId) && s.status !== 'inactive' &&
                (sec === 'All' || (s.section || 'All') === sec));
        }

        function buildClassGrid() {
            const depts = getStore('departments') || [];
            const grid = document.getElementById('ch-class-grid');
            if (!depts.length) {
                grid.innerHTML = '<p style="color:var(--text2);font-size:.85em;grid-column:1/-1;">No classes found. Please add classes from the dashboard first.</p>';
                return;
            }
            grid.innerHTML = depts.map(dept => {
                const deptStudents = studentsIn(dept.id, 'All');
                const named = [...new Set(deptStudents.map(s => s.section).filter(x => x && x !== 'All'))].sort();
                // "All" means every student of the class; named sections narrow it down
                const sections = named.length ? named : ['All'];
                const secHtml = sections.map(sec => {
                    const cnt = studentsIn(dept.id, sec).length;
                    return `<label>
                        <input type="checkbox" class="sec-chk" data-dept="${dept.id}" data-sec="${esc(sec)}" onchange="updateSelCount()">
                        ${sec === 'Boys' ? '👦' : sec === 'Girls' ? '👧' : '👥'} ${esc(sec)} <span style="color:var(--text2);">(${cnt})</span>
                    </label>`;
                }).join('');
                const unsectioned = named.length ? deptStudents.filter(s => !s.section || s.section === 'All').length : 0;
                return `<div class="class-item" id="ci-${dept.id}">
                    <div class="class-item-head">
                        <input type="checkbox" class="dept-chk" data-dept="${dept.id}" onchange="toggleDept('${dept.id}',this.checked)" title="Select all sections">
                        <strong>${esc(dept.name)}</strong>
                    </div>
                    <div class="class-item-secs" id="secs-${dept.id}">${secHtml}</div>
                    <div class="class-count">${deptStudents.length} active${unsectioned ? ` · ${unsectioned} without section (select the class to include)` : ''}</div>
                </div>`;
            }).join('');
            updateSelCount();
        }

        function toggleDept(deptId, checked) {
            document.querySelectorAll(`.sec-chk[data-dept="${deptId}"]`).forEach(el => el.checked = checked);
            updateSelCount();
        }

        // Turns the ticked boxes into [{classId, section}] — a fully ticked class becomes section "All"
        function currentSelections() {
            const out = [];
            document.querySelectorAll('.dept-chk').forEach(dc => {
                const secs = [...document.querySelectorAll(`.sec-chk[data-dept="${dc.dataset.dept}"]`)];
                const ticked = secs.filter(s => s.checked);
                if (!ticked.length) return;
                if (ticked.length === secs.length) out.push({ classId: +dc.dataset.dept, section: 'All' });
                else ticked.forEach(t => out.push({ classId: +dc.dataset.dept, section: t.dataset.sec }));
            });
            return out;
        }

        function updateSelCount() {
            const sel = currentSelections();
            const ids = new Set();
            sel.forEach(p => studentsIn(p.classId, p.section).forEach(s => ids.add(s.idNumber)));
            document.getElementById('ch-selected-count').textContent = document.querySelectorAll('.sec-chk:checked').length;
            document.getElementById('ch-selected-students').textContent = ids.size;
            document.querySelectorAll('.dept-chk').forEach(dc => {
                const secs = [...document.querySelectorAll(`.sec-chk[data-dept="${dc.dataset.dept}"]`)];
                const n = secs.filter(s => s.checked).length;
                dc.checked = secs.length > 0 && n === secs.length;
                dc.indeterminate = n > 0 && n < secs.length;
                document.getElementById('ci-' + dc.dataset.dept)?.classList.toggle('selected', n > 0);
            });
        }

        // ---------- Generate (saved in MySQL, then rendered for print) ----------
        function generateChallan() {
            const v = id => document.getElementById(id).value.trim();
            const body = {
                amount: parseInt(v('ch-amount'), 10), fine: parseInt(v('ch-fine'), 10) || 0, dueDate: v('ch-due'),
                bank: v('ch-bank'), account: v('ch-account'), owner: v('ch-owner'), month: v('ch-month'),
                skipExisting: document.getElementById('ch-skip').checked, selections: currentSelections()
            };
            if (!body.amount || body.amount <= 0) return toast('Please enter a valid fee amount.', 'error');
            if (!body.bank) return toast('Bank name is required.', 'error');
            if (!body.account) return toast('Account number is required.', 'error');
            if (!body.selections.length) return toast('Please select at least one class/section.', 'error');

            const btn = document.querySelector('.btn-generate');
            btn.disabled = true; btn.textContent = '⏳ Generating…';
            api('api/challans.php?action=generate', body).then(res => {
                btn.disabled = false; btn.innerHTML = '🖨️ Generate Challans';
                if (!res.success) return toast(res.error || 'Could not generate challans.', 'error');
                renderSlips(res.challans.map(c => Object.assign(c, { amount: body.amount, fine: body.fine, dueDate: body.dueDate,
                    bank: body.bank, account: body.account, owner: body.owner, month: body.month })));
                toast(`${res.challans.length} challan(s) saved to the database.`);
                initPage('challan', function () { renderStats(); });
            });
        }

        function slipHtml(c) {
            const si = getStore('school_info') || {};
            const schName = document.getElementById('sch-name').value.trim() || si.name || 'Allied School';
            const schAddr = document.getElementById('sch-addr').value.trim() || si.addr || '';
            const schPhone = document.getElementById('sch-phone').value.trim() || si.phone || '';
            const fmtDue = c.dueDate ? new Date(c.dueDate + 'T00:00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
            const fine = parseInt(c.fine, 10) || 0;
            const makeCopy = (copyTitle, sigLabel) => `
                <div class="slip-copy">
                    <div class="sc-challan-no">${esc(c.challanNo)}</div>
                    <div class="sc-title">${copyTitle}</div>
                    <div class="sc-row"><span class="sc-k">Student</span><span class="sc-v">${esc(c.name)}</span></div>
                    <div class="sc-row"><span class="sc-k">Father</span><span class="sc-v">${esc(c.fatherName || '—')}</span></div>
                    <div class="sc-row"><span class="sc-k">Class</span><span class="sc-v">${esc(c.className)}${c.section && c.section !== 'All' ? ' — ' + esc(c.section) : ''}</span></div>
                    <div class="sc-row"><span class="sc-k">Student ID</span><span class="sc-v">${esc(c.studentId)}</span></div>
                    <div class="sc-row"><span class="sc-k">Roll #</span><span class="sc-v">${esc(c.roll || '—')}</span></div>
                    <div class="sc-fee"><div class="sc-amt">${fmtPKR(c.amount)}</div><div class="sc-lbl">${esc(c.month || 'Monthly Fee')}</div></div>
                    ${fine ? `<div class="sc-fine">⚠️ After due date: ${fmtPKR(c.amount + fine)}</div>` : ''}
                    <div class="sc-bank"><strong>Bank:</strong> ${esc(c.bank)}<br><strong>A/C:</strong> ${esc(c.account)}<br>
                        <strong>Title:</strong> ${esc(c.owner || schName)}<br><strong>Due:</strong> ${fmtDue}</div>
                    <div class="sc-sig"><span>${sigLabel}: ___________</span><span>Date: __________</span></div>
                </div>`;
            return `<div class="challan-slip">
                <div class="slip-header">
                    <div class="sh-left"><div class="sh-name">${esc(schName.toUpperCase())}</div><div class="sh-addr">${esc(schAddr)}${schPhone ? ' · ' + esc(schPhone) : ''}</div></div>
                    <div class="sh-right"><div class="sh-month">Fee Challan — ${esc(c.month || '')}</div><div class="sh-due">Due Date: ${fmtDue}</div></div>
                </div>
                <div class="slip-gold-bar"></div>
                <div class="slip-copies">${makeCopy('📋 Student Copy', 'Parent Sig')}${makeCopy('🏫 School Copy', 'Accountant')}${makeCopy('🏦 Bank Copy', 'Cashier')}</div>
                <div class="slip-footer"><span>Computer-generated challan — verify with challan # ${esc(c.challanNo)}</span><span>${fine ? 'Late fine: ' + fmtPKR(fine) : 'Pay on or before due date'}</span></div>
            </div>`;
        }

        function renderSlips(list) {
            document.getElementById('challan-print-area').innerHTML = list.map(slipHtml).join('');
            document.getElementById('ch-preview-wrap').style.display = 'block';
            document.getElementById('ch-count-info').textContent = `✅ ${list.length} challan${list.length !== 1 ? 's' : ''} ready to print`;
            document.getElementById('ch-preview-wrap').scrollIntoView({ behavior: 'smooth' });
        }

        function clearChallans() {
            document.getElementById('ch-preview-wrap').style.display = 'none';
            document.getElementById('challan-print-area').innerHTML = '';
            document.querySelectorAll('.sec-chk,.dept-chk').forEach(el => { el.checked = false; el.indeterminate = false; });
            updateSelCount();
        }

        // ---------- History & payments ----------
        let histRows = [];
        let _histTimer = null;
        function debouncedHistory() { clearTimeout(_histTimer); _histTimer = setTimeout(loadHistory, 300); }

        function loadHistory() {
            const p = new URLSearchParams({ action: 'list' });
            const st = document.getElementById('h-status').value, mo = document.getElementById('h-month').value, q = document.getElementById('h-q').value.trim();
            if (st) p.set('status', st);
            if (mo) p.set('month', mo);
            if (q) p.set('q', q);
            fetch('api/challans.php?' + p.toString()).then(r => r.json()).then(res => {
                if (!res.success) return toast(res.error, 'error');
                histRows = res.challans;
                const sel = document.getElementById('h-month');
                const keep = sel.value;
                sel.innerHTML = '<option value="">All months</option>' + res.months.map(m => `<option ${m === keep ? 'selected' : ''}>${esc(m)}</option>`).join('');
                const paid = histRows.filter(r => r.status === 'paid');
                document.getElementById('ch-hist-stats').innerHTML = `
                    <div class="stat-box"><div class="stat-num">${histRows.length}</div><div class="stat-label">Challans (filtered)</div></div>
                    <div class="stat-box"><div class="stat-num">${paid.length}</div><div class="stat-label">Paid</div></div>
                    <div class="stat-box"><div class="stat-num">${histRows.length - paid.length}</div><div class="stat-label">Unpaid</div></div>
                    <div class="stat-box"><div class="stat-num">${fmtPKR(paid.reduce((a, r) => a + r.amount, 0))}</div><div class="stat-label">Collected</div></div>`;
                document.getElementById('h-rows').innerHTML = histRows.map(r => `<tr>
                    <td><code>${esc(r.challan_no)}</code></td>
                    <td><strong>${esc(r.student_name)}</strong><br><small style="color:var(--text2);">${esc(r.student_id)}</small></td>
                    <td>${esc(r.class_name || '')}${r.section && r.section !== 'All' ? ' — ' + esc(r.section) : ''}</td>
                    <td>${esc(r.fee_month || '—')}</td><td>${fmtPKR(r.amount)}</td><td>${esc(r.due_date || '—')}</td>
                    <td><span class="status-pill ${r.status === 'paid' ? 'on' : 'off'}">${r.status === 'paid' ? 'Paid' : 'Unpaid'}</span>${r.paid_at ? `<br><small style="color:var(--text2);">${esc(r.paid_at)}</small>` : ''}</td>
                    <td class="row-actions">
                        <button class="btn btn-sm ${r.status === 'paid' ? 'btn-ghost' : 'btn-success'}" onclick="setPaid(${r.id}, '${r.status === 'paid' ? 'unpaid' : 'paid'}')">${r.status === 'paid' ? 'Undo' : '✔ Paid'}</button>
                        <button class="btn btn-sm btn-ghost" title="Re-print" onclick="reprint(${r.id})"><i class="fa-solid fa-print"></i></button>
                        <button class="btn btn-sm btn-danger" title="Delete" onclick="deleteChallan(${r.id})"><i class="fa-solid fa-trash"></i></button>
                    </td></tr>`).join('') || '<tr><td colspan="8" style="text-align:center;color:var(--text2);padding:24px;">No challans found.</td></tr>';
            });
        }

        function setPaid(id, status) {
            api('api/challans.php?action=status', { id, status }).then(r => {
                if (!r.success) return toast(r.error, 'error');
                toast(status === 'paid' ? 'Marked as paid.' : 'Marked as unpaid.');
                loadHistory();
                initPage('challan', function () { renderStats(); });
            });
        }

        function deleteChallan(id) {
            if (!confirm('Delete this challan record?')) return;
            api('api/challans.php?action=delete', { id }).then(r => r.success ? loadHistory() : toast(r.error, 'error'));
        }

        function reprint(id) {
            const r = histRows.find(x => x.id === id);
            if (!r) return;
            const stu = (getStore('students') || []).find(s => s.idNumber === r.student_id) || {};
            chTab('new', document.querySelectorAll('#ch-tabs button')[0]);
            renderSlips([{ challanNo: r.challan_no, studentId: r.student_id, name: r.student_name, fatherName: stu.fatherName, roll: stu.roll || r.student_id,
                className: r.class_name, section: r.section, amount: r.amount, fine: r.fine, dueDate: r.due_date, bank: r.bank, account: r.account_no,
                owner: r.account_title, month: r.fee_month }]);
        }

        function exportHistory() {
            downloadCSV('fee-challans.csv', [['challan', 'student id', 'student', 'class', 'section', 'month', 'amount', 'fine', 'due', 'status', 'paid at'],
                ...histRows.map(r => [r.challan_no, r.student_id, r.student_name, r.class_name, r.section, r.fee_month, r.amount, r.fine, r.due_date, r.status, r.paid_at || ''])]);
        }
    </script>
</body>
</html>
