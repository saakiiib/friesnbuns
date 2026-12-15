// FriesNBuns frontend JS (vanilla — no jQuery / Bootstrap JS dependency)

function dismissAlert(alert) {
    if (!alert || alert.dataset.dismissing) return;
    alert.dataset.dismissing = '1';
    alert.style.transition = 'opacity .4s ease';
    alert.style.opacity = '0';
    setTimeout(function () { alert.remove(); }, 400);
}

function showFlash(type, msg, timeout) {
    var box = document.getElementById('flash-msg');
    if (!box) return;
    box.innerHTML = '<div class="alert alert-' + type + ' alert-dismissible">' + msg +
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    var alert = box.querySelector('.alert');
    setTimeout(function () { dismissAlert(alert); }, timeout);
}

function showSuccess(msg) { showFlash('success', msg, 3500); }
function showError(msg) { showFlash('danger', msg, 4000); }

// Dismiss flash alerts (replaces Bootstrap JS data-bs-dismiss behaviour)
document.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest('[data-bs-dismiss="alert"]');
    if (btn) dismissAlert(btn.closest('.alert'));
});

// Shared AJAX handler for .fnb-form (newsletter, contact, franchising)
document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.classList || !form.classList.contains('fnb-form')) return;
    e.preventDefault();

    var btn = form.querySelector('button[type="submit"]');
    var original = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.innerHTML = 'Sending...'; }

    var tokenMeta = document.querySelector('meta[name="csrf-token"]');
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': tokenMeta ? tokenMeta.content : '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: new URLSearchParams(new FormData(form)),
        credentials: 'same-origin'
    }).then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) {
            return { ok: res.ok, status: res.status, data: data };
        });
    }).then(function (r) {
        var res = r.data || {};
        if (r.ok) {
            showSuccess(res.message || 'Done!');
            form.reset();
            if (res.math_question) {
                var q = document.getElementById('math-question');
                if (q) q.textContent = res.math_question;
            }
        } else {
            if (res.math_question) {
                var q2 = document.getElementById('math-question');
                if (q2) q2.textContent = res.math_question;
                var ans = form.querySelector('[name="math_answer"]');
                if (ans) ans.value = '';
            }
            if (r.status === 422 && res.errors) {
                var first = Object.values(res.errors)[0][0];
                showError(first);
            } else {
                showError(res.message || 'Something went wrong. Please try again.');
            }
        }
    }).catch(function () {
        showError('Something went wrong. Please try again.');
    }).finally(function () {
        if (btn) { btn.disabled = false; btn.innerHTML = original; }
    });
});

// Mobile nav
document.addEventListener('click', function (e) {
    var toggle = e.target.closest && e.target.closest('.nav-toggle');
    if (toggle) {
        var links = document.querySelector('.nav-links');
        if (links) {
            var open = links.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        return;
    }
    var link = e.target.closest && e.target.closest('.nav-links a');
    if (link) {
        var links2 = document.querySelector('.nav-links');
        if (links2) links2.classList.remove('open');
        var t2 = document.querySelector('.nav-toggle');
        if (t2) t2.setAttribute('aria-expanded', 'false');
    }
});

// Story videos: only download/play when scrolled into view (keeps the
// 4.7 MB clip out of the initial page load entirely).
var storyVideoObserver = null;
function initStoryVideos() {
    var videos = document.querySelectorAll('.story-video:not([data-io-observed])');
    if (!videos.length) return;
    var saveData = navigator.connection && navigator.connection.saveData;
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (saveData || reducedMotion || !('IntersectionObserver' in window)) {
        videos.forEach(function (v) { v.dataset.ioObserved = '1'; });
        return;
    }
    if (!storyVideoObserver) {
        storyVideoObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                var v = entry.target;
                if (entry.isIntersecting) {
                    var p = v.play();
                    if (p && p.catch) p.catch(function () {});
                } else {
                    v.pause();
                }
            });
        }, { threshold: 0.25 });
    }
    videos.forEach(function (v) {
        v.dataset.ioObserved = '1';
        storyVideoObserver.observe(v);
    });
}

document.addEventListener('DOMContentLoaded', initStoryVideos);
document.addEventListener('spa:loaded', initStoryVideos);
initStoryVideos();
