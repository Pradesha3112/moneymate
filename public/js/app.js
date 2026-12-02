(function () {
    'use strict';

    // -------- Theme toggle --------
    const root = document.documentElement;
    const btn  = document.getElementById('themeToggle');

    function setTheme(theme, persistToServer) {
        root.setAttribute('data-theme', theme);
        try { localStorage.setItem('mm_theme', theme); } catch (e) {}
        try {
            document.cookie = 'mm_theme=' + theme + ';path=/;max-age=' + (60 * 60 * 24 * 365) + ';SameSite=Strict';
        } catch (e) {}
        if (persistToServer && window.__MM__ && window.__MM__.loggedIn) {
            fetch(window.__MM__.url + '/theme', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ theme: theme, _csrf: window.__MM__.csrf })
            }).catch(() => {});
        }
    }

    // On page load, sync localStorage with server-side value on first visit
    (function initTheme() {
        let stored = null;
        try { stored = localStorage.getItem('mm_theme'); } catch (e) {}
        const serverTheme = root.getAttribute('data-theme') || 'light';
        if (stored && stored !== serverTheme) {
            setTheme(stored, false);
        } else if (stored === null) {
            try { localStorage.setItem('mm_theme', serverTheme); } catch (e) {}
        }
    })();

    if (btn) {
        btn.addEventListener('click', function () {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            setTheme(next, true);
        });
    }

    // -------- Mobile menu --------
    const menuBtn = document.getElementById('navMenuBtn');
    const navLinks = document.getElementById('navLinks');
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });
        navLinks.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') navLinks.classList.remove('open');
        });
    }
        // ========================================
    // PHASE 5 — Feed interactions
    // ========================================
    if (window.__MM__ && window.__MM__.loggedIn) {

        // -------- LIKE --------
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.like-btn');
            if (!btn) return;
            e.preventDefault();
            const postId = btn.dataset.postId;
            fetch(window.__MM__.url + '/api/like', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, _csrf: window.__MM__.csrf })
            })
            .then(r => r.json())
            .then(d => {
                if (!d.ok) return;
                btn.classList.toggle('liked', d.liked);
                btn.querySelector('.like-count').textContent = d.count;
            })
            .catch(() => {});
        });

        // -------- COMMENT toggle (show/hide form area) --------
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.comment-toggle');
            if (!btn) return;
            const postId = btn.dataset.postId;
            const area = document.getElementById('comments-' + postId);
            if (!area) return;
            const form = area.querySelector('.comment-form');
            if (form) form.querySelector('input').focus();
        });

        // -------- COMMENT submit --------
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.comment-form');
            if (!form) return;
            e.preventDefault();
            const postId = form.dataset.postId;
            const input  = form.querySelector('input[name="comment"]');
            const content = input.value.trim();
            if (!content) return;

            fetch(window.__MM__.url + '/api/comment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, content: content, _csrf: window.__MM__.csrf })
            })
            .then(r => r.json())
            .then(d => {
                if (!d.ok) { alert(d.msg || 'Failed'); return; }
                const area = document.getElementById('comments-' + postId);
                const div  = document.createElement('div');
                div.className = 'comment';
                div.innerHTML = '<span class="comment-author"></span><span class="comment-content"></span><span class="comment-time">just now</span>';
                div.querySelector('.comment-author').textContent  = d.comment.author_name + ':';
                div.querySelector('.comment-content').textContent = d.comment.content;
                area.insertBefore(div, form);

                const toggleBtn = document.querySelector('.comment-toggle[data-post-id="' + postId + '"] .comment-count');
                if (toggleBtn) toggleBtn.textContent = d.count;

                input.value = '';
            })
            .catch(() => alert('Network error'));
        });

        // -------- REPORT modal --------
        const reportModal = document.getElementById('reportModal');
        const reportForm  = document.getElementById('reportForm');
        let reportPostId  = null;

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.report-btn');
            if (!btn) return;
            e.preventDefault();
            reportPostId = btn.dataset.postId;
            if (reportModal) reportModal.hidden = false;
        });

        const reportCancel = document.getElementById('reportCancel');
        if (reportCancel) {
            reportCancel.addEventListener('click', () => {
                if (reportModal) reportModal.hidden = true;
                if (reportForm) reportForm.reset();
            });
        }

        if (reportForm) {
            reportForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const reason = reportForm.querySelector('textarea[name="reason"]').value.trim();
                if (!reason || reason.length < 3) { alert('Please add a reason.'); return; }

                fetch(window.__MM__.url + '/api/report', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: reportPostId, reason: reason, _csrf: window.__MM__.csrf })
                })
                .then(r => r.json())
                .then(d => {
                    alert(d.msg || (d.ok ? 'Reported' : 'Failed'));
                    if (d.ok) {
                        reportModal.hidden = true;
                        reportForm.reset();
                    }
                })
                .catch(() => alert('Network error'));
            });
        }
    }

})();