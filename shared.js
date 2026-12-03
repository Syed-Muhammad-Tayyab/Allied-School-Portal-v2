// ==========================================================
// Allied School Portal — shared front-end library
// Developed by Syed Muhammad Tayyab
// ==========================================================

// ---------- Core helpers: CSRF-aware fetch, escaping, toasts ----------
(function () {
    const nativeFetch = window.fetch.bind(window);
    window.fetch = function (url, opts) {
        opts = opts || {};
        if (typeof url === 'string' && url.indexOf('api/') === 0) {
            opts.credentials = 'same-origin';
            opts.headers = Object.assign({}, opts.headers || {});
            if (window.csrfToken) opts.headers['X-CSRF-Token'] = window.csrfToken;
        }
        return nativeFetch(url, opts).then(function (res) {
            if (res.status === 419) toast('Session expired — please refresh the page.', 'error');
            return res;
        });
    };
})();

function esc(v) {
    return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function toast(msg, type) {
    let box = document.getElementById('toast-box');
    if (!box) { box = document.createElement('div'); box.id = 'toast-box'; document.body.appendChild(box); }
    const t = document.createElement('div');
    t.className = 'toast ' + (type || 'success');
    t.textContent = msg;
    box.appendChild(t);
    setTimeout(() => { t.classList.add('hide'); setTimeout(() => t.remove(), 400); }, 3200);
}

function api(url, body) {
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body || {})
    }).then(r => r.json()).catch(() => ({ success: false, error: 'Connection error. Is the server running?' }));
}

function fmtPKR(n) { return 'PKR ' + (parseInt(n, 10) || 0).toLocaleString('en-PK'); }



function setTheme(theme) {
    document.body.setAttribute('data-theme', theme);
    localStorage.setItem('allied_theme', theme);
    document.querySelectorAll('.theme-btn').forEach(b => b.classList.toggle('active-theme', b.getAttribute(
        'data-theme') === theme));
}
document.querySelectorAll('.theme-btn').forEach(b => b.addEventListener('click', () => setTheme(b.getAttribute(
    'data-theme'))));
const _savedTheme = localStorage.getItem('allied_theme');
const _allThemes = ['light', 'dark'];
if (_savedTheme && _allThemes.includes(_savedTheme)) setTheme(_savedTheme);
else setTheme('light');

// ── Theme panel toggle ──────────────────────────────────────────────
function toggleThemesPanel() {
    const panel  = document.getElementById('themes-panel');
    const btn    = document.getElementById('themes-toggle-btn');
    const arrow  = document.getElementById('themes-arrow');
    if (!panel) return;
    const open = panel.classList.toggle('visible');
    if (btn)   btn.classList.toggle('open', open);
    if (arrow) arrow.textContent = open ? '▴' : '▾';
}

// Auto-open panel if saved theme exists
(function() {
    const t = localStorage.getItem('allied_theme');
    if (t) {
        // Always open theme panel if any saved theme exists
        const panel = document.getElementById('themes-panel');
        const btn   = document.getElementById('themes-toggle-btn');
        const arrow = document.getElementById('themes-arrow');
        if (panel) panel.classList.add('visible');
        if (btn)   btn.classList.add('open');
        if (arrow) arrow.textContent = '▴';
    }
})();
// ========== SERVER STORAGE BRIDGE (replaces LocalStorage) ==========
const PRE = 'allied_';
window.alliedData = {}; // Global container populated asynchronously by PHP API

function getStore(k) {
    if (k === 'currentUser') return window.currentUser;
    if (k === 'currentStudent') return window.currentStudent;
    return (window.alliedData && window.alliedData[k]) ? window.alliedData[k] : null;
}

function setStore(k, v) {
    if (k === 'currentUser') { window.currentUser = v; return; }
    if (k === 'currentStudent') { window.currentStudent = v; return; }
    if (!window.alliedData) window.alliedData = {};
    window.alliedData[k] = v;
}

const MAX_IMG = 2 * 1024 * 1024,
    MAX_FILE = 8 * 1024 * 1024;

// ========== AUTH SYSTEM ==========
let currentLoginType = 'admin'; // 'admin' or 'student'

function setLoginType(type) {
    currentLoginType = type;
    document.querySelectorAll('#login-type-tabs button').forEach(b => b.classList.remove('active-tab'));
    const loginTabs = document.querySelectorAll('#login-type-tabs button');
    if (loginTabs.length > 0) {
        loginTabs[0].classList.toggle('active-tab', type === 'admin');
        loginTabs[1].classList.toggle('active-tab', type === 'student');
    }
    const adminFields = document.getElementById('login-admin-fields');
    const studFields = document.getElementById('login-student-fields');
    if (adminFields) adminFields.style.display = type === 'admin' ? 'block' : 'none';
    if (studFields) studFields.style.display = type === 'student' ? 'block' : 'none';
    const errEl = document.getElementById('login-error');
    if (errEl) errEl.innerText = '';
}

function getUser() { return getStore('currentUser'); }
function setUser(u) { setStore('currentUser', u); }
function getStudentUser() { return getStore('currentStudent'); }
function setStudentUser(s) { setStore('currentStudent', s); }
function isLoggedIn() { return !!getUser(); }
function isStudentLoggedIn() { return !!getStudentUser(); }
function isHeadAdmin() { const u = getUser(); return u && u.role === 'head_admin'; }
function hasPerm(s) {
    const u = getUser();
    if (!u) return false;
    if (u.role === 'head_admin') return true;
    return (u.permissions || []).includes(s) || (u.permissions || []).includes('all');
}

window.doLogin = function() {
    const errEl = document.getElementById('login-error');
    if (errEl) errEl.innerText = '';

    const payload = { loginType: currentLoginType };
    if (currentLoginType === 'admin') {
        payload.username = document.getElementById('login-username').value.trim();
        payload.password = document.getElementById('login-password').value;
    } else {
        payload.studentId = document.getElementById('login-student-id').value.trim();
        payload.password = document.getElementById('login-student-password').value;
    }

    fetch('api/auth.php?action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            if (res.csrf) window.csrfToken = res.csrf;
            if (currentLoginType === 'admin') {
                window.currentUser = res.user;
                window.currentStudent = null;
            } else {
                window.currentStudent = res.student;
                window.currentUser = null;
            }
            const modal = document.getElementById('login-modal');
            if (modal) modal.style.display = 'none';
            // Reload so every page re-renders with the new role's data
            const curPage = window.location.pathname.split('/').pop();
            if (!curPage || curPage === 'index.php') { window.location.href = 'dashboard.php'; }
            else { window.location.reload(); }
        } else {
            if (errEl) errEl.innerText = res.error || 'Invalid credentials';
        }
    })
    .catch(err => {
        console.error("Login request failed:", err);
        if (errEl) errEl.innerText = 'Connection error. Please try again.';
    });
};

window.doLogout = function() {
    fetch('api/auth.php?action=logout')
    .then(res => res.json())
    .then(res => {
        window.currentUser = null;
        window.currentStudent = null;
        updateSidebarForAuth();
        window.location.href = 'index.php';
    })
    .catch(err => {
        window.currentUser = null;
        window.currentStudent = null;
        updateSidebarForAuth();
        window.location.href = 'index.php';
    });
};

function updateSidebarForAuth() {
    const badge = document.getElementById('sidebar-role-badge');
    const show = (sel, on) => document.querySelectorAll(sel).forEach(l => l.style.display = on ? 'flex' : 'none');
    const authBtn = document.getElementById('sidebar-auth-btn');
    if (!badge) return;

    show('.nav-link', true);
    if (isStudentLoggedIn()) {
        badge.textContent = 'Student';
        badge.style.background = 'var(--green)';
        show('#nav-students, #nav-challan, #nav-inbox', false);
    } else if (isLoggedIn()) {
        badge.textContent = isHeadAdmin() ? 'Head Admin' : 'Co-Admin';
        badge.style.background = 'var(--accent3)';
        show('#nav-students', hasPerm('student_management'));
        show('#nav-challan', hasPerm('fee'));
    } else {
        badge.textContent = 'Guest';
        badge.style.background = 'var(--text2)';
        show('#nav-students, #nav-challan, #nav-inbox', false);
    }
    if (authBtn) {
        const inSession = isLoggedIn() || isStudentLoggedIn();
        authBtn.innerHTML = inSession ? '<i class="fa-solid fa-right-from-bracket"></i> Logout' : '<i class="fa-solid fa-right-to-bracket"></i> Login';
    }
    const c = (window.alliedData && window.alliedData.counts) || null;
    const ib = document.getElementById('inbox-badge');
    if (ib) {
        const n = c ? (c.applications_pending + c.messages_unread) : 0;
        ib.textContent = n;
        ib.style.display = n > 0 ? 'inline-block' : 'none';
    }
}

window.sidebarAuthClick = function () {
    if (isLoggedIn() || isStudentLoggedIn()) return doLogout();
    const modal = document.getElementById('login-modal');
    if (modal) modal.style.display = 'flex';
};

// ========== NAVIGATION ==========
function navigateTo(page) {
    const pageMap = { dashboard: 'dashboard.php', announcements: 'announcements.php', news: 'news.php',
        teachers: 'teachers.php', classes: 'classes.php', papers: 'papers.php', notes: 'notes.php',
        sports: 'sports.php', admissions: 'admissions.php', campus: 'campus.php', buses: 'buses.php',
        gaming: 'gaming.php', students: 'students.php', challan: 'challan.php', inbox: 'inbox.php' };
    const url = pageMap[page] || (page + '.php');
    window.location.href = url;
}
function switchPage(page) { navigateTo(page); }

function markActiveNav(page) {
    document.querySelectorAll('.nav-link').forEach(l =>
        l.classList.toggle('active', l.getAttribute('data-page') === page));
}

document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', e => {
        e.preventDefault();
        const page = link.getAttribute('data-page');
        if (page === 'dashboard' && !isLoggedIn() && !isStudentLoggedIn()) {
            const modal = document.getElementById('login-modal');
            if (modal) modal.style.display = 'flex';
            return;
        }
        if (window.innerWidth <= 900) {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) sidebar.classList.remove('open');
        }
        navigateTo(page);
    });
});

// ========== RENDER HELPERS ==========
function renderThumbImg(img, h = '180px') {
    if (!img || img === '')
        return `<div style="width:100%;height:${h};display:flex;align-items:center;justify-content:center;font-size:3.5em;background:var(--glass2);border-radius:12px;">📌</div>`;
    // Expanded check to render server paths like uploads/file.png as image tags cleanly alongside emojis
    if (img.startsWith('data:image') || img.startsWith('http') || img.startsWith('uploads/'))
        return `<img src="${esc(img)}" loading="lazy" alt="" style="width:100%;height:${h};object-fit:cover;border-radius:12px;display:block;">`;
    return `<div style="width:100%;height:${h};display:flex;align-items:center;justify-content:center;font-size:3.5em;background:var(--glass2);border-radius:12px;">${esc(img)}</div>`;
}

function loginToDownload() {
    return `<button class="btn btn-sm btn-ghost" onclick="document.getElementById('login-modal').style.display='flex'">🔐 Login to download</button>`;
}

function fileIcon(fileName) {
    if (!fileName) return '📄';
    const ext = fileName.split('.').pop().toLowerCase();
    const icons = { pdf: '📕', doc: '📘', docx: '📘', txt: '📄', ppt: '📙', pptx: '📙', xls: '📗', xlsx: '📗',
        zip: '🗜️', jpg: '🖼️', jpeg: '🖼️', png: '🖼️' };
    return icons[ext] || '📄';
}

function downloadBtn(dataUrl, fileName, label) {
    if (!dataUrl) return '';
    return `<a href="${esc(dataUrl)}" download="${esc(fileName||'file')}" class="btn btn-sm btn-success" style="text-decoration:none;">📥 ${label||'Download'}</a>`;
}

// ========== CLASSES DRILL-DOWN ==========
let deptState = { view: 'list', deptId: null, semId: null, courseId: null };

function renderDeptView(view, deptId, semId, courseId) {
    if (!document.getElementById('departments-view-area')) return;
    deptState = { view, deptId: deptId || null, semId: semId || null, courseId: courseId || null };
    const area = document.getElementById('departments-view-area');
    const titleEl = document.getElementById('departments-view-title');
    const bcEl = document.getElementById('dept-breadcrumb');
    const depts = getStore('departments') || [];
    let bc = '';
    const dept = deptId ? depts.find(d => d.id === deptId) : null;
    const sem = dept && semId ? dept.semesters?.find(s => s.id === semId) : null;
    const course = sem && courseId ? sem.courses?.find(c => c.id === courseId) : null;
    if (view !== 'list') {
        bc += `<span class="crumb" onclick="renderDeptView('list')">🏛️ Classes</span>`;
        if (dept) { bc +=
                `<span class="sep">›</span><span class="crumb" onclick="renderDeptView('sems',${deptId})">${esc(dept.name)}</span>`; }
        if (sem) { bc +=
                `<span class="sep">›</span><span class="crumb" onclick="renderDeptView('courses',${deptId},${semId})">${esc(sem.name)}</span>`; }
        if (course) { bc += `<span class="sep">›</span><span class="crumb">${esc(course.name)}</span>`; }
        bcEl.innerHTML = bc;
        bcEl.style.display = 'flex';
    } else { bcEl.style.display = 'none'; }

    if (view === 'list') {
        titleEl.innerHTML = '<h2 class="section-title">🏛️ Classes</h2>';
        area.innerHTML = '';
        const div = document.createElement('div');
        div.className = 'grid';
        depts.forEach(d => {
            const col = document.createElement('div');
            col.className = 'dept-card';
            col.onclick = () => renderDeptView('sems', d.id);
            col.innerHTML =
                `${renderThumbImg(d.img,'160px')}<div class="card-body"><div class="card-title">${esc(d.name)}</div><div class="card-desc">${esc(d.desc||'')}</div><div><span class="tag">${d.semesters?.length||0} Subject Group${(d.semesters?.length||0)!==1?'s':''}</span></div></div>`;
            div.appendChild(col);
        });
        area.appendChild(div);
    } else if (view === 'sems' && dept) {
        titleEl.innerHTML = `<h2 class="section-title">${esc(dept.name)}</h2>`;
        area.innerHTML = '';
        const div = document.createElement('div');
        div.style.cssText = 'display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;';
        (dept.semesters || []).forEach((s, i) => {
            const card = document.createElement('div');
            card.className = 'sem-card';
            card.onclick = () => renderDeptView('courses', deptId, s.id);
            card.innerHTML =
                `<div class="sem-icon">📚</div><div class="sem-info"><div class="sem-name">${esc(s.name)}</div><div class="sem-count">${s.courses?.length||0} Subject${(s.courses?.length||0)!==1?'s':''}</div></div><span style="color:var(--accent);font-size:1.3em;">›</span>`;
            div.appendChild(card);
        });
        area.appendChild(div);
    } else if (view === 'courses' && dept && sem) {
        titleEl.innerHTML = `<h2 class="section-title">${esc(sem.name)} — ${esc(dept.name)}</h2>`;
        area.innerHTML = '';
        if (!sem.courses || sem.courses.length === 0) {
            area.innerHTML =
                '<div class="empty-state"><div class="empty-icon">📭</div><p>No subjects added yet for this class.</p></div>';
            return;
        }
        const div = document.createElement('div');
        div.className = 'grid';
        sem.courses.forEach(c => {
            const card = document.createElement('div');
            card.className = 'course-card';
            card.onclick = () => renderDeptView('detail', deptId, semId, c.id);
            const thumbHtml = c.thumbnail ? (c.thumbnail.startsWith('data:image') || c.thumbnail
                .startsWith('http') || c.thumbnail.startsWith('uploads/') ?
                `<img class="course-thumb" src="${esc(c.thumbnail)}" alt="${esc(c.name)}">` :
                `<div class="course-thumb-emoji">${esc(c.thumbnail)}</div>`) :
                `<div class="course-thumb-emoji">📖</div>`;
            card.innerHTML =
                `${thumbHtml}<div class="course-body"><div class="course-name">${esc(c.name)}</div><div class="course-meta"><span class="tag">${esc(c.code)}</span><span class="tag green">${c.credits} Credit${c.credits!==1?'s':''}</span></div>${c.overview?`<p style="font-size:.82em;color:var(--text2);line-height:1.4;">${esc(c.overview)}</p>`:''}</div>`;
            div.appendChild(card);
        });
        area.appendChild(div);
    } else if (view === 'detail' && dept && sem && course) {
        titleEl.innerHTML = `<h2 class="section-title">${esc(course.name)}</h2>`;
        area.innerHTML = '';
        const thumbHtml = course.thumbnail ? (course.thumbnail.startsWith('data:image') || course.thumbnail
            .startsWith('http') || course.thumbnail.startsWith('uploads/') ?
            `<img class="detail-thumb" src="${esc(course.thumbnail)}" alt="${esc(course.name)}">` :
            `<div class="detail-thumb-emoji">${esc(course.thumbnail)}</div>`) :
            `<div class="detail-thumb-emoji">📖</div>`;
        let html = `<div class="detail-card"><div class="detail-header">${thumbHtml}<div style="flex:1;">
      <h3 style="font-size:1.4em;font-weight:700;margin-bottom:10px;">${esc(course.name)}</h3>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;"><span class="tag">Code: ${esc(course.code)}</span><span class="tag green">${course.credits} Credit Hour${course.credits!==1?'s':''}</span><span class="tag gold">${esc(dept.name)}</span></div>
      ${course.overview?`<p style="color:var(--text2);line-height:1.6;">${esc(course.overview)}</p>`:''}
      ${course.contentFile?`<div style="margin-top:14px;">${downloadBtn(course.contentFile,course.contentFileName||'course_content','Course Content')}</div>`:''}</div></div></div>`;
        html +=
            `<div class="detail-card"><h3 style="font-size:1.2em;margin-bottom:16px;">📝 Lecture Notes</h3>`;
        if (course.notes && course.notes.length > 0) {
            course.notes.forEach((n, i) => {
                const noteIconHtml = n.thumbnail && (n.thumbnail.startsWith('data:image') || n.thumbnail.startsWith('http') || n.thumbnail.startsWith('uploads/')) ? 
                                    `<img src="${esc(n.thumbnail)}" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">` : 
                                    fileIcon(n.fileName);
                html += `<div class="note-item"><div class="note-icon">${noteIconHtml}</div>
      <div class="note-info"><div class="note-topic">${esc(n.topic)}</div>${n.fileName?`<div class="note-meta">${fileIcon(n.fileName)} ${esc(n.fileName)}</div>`:''}</div>
      ${n.file?downloadBtn(n.file,n.fileName||n.topic+'.pdf','Download'):(n.fileName?loginToDownload():'<span style="font-size:.8em;color:var(--text2);">No file</span>')}</div>`;
            });
        } else html += '<div class="empty-state"><div class="empty-icon">📭</div><p>No notes uploaded yet.</p></div>';
        html += '</div>';
        if (course.weeks && course.weeks.length > 0) {
            const sortedWeeks = [...course.weeks].sort((a, b) => a.weekNumber - b.weekNumber);
            html +=
                `<div class="detail-card"><h3 style="font-size:1.2em;margin-bottom:16px;">📅 Weekly Outline</h3>`;
            sortedWeeks.forEach(w => {
                html +=
                    `<div class="week-item"><div class="week-num">Week ${w.weekNumber}</div><div class="week-info"><div class="week-title">${esc(w.title||'—')}</div>${w.description?`<div class="week-desc">${esc(w.description)}</div>`:''}</div></div>`;
            });
            html += '</div>';
        }
        area.innerHTML = html;
    }
}

// ========== SIMPLE PAGE RENDERS ==========
function renderAnnouncements() {
    if (!document.getElementById('announcements-container')) return;
    document.getElementById('announcements-container').innerHTML = (getStore('announcements') || []).map(a => `
    <div class="glass-card" style="display:flex;flex-direction:column;">${renderThumbImg(a.img,'160px')}<h3 style="margin:16px 0 8px;font-size:1.2em;">${esc(a.title)}</h3><p style="color:var(--text2);font-size:.9em;margin-bottom:16px;line-height:1.5;flex-grow:1;">${esc(a.desc)}</p><span class="tag" style="align-self:flex-start;"><i class="fa-regular fa-calendar"></i> ${esc(a.date)}</span></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-solid fa-bullhorn"></i></div><p>No announcements yet.</p></div>';
}

function renderNews() {
    if (!document.getElementById('news-container')) return;
    document.getElementById('news-container').innerHTML = (getStore('news') || []).map(n => `
    <div class="glass-card" style="display:flex;flex-direction:column;">${renderThumbImg(n.img,'160px')}<h3 style="margin:16px 0 8px;font-size:1.2em;">${esc(n.title)}</h3><p style="color:var(--text2);font-size:.9em;margin-bottom:16px;line-height:1.5;flex-grow:1;">${esc(n.desc)}</p><span class="tag" style="align-self:flex-start;"><i class="fa-regular fa-calendar"></i> ${esc(n.date)}</span></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-regular fa-newspaper"></i></div><p>No news yet.</p></div>';
}

function renderTeachers() {
    if (!document.getElementById('teachers-container')) return;
    document.getElementById('teachers-container').innerHTML = (getStore('teachers') || []).map(t => `
    <div class="glass-card" style="text-align:center;">${renderThumbImg(t.img,'140px')}<h3 style="margin:16px 0 6px;font-size:1.25em;">${esc(t.name)}</h3><span class="tag" style="margin-bottom:12px;display:inline-block;">${esc(t.dept)}</span><p style="margin:4px 0;font-size:.9em;font-weight:500;">${esc(t.qualification)}</p><p style="color:var(--text2);font-size:.85em;margin-bottom:12px;line-height:1.4;">${esc(t.bio||'')}</p><a href="mailto:${esc(t.email)}" style="color:var(--accent2);text-decoration:none;font-size:.9em;font-weight:500;"><i class="fa-regular fa-envelope"></i> ${esc(t.email)}</a></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-solid fa-chalkboard-user"></i></div><p>No faculty added yet.</p></div>';
}

function renderPapers() {
    if (!document.getElementById('papers-container')) return;
    document.getElementById('papers-container').innerHTML = (getStore('papers') || []).map(p => `
    <div class="glass-card">${renderThumbImg(p.img,'120px')}<h3 style="margin:16px 0 8px;font-size:1.15em;">${esc(p.title)}</h3><div style="margin-bottom:16px;"><span class="tag">${esc(p.dept)}</span> <span class="tag gold">${esc(p.year)}</span></div>${p.file?`${downloadBtn(p.file,p.fileName||p.title+'.pdf','Download Paper')}`:(p.fileName?loginToDownload():'')}</div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-regular fa-file-lines"></i></div><p>No past papers yet.</p></div>';
}

function renderNotes() {
    if (!document.getElementById('notes-container')) return;
    document.getElementById('notes-container').innerHTML = (getStore('notes') || []).map(n => `
    <div class="glass-card" style="display:flex;flex-direction:column;">${renderThumbImg(n.img,'120px')}<h3 style="margin:16px 0 8px;font-size:1.15em;">${esc(n.title)}</h3><span class="tag" style="align-self:flex-start;margin-bottom:12px;">${esc(n.dept)}</span><p style="color:var(--text2);font-size:.9em;margin-bottom:16px;flex-grow:1;">${esc(n.desc)}</p>${n.file?downloadBtn(n.file,n.fileName||n.title,'Download Notes'):(n.fileName?loginToDownload():'<span style="font-size:.85em;color:var(--text2);">No file attached</span>')}</div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-solid fa-note-sticky"></i></div><p>No notes yet.</p></div>';
}

function renderSports() {
    if (!document.getElementById('sports-container')) return;
    document.getElementById('sports-container').innerHTML = (getStore('sports') || []).map(s => `
    <div class="glass-card" style="display:flex;flex-direction:column;">${renderThumbImg(s.img,'140px')}<h3 style="margin:16px 0 8px;font-size:1.2em;">${esc(s.name)}</h3><p style="color:var(--text2);font-size:.9em;margin-bottom:16px;flex-grow:1;line-height:1.5;">${esc(s.desc||'')}</p><span class="tag" style="align-self:flex-start;"><i class="fa-regular fa-calendar"></i> ${esc(s.schedule||'TBD')}</span></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon"><i class="fa-solid fa-futbol"></i></div><p>No sports added yet.</p></div>';
}

function renderAdmissions() {
    if (!document.getElementById('admissions-content')) return;
    const a = getStore('admissions') || {};
    document.getElementById('admissions-content').innerHTML = `
    <div class="glass-card" style="max-width:700px;margin:auto;">
      <div style="font-size:4em;text-align:center;margin-bottom:20px;">🎓</div>
      <h2 style="text-align:center;margin-bottom:16px;">Admissions Open</h2>
      <p style="text-align:center;color:var(--text2);margin-bottom:24px;line-height:1.7;">${esc(a.text||'')}</p>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:24px;">
        <div class="stat-box"><div class="stat-num">📅</div><div class="stat-label">Deadline<br>${esc(a.deadline||'TBA')}</div></div>
        <div class="stat-box"><div class="stat-num">📋</div><div class="stat-label">Eligibility<br><span style="font-size:.75em;">${esc(a.eligibility||'—')}</span></div></div>
        <div class="stat-box"><div class="stat-num">💰</div><div class="stat-label">Fee<br>${esc(a.fee||'—')}</div></div>
      </div>
      <div style="text-align:center;"><button class="btn btn-primary" style="font-size:1.05em;padding:14px 36px;" onclick="openApplyForm()">Apply Now →</button></div>
    </div>`;
}

window.openApplyForm = function () {
    const classes = (getStore('departments') || []).map(d => `<option>${esc(d.name)}</option>`).join('');
    openModal(`${modalClose()}<h3>📝 Online Admission Form</h3>
    <div class="form-row"><div class="form-group"><label class="form-label">Student Name *</label><input id="ap-name" placeholder="Child's full name"></div>
      <div class="form-group"><label class="form-label">Father's Name</label><input id="ap-father"></div></div>
    <div class="form-row"><div class="form-group"><label class="form-label">Date of Birth</label><input id="ap-dob" type="date"></div>
      <div class="form-group"><label class="form-label">Class Applying For *</label><select id="ap-class"><option value="">— Select —</option><option>Playgroup</option><option>Nursery</option><option>Prep</option>${classes}</select></div></div>
    <div class="form-row"><div class="form-group"><label class="form-label">Phone *</label><input id="ap-phone" placeholder="0300-1234567"></div>
      <div class="form-group"><label class="form-label">Email</label><input id="ap-email" type="email" placeholder="parent@email.com"></div></div>
    <div class="form-group"><label class="form-label">Address</label><input id="ap-address"></div>
    <div class="form-group"><label class="form-label">Previous School</label><input id="ap-prev"></div>
    <div class="form-group"><label class="form-label">Message</label><textarea id="ap-msg" rows="2" placeholder="Anything we should know?"></textarea></div>
    <input id="ap-website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
    <button class="btn btn-primary" id="ap-send" onclick="submitApplication()">Submit Application</button>
    <p id="ap-err" style="color:var(--red);margin-top:8px;"></p>`);
};

window.submitApplication = function () {
    const body = { studentName: gv('ap-name'), fatherName: gv('ap-father'), dob: gv('ap-dob'), classApplied: gv('ap-class'),
        phone: gv('ap-phone'), email: gv('ap-email'), address: gv('ap-address'), previousSchool: gv('ap-prev'),
        message: document.getElementById('ap-msg')?.value || '', website: gv('ap-website') };
    const err = document.getElementById('ap-err');
    if (!body.studentName || !body.classApplied || !body.phone) return err.innerText = 'Student name, class and phone are required.';
    document.getElementById('ap-send').disabled = true;
    api('api/applications.php?action=submit', body).then(res => {
        document.getElementById('ap-send').disabled = false;
        if (!res.success) return err.innerText = res.error || 'Could not submit.';
        openModal(`${modalClose()}<div style="text-align:center;padding:10px;"><div style="font-size:3.5em;">🎉</div><h3>Application received!</h3>
          <p style="color:var(--text2);margin:10px 0 16px;">Your reference number is <strong>${esc(res.reference || '')}</strong>. The school office will contact you on ${esc(body.phone)}.</p>
          <button class="btn btn-primary" onclick="closeModal()">Close</button></div>`);
    });
};

function renderCampus() {
    if (!document.getElementById('campus-container')) return;
    document.getElementById('campus-container').innerHTML = (getStore('campus') || []).map(c => `
    <div class="glass-card">${renderThumbImg(c.img,'130px')}<h3 style="margin:12px 0 8px;">${esc(c.name)}</h3><p style="color:var(--text2);font-size:.85em;">${esc(c.desc||'')}</p></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon">🏫</div><p>No campus areas added yet.</p></div>';
}

function renderBuses() {
    if (!document.getElementById('buses-container')) return;
    document.getElementById('buses-container').innerHTML = (getStore('buses') || []).map(b => `
    <div class="glass-card">${renderThumbImg(b.img,'100px')}<h3 style="margin:12px 0 8px;">${esc(b.route)}</h3><p style="color:var(--text2);font-size:.85em;margin-bottom:10px;">${esc(b.desc||'')}</p><span class="tag">🕐 ${esc(b.schedule||'')}</span></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon">🚌</div><p>No bus routes added yet.</p></div>';
}

function renderGaming() {
    if (!document.getElementById('gaming-container')) return;
    document.getElementById('gaming-container').innerHTML = (getStore('gaming') || []).map(g => `
    <div class="glass-card">${renderThumbImg(g.img,'120px')}<h3 style="margin:12px 0 8px;">${esc(g.name)}</h3><p style="color:var(--text2);font-size:.85em;margin-bottom:10px;">${esc(g.desc||'')}</p><span class="tag">🗓️ ${esc(g.schedule||'')}</span></div>`
        ).join('') ||
        '<div class="empty-state"><div class="empty-icon">🎮</div><p>No gaming events added yet.</p></div>';
}

function renderStudentsPage() {
    if (!document.getElementById('students-container')) return;
    const container = document.getElementById('students-container');
    if (!isLoggedIn() || !hasPerm('student_management')) {
        container.innerHTML = '<div class="empty-state"><div class="empty-icon">🔐</div><p>Admin login with student-management permission is required.</p></div>';
        return;
    }
    const students = getStore('students') || [];
    const depts = getStore('departments') || [];
    const active = students.filter(s => s.status !== 'inactive').length;
    container.innerHTML = `
    <div class="stat-bar" style="margin-bottom:20px;">
      <div class="stat-box"><div class="stat-num">${students.length}</div><div class="stat-label">Total Students</div></div>
      <div class="stat-box"><div class="stat-num">${active}</div><div class="stat-label">Active</div></div>
      <div class="stat-box"><div class="stat-num">${students.length - active}</div><div class="stat-label">Inactive</div></div>
      <div class="stat-box"><div class="stat-num">${depts.length}</div><div class="stat-label">Classes</div></div>
    </div>
    <div class="glass-card">
      <div class="toolbar">
        <input id="stu-search" placeholder="🔍 Search name, ID, father, phone…" oninput="drawStudentRows()">
        <select id="stu-class-filter" onchange="drawStudentRows()"><option value="">All classes</option>${depts.map(d => `<option value="${d.id}">${esc(d.name)}</option>`).join('')}</select>
        <select id="stu-status-filter" onchange="drawStudentRows()"><option value="">Any status</option><option value="active">Active</option><option value="inactive">Inactive</option></select>
        <button class="btn btn-primary btn-sm" onclick="openAddStudentForm()"><i class="fa-solid fa-user-plus"></i> New Student</button>
        <button class="btn btn-ghost btn-sm" onclick="openImportStudents()"><i class="fa-solid fa-file-csv"></i> Import CSV</button>
        <button class="btn btn-ghost btn-sm" onclick="exportStudentsCSV()"><i class="fa-solid fa-download"></i> Export</button>
      </div>
      <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Student ID</th><th>Name</th><th>Father</th><th>Class</th><th>Section</th><th>Roll</th><th>Phone</th><th>Status</th><th></th></tr></thead>
        <tbody id="stu-rows"></tbody>
      </table></div>
      <p id="stu-count" style="color:var(--text2);font-size:.82em;margin-top:10px;"></p>
    </div>`;
    drawStudentRows();
}

function filteredStudents() {
    const q = (document.getElementById('stu-search')?.value || '').toLowerCase();
    const cls = document.getElementById('stu-class-filter')?.value || '';
    const st = document.getElementById('stu-status-filter')?.value || '';
    return (getStore('students') || []).filter(s =>
        (!cls || String(s.classId) === cls) &&
        (!st || s.status === st) &&
        (!q || [s.name, s.idNumber, s.fatherName, s.phone].join(' ').toLowerCase().includes(q)));
}

window.drawStudentRows = function () {
    const body = document.getElementById('stu-rows');
    if (!body) return;
    const depts = getStore('departments') || [];
    const list = filteredStudents();
    body.innerHTML = list.map(s => {
        const cls = depts.find(d => d.id === s.classId);
        return `<tr>
          <td><code>${esc(s.idNumber)}</code></td><td><strong>${esc(s.name)}</strong></td><td>${esc(s.fatherName || '—')}</td>
          <td>${esc(cls?.name || 'Unknown')}</td><td>${esc(s.section || 'All')}</td><td>${esc(s.roll || '—')}</td><td>${esc(s.phone || '—')}</td>
          <td><span class="status-pill ${s.status === 'inactive' ? 'off' : 'on'}">${s.status === 'inactive' ? 'Inactive' : 'Active'}</span></td>
          <td class="row-actions">
            <button class="btn btn-sm btn-ghost" title="Edit" onclick="openAddStudentForm('${esc(s.idNumber)}')"><i class="fa-solid fa-pen"></i></button>
            <button class="btn btn-sm btn-ghost" title="Reset password" onclick="resetStudentPwd('${esc(s.idNumber)}')"><i class="fa-solid fa-key"></i></button>
            <button class="btn btn-sm btn-danger" title="Delete" onclick="deleteStudent('${esc(s.idNumber)}')"><i class="fa-solid fa-trash"></i></button>
          </td></tr>`;
    }).join('') || '<tr><td colspan="9" style="text-align:center;color:var(--text2);padding:24px;">No students match.</td></tr>';
    const c = document.getElementById('stu-count');
    if (c) c.textContent = `Showing ${list.length} of ${(getStore('students') || []).length} students`;
};

// ========== STUDENT MANAGEMENT ==========
window.openAddStudentForm = function (idNumber) {
    if (!isLoggedIn()) return toast('Admin login required.', 'error');
    if (!hasPerm('student_management')) return toast('You do not have permission to manage students.', 'error');
    const s = idNumber ? (getStore('students') || []).find(x => x.idNumber === idNumber) : null;
    const depts = getStore('departments') || [];
    const opts = depts.map(d => `<option value="${d.id}" ${s && s.classId === d.id ? 'selected' : ''}>${esc(d.name)}</option>`).join('');
    const v = k => esc(s ? (s[k] || '') : '');
    const secs = ['All', 'Boys', 'Girls', 'A', 'B', 'C'];
    if (s && s.section && !secs.includes(s.section)) secs.push(s.section);
    openModal(`${modalClose()}<h3>${s ? '✏️ Edit Student — ' + esc(s.idNumber) : '🎒 Generate New Student Account'}</h3>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Full Name *</label><input id="stud-name" placeholder="Ahmad Khan" value="${v('name')}"></div>
      <div class="form-group"><label class="form-label">Class *</label><select id="stud-class"><option value="">— Select Class —</option>${opts}</select></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Section</label><select id="stud-section">${secs.map(x => `<option ${s && s.section === x ? 'selected' : ''}>${esc(x)}</option>`).join('')}</select></div>
      <div class="form-group"><label class="form-label">Roll No.</label><input id="stud-roll" placeholder="01" value="${v('roll')}"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">Father's Name</label><input id="stud-father" placeholder="Mr. Khan" value="${v('fatherName')}"></div>
      <div class="form-group"><label class="form-label">Phone</label><input id="stud-phone" placeholder="0300-1234567" value="${v('phone')}"></div>
    </div>
    <div class="form-group"><label class="form-label">Address</label><input id="stud-address" placeholder="City, Pakistan" value="${v('address')}"></div>
    ${s ? `<div class="form-group"><label class="form-label">Status</label><select id="stud-status"><option value="active">Active</option><option value="inactive" ${s.status === 'inactive' ? 'selected' : ''}>Inactive (cannot log in, no challans)</option></select></div>`
        : `<div class="form-group"><label class="form-label">Password for Student *</label><input id="stud-password" type="text" placeholder="Minimum 6 characters" value="${Math.random().toString(36).slice(2, 10)}"></div>
    <p style="font-size:.8em;color:var(--text2);margin-bottom:12px;">📌 Student ID is generated automatically: ALLIED-YYYY-NNN</p>`}
    <button class="btn btn-primary" onclick="saveNewStudent(${s ? `'${esc(s.idNumber)}'` : ''})">💾 ${s ? 'Save Changes' : 'Generate Student Account'}</button>
    <p id="stud-err" style="color:var(--red);margin-top:8px;"></p>`);
};

window.saveNewStudent = function (idNumber) {
    const body = {
        idNumber,
        name: gv('stud-name'),
        classId: parseInt(document.getElementById('stud-class')?.value, 10),
        section: gv('stud-section') || 'All',
        roll: gv('stud-roll'),
        fatherName: gv('stud-father'),
        phone: gv('stud-phone'),
        address: gv('stud-address'),
        status: gv('stud-status') || 'active',
        password: document.getElementById('stud-password')?.value
    };
    const errEl = document.getElementById('stud-err');
    if (!body.name || !body.classId) return errEl.innerText = 'Name and Class are required.';
    if (!idNumber && (!body.password || body.password.length < 6)) return errEl.innerText = 'Password must be at least 6 characters.';

    api(idNumber ? 'api/save_student.php?action=update' : 'api/save_student.php', body).then(res => {
        if (!res.success) return errEl.innerText = res.error || 'Failed to save student.';
        closeModal();
        if (idNumber) toast('Student updated.');
        else openModal(`${modalClose()}<h3>✅ Student account created</h3>
            <div class="cred-box"><div><span>Student ID</span><strong>${esc(res.idNumber)}</strong></div><div><span>Password</span><strong>${esc(res.password)}</strong></div></div>
            <p style="color:var(--text2);font-size:.85em;margin:12px 0;">Give these details to the student. They can change the password from their dashboard.</p>
            <button class="btn btn-primary" onclick="closeModal()">Done</button>`);
        initPage('students', renderStudentsPage);
    });
};

window.resetStudentPwd = function (idNumber) {
    const pwd = prompt(`New password for ${idNumber} (min 6 characters):`, Math.random().toString(36).slice(2, 10));
    if (pwd === null) return;
    if (pwd.length < 6) return toast('Password must be at least 6 characters.', 'error');
    api('api/save_student.php?action=reset', { idNumber, password: pwd }).then(res => {
        if (res.success) toast(`Password reset. New password: ${pwd}`);
        else toast(res.error || 'Reset failed.', 'error');
    });
};

window.deleteStudent = function (idNumber) {
    if (!confirm(`Delete student ${idNumber}? This cannot be undone.`)) return;
    api('api/delete_student.php', { idNumber }).then(res => {
        if (res.success) { toast('Student deleted.'); initPage('students', renderStudentsPage); }
        else toast(res.error || 'Failed to delete student.', 'error');
    });
};

// ---- CSV import / export ----
function parseCSV(text) {
    const rows = [];
    let row = [], cur = '', q = false;
    for (let i = 0; i < text.length; i++) {
        const ch = text[i];
        if (q) {
            if (ch === '"' && text[i + 1] === '"') { cur += '"'; i++; }
            else if (ch === '"') q = false;
            else cur += ch;
        } else if (ch === '"') q = true;
        else if (ch === ',') { row.push(cur); cur = ''; }
        else if (ch === '\n' || ch === '\r') {
            if (ch === '\r' && text[i + 1] === '\n') i++;
            row.push(cur); cur = '';
            if (row.some(c => c.trim() !== '')) rows.push(row);
            row = [];
        } else cur += ch;
    }
    row.push(cur);
    if (row.some(c => c.trim() !== '')) rows.push(row);
    return rows;
}

window.openImportStudents = function () {
    openModal(`${modalClose()}<h3>📥 Import Students from CSV</h3>
    <p style="color:var(--text2);font-size:.85em;margin-bottom:12px;">First row must be headers. Supported columns: <code>name, class, section, roll, father, phone, address</code>. Class must match an existing class name (e.g. <em>Class 5</em>).</p>
    <div class="form-group"><input type="file" id="csv-file" accept=".csv,text/csv" onchange="previewCSV()"></div>
    <div class="form-group"><label class="form-label">Default password for imported students</label><input id="csv-pwd" value="student123"></div>
    <div id="csv-preview"></div>
    <button class="btn btn-primary" id="csv-go" disabled onclick="runImport()">Import</button>
    <p id="csv-err" style="color:var(--red);margin-top:8px;"></p>`);
};

let _csvRows = [];
window.previewCSV = function () {
    const f = document.getElementById('csv-file').files[0];
    if (!f) return;
    const r = new FileReader();
    r.onload = e => {
        const rows = parseCSV(String(e.target.result).replace(/^﻿/, ''));
        if (rows.length < 2) return document.getElementById('csv-err').innerText = 'The file has no data rows.';
        const head = rows[0].map(h => h.trim().toLowerCase());
        const col = names => head.findIndex(h => names.includes(h));
        const ix = { name: col(['name', 'student', 'student name']), className: col(['class', 'class name', 'grade']), section: col(['section']),
            roll: col(['roll', 'roll no', 'roll no.', 'roll number']), fatherName: col(['father', 'father name', "father's name"]),
            phone: col(['phone', 'mobile', 'contact']), address: col(['address']) };
        if (ix.name < 0 || ix.className < 0) return document.getElementById('csv-err').innerText = 'CSV needs at least "name" and "class" columns.';
        _csvRows = rows.slice(1).map(r => {
            const o = {};
            Object.keys(ix).forEach(k => { if (ix[k] >= 0) o[k] = (r[ix[k]] || '').trim(); });
            return o;
        });
        document.getElementById('csv-preview').innerHTML = `<p style="margin-bottom:8px;">Found <strong>${_csvRows.length}</strong> students. First rows:</p>
          <div class="table-wrap" style="max-height:180px;margin-bottom:12px;"><table class="data-table"><thead><tr><th>Name</th><th>Class</th><th>Section</th><th>Roll</th></tr></thead><tbody>
          ${_csvRows.slice(0, 8).map(r => `<tr><td>${esc(r.name)}</td><td>${esc(r.className)}</td><td>${esc(r.section || 'All')}</td><td>${esc(r.roll || '')}</td></tr>`).join('')}</tbody></table></div>`;
        document.getElementById('csv-go').disabled = false;
    };
    r.readAsText(f);
};

window.runImport = function () {
    const btn = document.getElementById('csv-go');
    btn.disabled = true;
    api('api/save_student.php?action=import', { rows: _csvRows, password: gv('csv-pwd') }).then(res => {
        btn.disabled = false;
        if (!res.success) return document.getElementById('csv-err').innerText = res.error || 'Import failed.';
        closeModal();
        toast(`Imported ${res.created} students (password: ${res.password})`);
        if (res.errors && res.errors.length) setTimeout(() => alert('Some rows were skipped:\n' + res.errors.join('\n')), 300);
        initPage('students', renderStudentsPage);
    });
};

function downloadCSV(filename, rows) {
    const csv = rows.map(r => r.map(v => `"${String(v == null ? '' : v).replace(/"/g, '""')}"`).join(',')).join('\r\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' }));
    a.download = filename;
    document.body.appendChild(a); a.click(); a.remove();
}

window.exportStudentsCSV = function () {
    const depts = getStore('departments') || [];
    downloadCSV('allied-students.csv', [['id', 'name', 'class', 'section', 'roll', 'father', 'phone', 'address', 'status'],
        ...filteredStudents().map(s => [s.idNumber, s.name, depts.find(d => d.id === s.classId)?.name || '', s.section, s.roll, s.fatherName, s.phone, s.address, s.status])]);
};

// ========== DASHBOARD ==========
window.renderDashboard = function() {
    if (!document.getElementById('dashboard-content')) return;
    const c = document.getElementById('dashboard-content');
    // STUDENT DASHBOARD
    if (isStudentLoggedIn()) {
        const student = getStudentUser();
        const depts = getStore('departments') || [];
        const cls = depts.find(d => d.id === student.classId);
        const subjects = cls?.semesters?.[0]?.courses || [];
        const teachers = getStore('teachers') || [];
        const announcements = getStore('announcements') || [];
        c.innerHTML = `
      <div class="glass-card" style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div><h3>Welcome, <strong>${esc(student.name)}</strong> 👋</h3><p style="color:var(--text2);font-size:.88em;">Student ID: ${esc(student.idNumber)} | Class: ${esc(cls?.name||'N/A')}</p></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button class="btn btn-sm btn-ghost" onclick="showChangePwd()"><i class="fa-solid fa-key"></i> Change Password</button>
          <button class="btn btn-sm btn-danger" onclick="doLogout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </div>
      </div>
      <div class="stat-bar">
        <div class="stat-box"><div class="stat-num">${esc(cls?.name||'N/A')}</div><div class="stat-label">Your Class</div></div>
        <div class="stat-box"><div class="stat-num">${subjects.length}</div><div class="stat-label">Subjects</div></div>
        <div class="stat-box"><div class="stat-num">${teachers.length}</div><div class="stat-label">Faculty</div></div>
        <div class="stat-box"><div class="stat-num">${announcements.length}</div><div class="stat-label">Announcements</div></div>
      </div>
      <h3 style="margin-bottom:16px;">📚 Your Subjects</h3>
      <div class="grid">${subjects.map(s=>`<div class="glass-card"><span style="font-size:2em;">📖</span><h4 style="margin-top:8px;">${esc(s.name)}</h4><span class="tag">${esc(s.code)}</span><p style="color:var(--text2);font-size:.82em;margin-top:6px;">${esc(s.overview||'')}</p></div>`).join('')||'<p style="color:var(--text2);">No subjects assigned yet.</p>'}</div>
      <h3 style="margin:20px 0 16px;">💳 My Fee Challans</h3>
      ${renderMyChallans()}
      <h3 style="margin:20px 0 16px;">📢 Recent Announcements</h3>
      <div class="grid">${announcements.slice(0,3).map(a=>`<div class="glass-card">${renderThumbImg(a.img,'100px')}<h4 style="margin:8px 0;">${esc(a.title)}</h4><p style="color:var(--text2);font-size:.82em;">${esc(a.desc)}</p></div>`).join('')||'<p style="color:var(--text2);">No announcements.</p>'}</div>`;
        return;
    }
    // ADMIN DASHBOARD
    if (!isLoggedIn()) {
        c.innerHTML =
            `<div class="glass-card" style="text-align:center;padding:50px;max-width:500px;margin:auto;"><div style="font-size:4em;margin-bottom:16px;">🔐</div><h3 style="margin-bottom:12px;">Login Required</h3><p style="color:var(--text2);margin-bottom:20px;">Login as Admin or Student to access the portal.</p><button class="btn btn-primary" onclick="document.getElementById('login-modal').style.display='flex'">Login to Portal</button></div>`;
        return;
    }
    const u = getUser();
    const depts = getStore('departments') || [];
    const totalSubjects = depts.reduce((a, d) => a + (d.semesters || []).reduce((b, s) => b + (s.courses || [])
        .length, 0), 0);
    const students = getStore('students') || [];
    const counts = getStore('counts') || {};
    c.innerHTML = `
    <div class="glass-card" style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <div><h3>Welcome, <strong>${esc(u.username)}</strong> 👋</h3><p style="color:var(--text2);font-size:.88em;">Role: ${u.role==='head_admin'?'Head Administrator':'Co-Admin'}</p></div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn-sm btn-ghost" onclick="showChangePwd()"><i class="fa-solid fa-key"></i> Change Password</button>
        <button class="btn btn-sm btn-danger" onclick="doLogout()"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
      </div>
    </div>
    
    <div class="stat-bar" style="margin-bottom:20px;">
      <div class="stat-box"><div class="stat-num">${depts.length}</div><div class="stat-label">Classes</div></div>
      <div class="stat-box"><div class="stat-num">${totalSubjects}</div><div class="stat-label">Subjects</div></div>
      <div class="stat-box"><div class="stat-num">${(getStore('teachers')||[]).length}</div><div class="stat-label">Faculty</div></div>
      <div class="stat-box"><div class="stat-num">${students.length}</div><div class="stat-label">Students</div></div>
      ${hasPerm('fee')?`<div class="stat-box"><div class="stat-num">${fmtPKR(counts.fee_collected)}</div><div class="stat-label">Fee Collected</div></div>`:''}
    </div>

    <!-- 3D Analytics Section -->
    <h3 style="margin-bottom:16px;color:var(--text2);"><i class="fa-solid fa-chart-pie"></i> Analytics & Insights</h3>
    <div class="grid-2-col">
        <div class="chart-wrapper">
            <div id="chart-pie" style="height:350px;width:100%;"></div>
        </div>
        <div class="chart-wrapper">
            <div id="chart-bar" style="height:350px;width:100%;"></div>
        </div>
    </div>

    <h3 style="margin: 20px 0 16px;color:var(--text2);"><i class="fa-solid fa-layer-group"></i> Management Panels</h3>
    <div class="grid">
      ${hasPerm('announcement')?`<div class="glass-card clickable" onclick="openMgr('announcement')"><span style="font-size:2.5em;color:var(--accent);"><i class="fa-solid fa-bullhorn"></i></span><h3 style="margin-top:10px;">Announcements</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('announcements')||[]).length} items</p></div>`:''}
      ${hasPerm('news')?`<div class="glass-card clickable" onclick="openMgr('news')"><span style="font-size:2.5em;color:var(--accent2);"><i class="fa-regular fa-newspaper"></i></span><h3 style="margin-top:10px;">News</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('news')||[]).length} items</p></div>`:''}
      ${hasPerm('teacher')?`<div class="glass-card clickable" onclick="openMgr('teacher')"><span style="font-size:2.5em;color:var(--accent3);"><i class="fa-solid fa-chalkboard-user"></i></span><h3 style="margin-top:10px;">Teachers</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('teachers')||[]).length} faculty</p></div>`:''}
      ${hasPerm('department')?`<div class="glass-card clickable" onclick="openDeptMgr()"><span style="font-size:2.5em;color:var(--gold);"><i class="fa-solid fa-school"></i></span><h3 style="margin-top:10px;">Classes</h3><p style="color:var(--text2);font-size:.83em;">${depts.length} classes</p></div>`:''}
      ${hasPerm('department')?`<div class="glass-card clickable" onclick="openSemMgr()"><span style="font-size:2.5em;color:var(--accent);"><i class="fa-solid fa-book"></i></span><h3 style="margin-top:10px;">Subject Manager</h3><p style="color:var(--text2);font-size:.83em;">Manage class subjects</p></div>`:''}
      ${hasPerm('department')?`<div class="glass-card clickable" onclick="openSubjMgr()"><span style="font-size:2.5em;color:var(--accent2);"><i class="fa-solid fa-book-open"></i></span><h3 style="margin-top:10px;">Subject Detail Mgr</h3><p style="color:var(--text2);font-size:.83em;">Notes, weeks, content</p></div>`:''}
      ${hasPerm('paper')?`<div class="glass-card clickable" onclick="openMgr('paper')"><span style="font-size:2.5em;color:var(--accent3);"><i class="fa-regular fa-file-lines"></i></span><h3 style="margin-top:10px;">Past Papers</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('papers')||[]).length} papers</p></div>`:''}
      ${hasPerm('note')?`<div class="glass-card clickable" onclick="openMgr('note')"><span style="font-size:2.5em;color:var(--gold);"><i class="fa-solid fa-note-sticky"></i></span><h3 style="margin-top:10px;">Notes</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('notes')||[]).length} notes</p></div>`:''}
      ${hasPerm('sport')?`<div class="glass-card clickable" onclick="openMgr('sport')"><span style="font-size:2.5em;color:var(--accent);"><i class="fa-solid fa-futbol"></i></span><h3 style="margin-top:10px;">Sports</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('sports')||[]).length} teams</p></div>`:''}
      ${hasPerm('bus')?`<div class="glass-card clickable" onclick="openMgr('bus')"><span style="font-size:2.5em;color:var(--accent2);"><i class="fa-solid fa-bus"></i></span><h3 style="margin-top:10px;">Buses</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('buses')||[]).length} routes</p></div>`:''}
      ${hasPerm('campus')?`<div class="glass-card clickable" onclick="openMgr('campus')"><span style="font-size:2.5em;color:var(--accent3);"><i class="fa-solid fa-building-columns"></i></span><h3 style="margin-top:10px;">Campus</h3><p style="color:var(--text2);font-size:.83em;">Facilities</p></div>`:''}
      ${hasPerm('gaming')?`<div class="glass-card clickable" onclick="openMgr('gaming')"><span style="font-size:2.5em;color:var(--gold);"><i class="fa-solid fa-gamepad"></i></span><h3 style="margin-top:10px;">Gaming</h3><p style="color:var(--text2);font-size:.83em;">${(getStore('gaming')||[]).length} items</p></div>`:''}
      ${hasPerm('admission')?`<div class="glass-card clickable" onclick="openMgr('admission')"><span style="font-size:2.5em;color:var(--accent);"><i class="fa-solid fa-id-card"></i></span><h3 style="margin-top:10px;">Admissions</h3><p style="color:var(--text2);font-size:.83em;">Configure text</p></div>`:''}
      ${hasPerm('student_management')?`<div class="glass-card clickable" onclick="navigateTo('students')"><span style="font-size:2.5em;color:var(--accent2);"><i class="fa-solid fa-user-graduate"></i></span><h3 style="margin-top:10px;">Student Manager</h3><p style="color:var(--text2);font-size:.83em;">${students.length} accounts</p></div>`:''}
      ${hasPerm('fee')?`<div class="glass-card clickable" onclick="navigateTo('challan')"><span style="font-size:2.5em;color:var(--green);"><i class="fa-solid fa-file-invoice-dollar"></i></span><h3 style="margin-top:10px;">Fee Challans</h3><p style="color:var(--text2);font-size:.83em;">${counts.challans_unpaid||0} unpaid · ${fmtPKR(counts.fee_collected)} collected</p></div>`:''}
      ${hasPerm('admission')?`<div class="glass-card clickable" onclick="navigateTo('inbox')"><span style="font-size:2.5em;color:var(--gold);"><i class="fa-solid fa-envelope-open-text"></i></span><h3 style="margin-top:10px;">Applications</h3><p style="color:var(--text2);font-size:.83em;">${counts.applications_pending||0} pending</p></div>`:''}
      <div class="glass-card clickable" onclick="navigateTo('inbox')"><span style="font-size:2.5em;color:var(--accent2);"><i class="fa-solid fa-inbox"></i></span><h3 style="margin-top:10px;">Messages</h3><p style="color:var(--text2);font-size:.83em;">${counts.messages_unread||0} unread</p></div>
      ${isHeadAdmin()?`<div class="glass-card clickable" onclick="openCoAdminMgr()"><span style="font-size:2.5em;color:var(--accent3);"><i class="fa-solid fa-users-gear"></i></span><h3 style="margin-top:10px;">Co-Admins</h3><p style="color:var(--text2);font-size:.83em;">Manage admins</p></div>`:''}
    </div>`;

    // Initialize Highcharts
    setTimeout(() => {
        if (typeof Highcharts === 'undefined') return; // offline: charts skipped, rest of dashboard works
        const themeBg = document.body.getAttribute('data-theme') === 'dark' ? 'transparent' : 'transparent';
        const themeColor = document.body.getAttribute('data-theme') === 'dark' ? '#ffffff' : '#333333';
        
        Highcharts.chart('chart-pie', {
            chart: {
                type: 'pie',
                options3d: { enabled: true, alpha: 45, beta: 0 },
                backgroundColor: themeBg,
                style: { fontFamily: 'DM Sans, sans-serif' }
            },
            title: { text: 'Resource Distribution', style: { color: themeColor, fontWeight: 'bold' } },
            tooltip: { pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>' },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    depth: 35,
                    dataLabels: { enabled: true, format: '{point.name}', style: { color: themeColor, textOutline: 'none' } }
                }
            },
            credits: { enabled: false },
            series: [{
                type: 'pie',
                name: 'Share',
                data: [
                    ['Students', students.length],
                    ['Classes', depts.length],
                    ['Teachers', (getStore('teachers')||[]).length],
                    ['Subjects', totalSubjects]
                ]
            }]
        });

        // Calculate students per class for Bar Chart
        let classData = [];
        depts.forEach(d => {
            let count = students.filter(s => s.classId === d.id).length;
            classData.push([d.name, count]);
        });

        Highcharts.chart('chart-bar', {
            chart: {
                type: 'column',
                options3d: { enabled: true, alpha: 15, beta: 15, depth: 50, viewDistance: 25 },
                backgroundColor: themeBg,
                style: { fontFamily: 'DM Sans, sans-serif' }
            },
            title: { text: 'Students per Class', style: { color: themeColor, fontWeight: 'bold' } },
            xAxis: { type: 'category', labels: { style: { color: themeColor } } },
            yAxis: { title: { text: 'Students', style: { color: themeColor } }, labels: { style: { color: themeColor } } },
            plotOptions: {
                column: { depth: 25, colorByPoint: true }
            },
            credits: { enabled: false },
            series: [{ name: 'Enrolled', data: classData, showInLegend: false }]
        });
    }, 100);
};

function renderMyChallans() {
    const list = getStore('my_challans') || [];
    if (!list.length) return '<div class="glass-card" style="color:var(--text2);">No fee challans issued to you yet.</div>';
    return `<div class="glass-card table-wrap"><table class="data-table">
      <thead><tr><th>Challan #</th><th>Month</th><th>Amount</th><th>Due Date</th><th>Bank</th><th>Status</th></tr></thead>
      <tbody>${list.map(ch => `<tr><td><code>${esc(ch.challan_no)}</code></td><td>${esc(ch.fee_month || '—')}</td>
        <td><strong>${fmtPKR(ch.amount)}</strong>${ch.fine > 0 ? `<br><small style="color:var(--red);">+${fmtPKR(ch.fine)} after due date</small>` : ''}</td>
        <td>${esc(ch.due_date || '—')}</td><td>${esc(ch.bank || '')}<br><small>${esc(ch.account_no || '')}</small></td>
        <td><span class="status-pill ${ch.status === 'paid' ? 'on' : 'off'}">${ch.status === 'paid' ? 'Paid' : 'Unpaid'}</span></td></tr>`).join('')}</tbody></table></div>`;
}

// ========== MODAL HELPERS ==========
function openModal(html) { 
    const el = document.getElementById('admin-modal-content');
    if (el) el.innerHTML = html;
    const modal = document.getElementById('admin-modal');
    if (modal) modal.style.display = 'flex'; 
}

function closeModal() { 
    const modal = document.getElementById('admin-modal');
    if (modal) modal.style.display = 'none'; 
}
window.closeModal = closeModal;

function modalClose() { return `<button class="modal-close" onclick="closeModal()">✕</button>`; }

// ========== FILE HELPERS ==========
function imgUploadHtml(id, label = 'Thumbnail') {
    return `<div class="form-group"><label class="form-label">${label}</label><div class="upload-area"><input type="file" id="${id}_file" accept="image/*" onchange="handleImg('${id}')"><div class="upload-label"><div class="upload-icon">🖼️</div><div class="upload-text">Click to upload image (max 2MB)</div></div></div><img id="${id}_preview" class="img-preview"><div id="${id}_name" class="file-chosen"></div><input type="hidden" id="${id}_val" value=""></div>`;
}

function fileUploadHtml(id, label = 'Attach File', accept = '.pdf,.doc,.docx,.txt,.ppt,.pptx') {
    return `<div class="form-group"><label class="form-label">${label}</label><div class="upload-area"><input type="file" id="${id}_file" accept="${accept}" onchange="handleFile('${id}')"><div class="upload-label"><div class="upload-icon">📎</div><div class="upload-text">Click to upload (PDF, DOC, DOCX, TXT, PPT — max 8MB)</div></div></div><div id="${id}_name" class="file-chosen"></div><input type="hidden" id="${id}_val" value=""><input type="hidden" id="${id}_fname" value=""></div>`;
}
window.handleImg = function(id) {
    const file = document.getElementById(id + '_file').files[0];
    if (!file) return;
    if (file.size > MAX_IMG) { alert('Image too large — max 2MB'); return; }
    const r = new FileReader();
    r.onload = e => { const preview = document.getElementById(id + '_preview');
        if (preview) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        document.getElementById(id + '_val').value = e.target.result; 
        const nm = document.getElementById(id + '_name'); 
        if (nm) { nm.textContent = '✓ ' + file.name;
            nm.style.display = 'block'; } 
    };
    r.readAsDataURL(file);
};
window.handleFile = function(id) {
    const file = document.getElementById(id + '_file').files[0];
    if (!file) return;
    if (file.size > MAX_FILE) { alert('File too large — max 8MB'); return; }
    const r = new FileReader();
    r.onload = e => { document.getElementById(id + '_val').value = e.target.result;
        document.getElementById(id + '_fname').value = file.name; const nm = document.getElementById(id +
        '_name'); if (nm) { nm.textContent = '✓ ' + file.name;
        nm.style.display = 'block'; } };
    r.readAsDataURL(file);
};

function getImg(id) { return document.getElementById(id + '_val')?.value || ''; }
function getFile(id) { return { data: document.getElementById(id + '_val')?.value || '', name: document.getElementById(
            id + '_fname')?.value || '' }; }
function gv(id) { return document.getElementById(id)?.value?.trim() || ''; }

// ========== GENERIC MANAGER ==========
const storeMap = { announcement: 'announcements', news: 'news', teacher: 'teachers', paper: 'papers',
    note: 'notes', sport: 'sports', bus: 'buses', campus: 'campus', gaming: 'gaming', admission: 'admissions' };

window.openMgr = function(type) {
    const key = storeMap[type];
    if (!key) return;
    if (type === 'admission') { openAdmissionEdit(); return; }
    const data = getStore(key) || [];
    const icons = { announcement: '<i class="fa-solid fa-bullhorn"></i>', news: '<i class="fa-regular fa-newspaper"></i>', teacher: '<i class="fa-solid fa-chalkboard-user"></i>', paper: '<i class="fa-regular fa-file-lines"></i>', note: '<i class="fa-solid fa-book-open"></i>', sport: '<i class="fa-solid fa-futbol"></i>',
        bus: '<i class="fa-solid fa-bus"></i>', campus: '<i class="fa-solid fa-building-columns"></i>', gaming: '<i class="fa-solid fa-gamepad"></i>' };
    const label = type.charAt(0).toUpperCase() + type.slice(1);
    const items = data.map((item, idx) => {
        const name = item.title || item.name || item.route || `Item ${idx + 1}`;
        return `<div class="list-item"><span class="item-label">${icons[type] || '<i class="fa-solid fa-circle"></i>'} ${esc(name)}</span><div class="list-actions">
            <button class="btn btn-sm btn-ghost" onclick="openAddForm('${type}',${item.id})"><i class="fa-solid fa-pen"></i> Edit</button>
            <button class="btn btn-sm btn-danger" onclick="deleteById('${type}',${item.id})"><i class="fa-solid fa-trash"></i></button></div></div>`;
    }).join('') || '<p style="color:var(--text2);text-align:center;padding:20px;">No items yet.</p>';
    openModal(`${modalClose()}<h3><i class="fa-solid fa-list-check"></i> Manage ${label}${label.endsWith('s') ? '' : 's'}</h3><div style="max-height:300px;overflow-y:auto;margin-bottom:16px;">${items}</div><button class="btn btn-primary btn-sm" onclick="openAddForm('${type}')"><i class="fa-solid fa-plus"></i> Add New ${label}</button>`);
};

function refreshCurrentPage() {
    let currentPage = 'dashboard';
    document.querySelectorAll('.page-section').forEach(s => { if (s.classList.contains('active')) currentPage = s.id.replace('page-', ''); });
    const renderFns = { dashboard: renderDashboard, announcements: renderAnnouncements, news: renderNews, teachers: renderTeachers,
        papers: renderPapers, notes: renderNotes, sports: renderSports, campus: renderCampus, buses: renderBuses, gaming: renderGaming,
        admissions: renderAdmissions, students: renderStudentsPage, classes: () => renderDeptView(deptState.view, deptState.deptId, deptState.semId, deptState.courseId) };
    initPage(currentPage, renderFns[currentPage]);
}

window.deleteById = function(type, id) {
    if (!confirm('Delete this item? This cannot be undone.')) return;
    api('api/delete_item.php', { type, id }).then(res => {
        if (res.success) { toast('Deleted.'); closeModal(); refreshCurrentPage(); }
        else toast(res.error || 'Delete failed.', 'error');
    });
};

function currentImgHtml(img) {
    if (!img) return '';
    return `<div class="current-file">Current: ${img.startsWith('uploads/') || img.startsWith('http') || img.startsWith('data:image') ? `<img src="${esc(img)}" alt="">` : `<span style="font-size:1.6em;">${esc(img)}</span>`} <small>(leave empty to keep)</small></div>`;
}

window.openAddForm = function(type, id) {
    const item = id ? (getStore(storeMap[type]) || []).find(x => x.id === id) || {} : {};
    const v = k => esc(item[k] || '');
    const isEdit = !!id;
    let html = `${modalClose()}<h3><i class="fa-solid fa-${isEdit ? 'pen' : 'plus'}"></i> ${isEdit ? 'Edit' : 'Add'} ${type.charAt(0).toUpperCase() + type.slice(1)}</h3>`;
    const textarea = (idA, key, ph) => `<textarea id="${idA}" placeholder="${ph || ''}" rows="3">${v(key)}</textarea>`;
    if (type === 'announcement' || type === 'news') {
        html += `<div class="form-group"><label class="form-label">Title *</label><input id="f-title" placeholder="Title" value="${v('title')}"></div><div class="form-group"><label class="form-label">Description</label>${textarea('f-desc', 'desc', 'Description')}</div><div class="form-group"><label class="form-label">Date</label><input id="f-date" type="date" value="${v('date') || new Date().toISOString().slice(0, 10)}"></div>${imgUploadHtml('f-img')}`;
    } else if (type === 'teacher') {
        html += `<div class="form-row"><div class="form-group"><label class="form-label">Full Name *</label><input id="f-name" placeholder="Mr. Ali" value="${v('name')}"></div><div class="form-group"><label class="form-label">Department/Subject</label><input id="f-dept" placeholder="Mathematics" value="${v('dept')}"></div></div><div class="form-row"><div class="form-group"><label class="form-label">Qualification</label><input id="f-qual" placeholder="M.Sc." value="${v('qualification')}"></div><div class="form-group"><label class="form-label">Email</label><input id="f-email" type="email" placeholder="teacher@allied.edu" value="${v('email')}"></div></div><div class="form-group"><label class="form-label">Bio</label>${textarea('f-bio', 'bio', 'Short bio...')}</div>${imgUploadHtml('f-img', 'Photo (optional)')}<div class="form-group"><label class="form-label">Emoji (if no photo)</label><input id="f-emoji" placeholder="👩‍🏫" style="width:80px;"></div>`;
    } else if (type === 'paper') {
        html += `<div class="form-group"><label class="form-label">Title *</label><input id="f-title" placeholder="Math Final 2024" value="${v('title')}"></div><div class="form-row"><div class="form-group"><label class="form-label">Class</label><input id="f-dept" placeholder="Class 8" value="${v('dept')}"></div><div class="form-group"><label class="form-label">Year</label><input id="f-year" placeholder="2024" value="${v('year')}"></div></div>${imgUploadHtml('f-img')}${fileUploadHtml('f-file', 'Attach Paper')}${item.fileName ? `<div class="current-file">Current file: ${esc(item.fileName)} <small>(leave empty to keep)</small></div>` : ''}`;
    } else if (type === 'note') {
        html += `<div class="form-group"><label class="form-label">Title *</label><input id="f-title" placeholder="Science Notes" value="${v('title')}"></div><div class="form-group"><label class="form-label">Class</label><input id="f-dept" placeholder="Class 5" value="${v('dept')}"></div><div class="form-group"><label class="form-label">Description</label>${textarea('f-desc', 'desc')}</div>${imgUploadHtml('f-img')}${fileUploadHtml('f-file', 'Attach Notes')}${item.fileName ? `<div class="current-file">Current file: ${esc(item.fileName)} <small>(leave empty to keep)</small></div>` : ''}`;
    } else if (type === 'sport' || type === 'gaming') {
        html += `<div class="form-group"><label class="form-label">${type === 'sport' ? 'Sport/Team' : 'Name'} *</label><input id="f-name" placeholder="${type === 'sport' ? 'Cricket Team' : 'Chess Club'}" value="${v('name')}"></div><div class="form-group"><label class="form-label">Description</label>${textarea('f-desc', 'desc')}</div><div class="form-group"><label class="form-label">Schedule</label><input id="f-schedule" placeholder="Sat & Sun" value="${v('schedule')}"></div>${imgUploadHtml('f-img')}`;
    } else if (type === 'bus') {
        html += `<div class="form-group"><label class="form-label">Route *</label><input id="f-route" placeholder="Route 1" value="${v('route')}"></div><div class="form-group"><label class="form-label">Description</label>${textarea('f-desc', 'desc')}</div><div class="form-group"><label class="form-label">Schedule</label><input id="f-schedule" placeholder="7:00 AM & 2:00 PM" value="${v('schedule')}"></div>${imgUploadHtml('f-img')}`;
    } else if (type === 'campus') {
        html += `<div class="form-group"><label class="form-label">Name *</label><input id="f-name" placeholder="Library" value="${v('name')}"></div><div class="form-group"><label class="form-label">Description</label>${textarea('f-desc', 'desc')}</div>${imgUploadHtml('f-img')}`;
    }
    if (isEdit) html += currentImgHtml(item.img);
    html += `<div style="display:flex;gap:10px;margin-top:10px;"><button class="btn btn-primary" id="f-save" onclick="saveNewItem('${type}'${isEdit ? ',' + id : ''})"><i class="fa-solid fa-floppy-disk"></i> ${isEdit ? 'Save Changes' : 'Save'}</button><button class="btn btn-ghost btn-sm" onclick="openMgr('${type}')">Back</button></div>`;
    openModal(html);
};

window.saveNewItem = function(type, id) {
    const item = id ? { id } : {};
    const img = getImg('f-img');
    const need = (k, label) => { if (!gv(k)) { toast(label + ' is required.', 'error'); return false; } return true; };
    const textOf = k => document.getElementById(k)?.value || '';
    if (type === 'announcement' || type === 'news') {
        if (!need('f-title', 'Title')) return;
        Object.assign(item, { title: gv('f-title'), desc: textOf('f-desc'), date: gv('f-date'), img });
    } else if (type === 'teacher') {
        if (!need('f-name', 'Name')) return;
        Object.assign(item, { name: gv('f-name'), dept: gv('f-dept'), qualification: gv('f-qual'), email: gv('f-email'), bio: textOf('f-bio'), img: img || gv('f-emoji') });
    } else if (type === 'paper' || type === 'note') {
        if (!need('f-title', 'Title')) return;
        const f = getFile('f-file');
        Object.assign(item, { title: gv('f-title'), dept: gv('f-dept'), year: gv('f-year'), desc: textOf('f-desc'), img, file: f.data, fileName: f.name });
    } else if (type === 'sport' || type === 'gaming') {
        if (!need('f-name', 'Name')) return;
        Object.assign(item, { name: gv('f-name'), desc: textOf('f-desc'), schedule: gv('f-schedule'), img });
    } else if (type === 'bus') {
        if (!need('f-route', 'Route')) return;
        Object.assign(item, { route: gv('f-route'), desc: textOf('f-desc'), schedule: gv('f-schedule'), img });
    } else if (type === 'campus') {
        if (!need('f-name', 'Name')) return;
        Object.assign(item, { name: gv('f-name'), desc: textOf('f-desc'), img });
    }
    const btn = document.getElementById('f-save');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving…'; }
    api('api/save_item.php', { type, item }).then(res => {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save'; }
        if (res.success) { toast(id ? 'Changes saved.' : 'Saved successfully!'); closeModal(); refreshCurrentPage(); }
        else toast(res.error || 'Failed to save item.', 'error');
    });
};

// ========== ADMISSIONS EDIT ==========
window.openAdmissionEdit = function() {
    const a = getStore('admissions') || {};
    openModal(`${modalClose()}<h3>🎟️ Edit Admissions Info</h3>
    <div class="form-group"><label class="form-label">Description</label><textarea id="adm-text" rows="4">${esc(a.text||'')}</textarea></div>
    <div class="form-group"><label class="form-label">Deadline</label><input id="adm-deadline" value="${esc(a.deadline||'')}"></div>
    <div class="form-group"><label class="form-label">Eligibility</label><input id="adm-eligibility" value="${esc(a.eligibility||'')}"></div>
    <div class="form-group"><label class="form-label">Fee</label><input id="adm-fee" value="${esc(a.fee||'')}"></div>
    <button class="btn btn-primary" onclick="saveAdmission()">💾 Save</button>`);
};
window.saveAdmission = function() {
    const item = {
        text: gv('adm-text') || document.getElementById('adm-text')?.value,
        deadline: gv('adm-deadline'),
        eligibility: gv('adm-eligibility'),
        fee: gv('adm-fee')
    };
    fetch('api/save_item.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: 'admission', item })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Saved!');
            closeModal();
            refreshCurrentPage();
        } else {
            alert(res.error || 'Failed to save admissions info.');
        }
    });
};

// ========== CLASS MANAGER ==========
window.openDeptMgr = function() {
    const depts = getStore('departments') || [];
    let items = depts.map(d =>
        `<div class="list-item"><span class="item-label">${d.img && d.img.startsWith('uploads/') ? '🖼️' : esc(d.img||'🏛️')} ${esc(d.name)}</span><div class="list-actions"><button class="btn btn-sm btn-ghost" onclick="editDept(${d.id})"><i class="fa-solid fa-pen"></i></button><button class="btn btn-sm btn-danger" onclick="deleteDept(${d.id})">🗑️</button></div></div>`
        ).join('') ||
        '<p style="color:var(--text2);text-align:center;padding:20px;">No classes.</p>';
    openModal(`${modalClose()}<h3>🏛️ Manage Classes</h3>
    <div style="max-height:250px;overflow-y:auto;margin-bottom:16px;">${items}</div>
    <hr class="divider"><h4 style="margin-bottom:14px;">Add New Class</h4>
    <div class="form-group"><label class="form-label">Class Name</label><input id="dept-name" placeholder="Class 6"></div>
    <div class="form-group"><label class="form-label">Description</label><textarea id="dept-desc" rows="3" placeholder="Brief description..."></textarea></div>
    <div class="form-group"><label class="form-label">Emoji Icon</label><input id="dept-emoji" placeholder="📘" style="width:80px;"></div>
    ${imgUploadHtml('dept-img','Banner Image (optional)')}
    <button class="btn btn-primary" onclick="saveDept()">💾 Add Class</button>`);
};
window.editDept = function(id) {
    const d = (getStore('departments') || []).find(x => x.id === id);
    if (!d) return;
    openModal(`${modalClose()}<h3>✏️ Edit Class</h3>
    <div class="form-group"><label class="form-label">Class Name</label><input id="dept-name" value="${esc(d.name)}"></div>
    <div class="form-group"><label class="form-label">Description</label><textarea id="dept-desc" rows="3">${esc(d.desc || '')}</textarea></div>
    <div class="form-group"><label class="form-label">Emoji Icon (optional)</label><input id="dept-emoji" placeholder="📘" style="width:80px;"></div>
    ${imgUploadHtml('dept-img','New Banner Image (optional)')}${currentImgHtml(d.img)}
    <div style="display:flex;gap:10px;"><button class="btn btn-primary" onclick="saveDept(${id})">💾 Save Changes</button><button class="btn btn-ghost btn-sm" onclick="openDeptMgr()">Back</button></div>`);
};
window.saveDept = function(id) {
    const name = gv('dept-name');
    if (!name) return toast('Class name is required.', 'error');
    const img = getImg('dept-img') || gv('dept-emoji') || (id ? '' : '🏛️');
    const desc = document.getElementById('dept-desc')?.value || '';
    api('api/classes_mgmt.php?action=' + (id ? 'update' : 'add'), { id, name, desc, img }).then(res => {
        if (res.success) { toast(id ? 'Class updated.' : 'Class added!'); closeModal(); refreshCurrentPage(); }
        else toast(res.error || 'Failed to save class.', 'error');
    });
};
window.deleteDept = function(id, force) {
    if (!force && !confirm('Delete this class with all its subjects, notes and outlines?')) return;
    api('api/classes_mgmt.php?action=delete', { id, force: !!force }).then(res => {
        if (res.success) { toast('Class deleted.'); closeModal(); refreshCurrentPage(); }
        else if (res.needsForce) { if (confirm(res.error + '\n\nDelete anyway?')) deleteDept(id, true); }
        else toast(res.error || 'Failed to delete class.', 'error');
    });
};

// ========== SUBJECT MANAGER ==========
window.openSemMgr = function() {
    const depts = getStore('departments') || [];
    const opts = depts.map(d => `<option value="${d.id}">${esc(d.name)}</option>`).join('');
    openModal(`${modalClose()}<h3>📚 Subject Manager</h3>
    <div class="form-group"><label class="form-label">Select Class</label><select id="sem-dept" onchange="loadSemList()"><option value="">— Choose Class —</option>${opts}</select></div>
    <div id="sem-list-area"></div>`);
};
window.loadSemList = function() {
    const deptId = parseInt(document.getElementById('sem-dept').value);
    const area = document.getElementById('sem-list-area');
    if (!deptId) { area.innerHTML = ''; return; }
    const data = getStore('departments') || [];
    const dept = data.find(d => d.id === deptId);
    if (!dept) { area.innerHTML = ''; return; }
    const sems = dept.semesters || [];
    let html = `<hr class="divider"><h4>Subjects in ${esc(dept.name)}</h4>`;
    sems.forEach(s => {
        const courseCount = s.courses?.length || 0;
        html += `<div class="list-item"><div class="sem-info"><div class="sem-name">${esc(s.name)}</div><div class="sem-count">${courseCount} subject${courseCount!==1?'s':''}</div></div>
    <div class="list-actions"><button class="btn btn-sm btn-primary" onclick="openAddSubject(${deptId},${s.id},'${esc(s.name)}')">+ Subject</button></div></div>`;
    });
    area.innerHTML = html;
};
window.openAddSubject = function(deptId, semId, semName, courseId) {
    const dept = (getStore('departments') || []).find(d => d.id === deptId);
    const c = courseId ? (dept?.semesters?.[0]?.courses || []).find(x => x.id === courseId) || {} : {};
    openModal(`${modalClose()}<h3>📖 ${courseId ? 'Edit Subject' : 'Add Subject to ' + esc(dept?.name || semName)}</h3>
    <div class="form-row"><div class="form-group"><label class="form-label">Subject Name</label><input id="subj-name" placeholder="Mathematics" value="${esc(c.name || '')}"></div><div class="form-group"><label class="form-label">Code</label><input id="subj-code" placeholder="MATH-501" value="${esc(c.code || '')}"></div></div>
    <div class="form-group"><label class="form-label">Credit Hours / Periods per week</label><input id="subj-credits" type="number" min="1" max="10" value="${c.credits || 3}" style="width:100px;"></div>
    <div class="form-group"><label class="form-label">Overview</label><textarea id="subj-overview" rows="3" placeholder="What this subject covers...">${esc(c.overview || '')}</textarea></div>
    ${imgUploadHtml('subj-img','Subject Thumbnail')}${courseId ? currentImgHtml(c.thumbnail) : ''}${fileUploadHtml('subj-content','Course Content File')}${c.contentFileName ? `<div class="current-file">Current file: ${esc(c.contentFileName)} <small>(leave empty to keep)</small></div>` : ''}
    <div style="display:flex;gap:10px;"><button class="btn btn-primary" onclick="saveSubject(${deptId},${semId}${courseId ? ',' + courseId : ''})">💾 Save Subject</button><button class="btn btn-ghost btn-sm" onclick="${courseId ? 'openSubjMgr()' : 'openSemMgr()'}">Back</button></div>`);
};
window.saveSubject = function(deptId, semId, courseId) {
    const name = gv('subj-name'),
        code = gv('subj-code');
    if (!name || !code) return alert('Subject name and code required');
    const credits = parseInt(document.getElementById('subj-credits')?.value) || 3;
    const overview = gv('subj-overview');
    const thumb = getImg('subj-img');
    const content = getFile('subj-content');

    fetch('api/subjects_mgmt.php?action=' + (courseId ? 'update_subject' : 'add_subject'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            subjectId: courseId,
            classId: deptId,
            name,
            code,
            credits,
            overview,
            thumbnail: thumb,
            contentFile: content.data,
            contentFileName: content.name
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Subject saved!');
            closeModal();
            initPage('classes', function(){ courseId ? renderDeptView('detail', deptId, semId, courseId) : renderDeptView('courses', deptId, semId); });
        } else {
            alert(res.error || 'Failed to save subject.');
        }
    });
};

// ========== SUBJECT DETAIL MANAGER ==========
window.openSubjMgr = function() {
    const depts = getStore('departments') || [];
    const opts = depts.map(d => `<option value="${d.id}">${esc(d.name)}</option>`).join('');
    openModal(`${modalClose()}<h3>📖 Subject Detail Manager</h3>
    <div class="form-group"><label class="form-label">Class</label><select id="sm-dept" onchange="loadSmSems()"><option value="">— Choose —</option>${opts}</select></div>
    <div class="form-group" id="sm-sem-wrap" style="display:none;"><label class="form-label">Subject Group</label><select id="sm-sem" onchange="loadSmCourses()"><option value="">— Choose —</option></select></div>
    <div class="form-group" id="sm-course-wrap" style="display:none;"><label class="form-label">Subject</label><select id="sm-course" onchange="loadSubjDetail()"><option value="">— Choose —</option></select></div>
    <div id="sm-detail-area"></div>`);
};
window.loadSmSems = function() {
    const deptId = parseInt(document.getElementById('sm-dept').value);
    const dept = (getStore('departments') || []).find(d => d.id === deptId);
    const semSel = document.getElementById('sm-sem');
    if (semSel) semSel.innerHTML = '<option value="">— Choose —</option>' + (dept?.semesters || []).map(s =>
        `<option value="${s.id}">${esc(s.name)}</option>`).join('');
    document.getElementById('sm-sem-wrap').style.display = deptId ? 'block' : 'none';
    document.getElementById('sm-course-wrap').style.display = 'none';
    document.getElementById('sm-detail-area').innerHTML = '';
};
window.loadSmCourses = function() {
    const deptId = parseInt(document.getElementById('sm-dept').value);
    const semId = parseInt(document.getElementById('sm-sem').value);
    const dept = (getStore('departments') || []).find(d => d.id === deptId);
    const sem = dept?.semesters?.find(s => s.id === semId);
    const cSel = document.getElementById('sm-course');
    if (cSel) cSel.innerHTML = '<option value="">— Choose —</option>' + (sem?.courses || []).map(c =>
        `<option value="${c.id}">${esc(c.name)} (${esc(c.code)})</option>`).join('');
    document.getElementById('sm-course-wrap').style.display = semId ? 'block' : 'none';
    document.getElementById('sm-detail-area').innerHTML = '';
};
window.loadSubjDetail = function() {
    const deptId = parseInt(document.getElementById('sm-dept').value);
    const semId = parseInt(document.getElementById('sm-sem').value);
    const courseId = parseInt(document.getElementById('sm-course').value);
    if (!deptId || !semId || !courseId) return;
    const data = getStore('departments') || [];
    const dept = data.find(d => d.id === deptId);
    const sem = dept?.semesters?.find(s => s.id === semId);
    const course = sem?.courses?.find(c => c.id === courseId);
    if (!course) return;
    const area = document.getElementById('sm-detail-area');
    let notesList = (course.notes || []).map((n, i) =>
        `<div class="list-item"><span class="item-label">${fileIcon(n.fileName)} ${esc(n.topic)}</span><div class="list-actions">${n.file?`<a href="${n.file}" download="${n.fileName||n.topic}" class="btn btn-sm btn-success">📥</a>`:''}<button class="btn btn-sm btn-danger" onclick="deleteNote(${deptId},${semId},${courseId},${i})">🗑️</button></div></div>`
        ).join('') ||
        '<p style="color:var(--text2);text-align:center;">No notes yet.</p>';
    let weeksList = (course.weeks || []).sort((a, b) => a.weekNumber - b.weekNumber).map(w =>
        `<div class="list-item"><span class="item-label">Week ${w.weekNumber}: ${esc(w.title||'—')}</span><div class="list-actions"><button class="btn btn-sm btn-danger" onclick="deleteWeek(${deptId},${semId},${courseId},${w.weekNumber})">🗑️</button></div></div>`
        ).join('') ||
        '<p style="color:var(--text2);text-align:center;">No weeks defined.</p>';
    area.innerHTML = `<hr class="divider"><h4>📝 Notes for "${esc(course.name)}"</h4>
    <div style="max-height:200px;overflow-y:auto;margin-bottom:10px;">${notesList}</div>
    <button class="btn btn-sm btn-primary" onclick="openAddNoteForm(${deptId},${semId},${courseId})">+ Add Note</button><div id="add-note-form"></div>
    <hr class="divider"><h4>📅 Weekly Outline</h4>
    <div style="max-height:200px;overflow-y:auto;margin-bottom:10px;">${weeksList}</div>
    <button class="btn btn-sm btn-primary" onclick="openAddWeekForm(${deptId},${semId},${courseId})">+ Add Week</button><div id="add-week-form"></div>
    <hr class="divider"><h4>⚙️ Subject</h4>
    <div style="display:flex;gap:8px;flex-wrap:wrap;"><button class="btn btn-sm btn-ghost" onclick="openAddSubject(${deptId},${semId},'Subjects',${courseId})"><i class="fa-solid fa-pen"></i> Edit Subject</button>
    <button class="btn btn-sm btn-danger" onclick="deleteSubject(${deptId},${semId},${courseId})">Delete This Subject</button></div>`;
};
window.openAddNoteForm = function(deptId, semId, courseId) {
    document.getElementById('add-note-form').innerHTML =
        `<div class="glass-card" style="margin-top:12px;"><div class="form-group"><label class="form-label">Topic</label><input id="note-topic" placeholder="Chapter 3"></div>${imgUploadHtml('note-img','Thumbnail (optional)')}${fileUploadHtml('note-file','Note File')}<div style="display:flex;gap:8px;"><button class="btn btn-primary btn-sm" onclick="saveNote(${deptId},${semId},${courseId})">💾 Save Note</button><button class="btn btn-ghost btn-sm" onclick="document.getElementById('add-note-form').innerHTML=''">Cancel</button></div></div>`;
};
window.saveNote = function(deptId, semId, courseId) {
    const topic = gv('note-topic');
    if (!topic) return alert('Topic required');
    const thumb = getImg('note-img');
    const f = getFile('note-file');

    fetch('api/subjects_mgmt.php?action=add_note', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            subjectId: courseId,
            topic,
            thumbnail: thumb,
            file: f.data,
            fileName: f.name
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Note saved!');
            initPage('classes', function() {
                renderDeptView('detail', deptId, semId, courseId);
                openSubjMgr();
            });
        } else {
            alert(res.error || 'Failed to save note.');
        }
    });
};
window.deleteNote = function(deptId, semId, courseId, idx) {
    if (!confirm('Delete note?')) return;
    
    // Fetch note database id if available
    const noteObj = window.alliedData.departments
        .find(d => d.id === deptId)?.semesters
        ?.find(s => s.id === semId)?.courses
        ?.find(c => c.id === courseId)?.notes[idx];
    
    const payload = { subjectId: courseId };
    if (noteObj && noteObj.id) {
        payload.noteId = noteObj.id;
    } else {
        payload.topic = noteObj ? noteObj.topic : '';
    }

    fetch('api/subjects_mgmt.php?action=delete_note', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            initPage('classes', function() {
                renderDeptView('detail', deptId, semId, courseId);
                openSubjMgr();
            });
        } else {
            alert(res.error || 'Failed to delete note.');
        }
    });
};
window.openAddWeekForm = function(deptId, semId, courseId) {
    document.getElementById('add-week-form').innerHTML =
        `<div class="glass-card" style="margin-top:12px;"><div class="form-row"><div class="form-group"><label class="form-label">Week (1–52)</label><input id="wk-num" type="number" min="1" max="52" placeholder="1"></div><div class="form-group"><label class="form-label">Title</label><input id="wk-title" placeholder="Introduction"></div></div><div class="form-group"><label class="form-label">Description</label><textarea id="wk-desc" rows="2"></textarea></div><div style="display:flex;gap:8px;"><button class="btn btn-primary btn-sm" onclick="saveWeek(${deptId},${semId},${courseId})">💾 Save Week</button><button class="btn btn-ghost btn-sm" onclick="document.getElementById('add-week-form').innerHTML=''">Cancel</button></div></div>`;
};
window.saveWeek = function(deptId, semId, courseId) {
    const wn = parseInt(document.getElementById('wk-num')?.value);
    if (!wn || wn < 1 || wn > 52) return alert('Valid week number (1–52) required');
    const title = gv('wk-title'),
        desc = document.getElementById('wk-desc')?.value || '';

    fetch('api/subjects_mgmt.php?action=add_week', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            subjectId: courseId,
            weekNumber: wn,
            title,
            description: desc
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Week saved!');
            initPage('classes', function() {
                renderDeptView('detail', deptId, semId, courseId);
                openSubjMgr();
            });
        } else {
            alert(res.error || 'Failed to save week outline.');
        }
    });
};
window.deleteWeek = function(deptId, semId, courseId, wn) {
    if (!confirm('Delete week?')) return;
    fetch('api/subjects_mgmt.php?action=delete_week', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            subjectId: courseId,
            weekNumber: wn
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            initPage('classes', function() {
                renderDeptView('detail', deptId, semId, courseId);
                openSubjMgr();
            });
        } else {
            alert(res.error || 'Failed to delete week.');
        }
    });
};
window.deleteSubject = function(deptId, semId, courseId) {
    if (!confirm('Delete this subject?')) return;
    fetch('api/subjects_mgmt.php?action=delete_subject', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ subjectId: courseId })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('Subject deleted.');
            closeModal();
            initPage('classes', function(){ renderDeptView('courses', deptId, semId); });
        } else {
            alert(res.error || 'Failed to delete subject.');
        }
    });
};

// ========== CO-ADMIN MANAGER ==========
window.openCoAdminMgr = function() {
    if (!isHeadAdmin()) return;
    openModal(`${modalClose()}<h3>🔐 Verify Admin Password</h3>
    <div class="form-group"><input id="verify-pwd" type="password" placeholder="Enter your password" onkeydown="if(event.key==='Enter')checkVerifyPwd()"></div>
    <button class="btn btn-primary" onclick="checkVerifyPwd()">Verify</button>
    <p id="verify-err" style="color:var(--red);margin-top:8px;"></p>`);
};
window.checkVerifyPwd = function() {
    const password = document.getElementById('verify-pwd')?.value || '';
    api('api/auth.php?action=verify', { password }).then(res => {
        if (res.success) showCoAdmins();
        else document.getElementById('verify-err').innerText = res.error || 'Wrong password';
    });
};

function showCoAdmins() {
    // Under our PHP backend, we can load users list and allow additions/deletions!
    // Since users is private admin information, we can fetch them on demand or fetch all users in window.alliedData
    // We added users fetch list or mock. Let's make it work perfectly via AJAX in the future, or fetch users from alliedData
    const users = window.alliedData.users || [];
    const coAdmins = users.filter(u => u.role === 'co_admin');
    const perms = ['announcement', 'news', 'teacher', 'department', 'paper', 'note', 'sport', 'admission', 'campus',
        'bus', 'gaming', 'student_management', 'fee'
    ];
    let list = coAdmins.map(u =>
        `<div class="list-item"><span class="item-label">👤 ${esc(u.username)} <small style="color:var(--text2);">(${(u.permissions||[]).join(', ')})</small></span><button class="btn btn-sm btn-danger" onclick="removeCoAdmin('${esc(u.username)}')">Remove</button></div>`
        ).join('') ||
        '<p style="color:var(--text2);text-align:center;">No co-admins yet.</p>';
    openModal(`${modalClose()}<h3>👥 Co-Admin Management</h3>
    <div style="max-height:220px;overflow-y:auto;margin-bottom:16px;">${list}</div>
    <hr class="divider"><h4 style="margin-bottom:14px;">Add Co-Admin</h4>
    <div class="form-row"><div class="form-group"><label class="form-label">Username</label><input id="co-user" placeholder="coadmin1"></div><div class="form-group"><label class="form-label">Password</label><input id="co-pwd" type="password" placeholder="••••••"></div></div>
    <div class="form-group"><label class="form-label">Confirm Password</label><input id="co-confirm" type="password" placeholder="••••••"></div>
    <div class="form-group"><label class="form-label">Permissions</label><div class="perm-grid">${perms.map(p=>`<label class="perm-label"><input type="checkbox" class="co-perm" value="${p}"> ${p.replace('_',' ')}</label>`).join('')}</div></div>
    <div style="display:flex;gap:8px;margin-top:8px;"><button class="btn btn-primary" onclick="addCoAdmin()">Add Co-Admin</button><button class="btn btn-ghost btn-sm" onclick="selectAllPerms()">Select All</button></div>
    <p id="co-err" style="color:var(--red);margin-top:8px;"></p>`);
}
window.selectAllPerms = function() { document.querySelectorAll('.co-perm').forEach(cb => cb.checked = true); };
window.addCoAdmin = function() {
    const u = gv('co-user'),
        p = document.getElementById('co-pwd')?.value,
        c = document.getElementById('co-confirm')?.value;
    if (!u || !p) return document.getElementById('co-err').innerText = 'Fill username and password';
    if (p !== c) return document.getElementById('co-err').innerText = 'Passwords do not match';
    const perms = Array.from(document.querySelectorAll('.co-perm:checked')).map(cb => cb.value);
    if (!perms.length) return document.getElementById('co-err').innerText = 'Select at least one permission';

    // Call REST endpoint to save co-admin
    fetch('api/save_item.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            type: 'co_admin', // Handled by API
            item: { username: u, password: p, permissions: perms.join(',') }
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Co-admin added!');
            initPage('dashboard', function() {
                showCoAdmins();
            });
        } else {
            document.getElementById('co-err').innerText = res.error || 'Failed to add co-admin';
        }
    });
};
window.removeCoAdmin = function(uname) {
    if (!confirm(`Remove co-admin ${uname}?`)) return;
    fetch('api/delete_item.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: 'co_admin', id: uname }) // Handled in API by matching username
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            initPage('dashboard', showCoAdmins);
        } else {
            alert(res.error || 'Failed to remove co-admin');
        }
    });
};

// ========== CHANGE PASSWORD ==========
window.showChangePwd = function() {
    openModal(`${modalClose()}<h3>🔑 Change Password</h3>
    <div class="form-group"><label class="form-label">Current Password</label><input id="old-pwd" type="password" placeholder="••••••"></div>
    <div class="form-group"><label class="form-label">New Password</label><input id="new-pwd" type="password" placeholder="••••••"></div>
    <div class="form-group"><label class="form-label">Confirm New Password</label><input id="conf-pwd" type="password" placeholder="••••••"></div>
    <button class="btn btn-primary" onclick="changePwd()">Update Password</button>
    <p id="pwd-err" style="color:var(--red);margin-top:8px;"></p>`);
};
window.changePwd = function() {
    const oldPassword = document.getElementById('old-pwd')?.value;
    const newPassword = document.getElementById('new-pwd')?.value;
    const confirmPassword = document.getElementById('conf-pwd')?.value;
    const errEl = document.getElementById('pwd-err');
    
    if (!oldPassword || !newPassword || !confirmPassword) return errEl.innerText = 'All fields required';
    if (newPassword !== confirmPassword) return errEl.innerText = 'New passwords do not match';
    if (newPassword.length < 6) return errEl.innerText = 'Minimum 6 characters';

    fetch('api/change_password.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ oldPassword, newPassword, confirmPassword })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert('✅ Password changed successfully!');
            closeModal();
        } else {
            errEl.innerText = res.error || 'Failed to change password.';
        }
    });
};

// ========== INIT AND BOOTSTRAP ==========
setTimeout(() => {
    const loader = document.getElementById('loader');
    if (loader) { loader.style.opacity = '0';
        setTimeout(() => { if (loader) loader.style.display = 'none'; }, 800); }
}, 1200);

// Handle login modal tab clicks
const tabBtns = document.querySelectorAll('#login-type-tabs button');
if (tabBtns.length > 0) {
    tabBtns.forEach((btn, i) => {
        btn.addEventListener('click', () => setLoginType(i === 0 ? 'admin' : 'student'));
    });
}

// Master initPage called on page load
window.initPage = function(pageName, renderFn) {
    const saved = localStorage.getItem('allied_theme');
    if (saved) setTheme(saved);
    
    // Fetch global state asynchronously from server DB
    fetch('api/get_data.php')
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                window.alliedData = res.data;
            } else {
                console.error("Backend state load failed:", res.error);
                window.alliedData = {};
            }
            updateSidebarForAuth();
            markActiveNav(pageName);
            if (renderFn) renderFn();
        })
        .catch(err => {
            console.error("Fatal connection error to PHP API:", err);
            window.alliedData = {};
            updateSidebarForAuth();
            markActiveNav(pageName);
            if (renderFn) renderFn();
        });
};

// ========== PWA: service worker + install button ==========
if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
    window.addEventListener('load', () => navigator.serviceWorker.register('service-worker.js').catch(() => {}));
}
let _installPrompt = null;
window.addEventListener('beforeinstallprompt', e => {
    e.preventDefault();
    _installPrompt = e;
    const b = document.getElementById('install-btn');
    if (b) b.style.display = 'block';
});
document.getElementById('install-btn')?.addEventListener('click', () => {
    if (!_installPrompt) return;
    _installPrompt.prompt();
    _installPrompt.userChoice.finally(() => {
        _installPrompt = null;
        document.getElementById('install-btn').style.display = 'none';
    });
});

// Enter key submits the sidebar login modal
['login-password', 'login-student-password'].forEach(id => {
    document.getElementById(id)?.addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });
});
