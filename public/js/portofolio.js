(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        // ===== THEME (DARK / LIGHT) =====
        var themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                var root = document.documentElement;
                var isDark = root.classList.contains('dark');
                if (isDark) {
                    root.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    root.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });
        }

        // ===== NAVBAR SCROLL EFFECT =====
        var nav = document.getElementById('navbar');
        var toTop = document.getElementById('toTop');
        var progress = document.getElementById('scrollProgress');

        function onScroll() {
            var y = window.scrollY || window.pageYOffset;

            if (nav) {
                if (y > 40) {
                    nav.classList.add('shadow-lg');
                } else {
                    nav.classList.remove('shadow-lg');
                }
            }

            if (toTop) {
                if (y > 300) {
                    toTop.classList.remove('opacity-0', 'translate-y-10', 'invisible');
                    toTop.classList.add('opacity-100', 'translate-y-0', 'visible');
                } else {
                    toTop.classList.add('opacity-0', 'translate-y-10', 'invisible');
                    toTop.classList.remove('opacity-100', 'translate-y-0', 'visible');
                }
            }

            if (progress) {
                var height = document.documentElement.scrollHeight - window.innerHeight;
                var percent = height > 0 ? (y / height) * 100 : 0;
                progress.style.width = percent + '%';
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // ===== MOBILE MENU =====
        var menuBtn = document.getElementById('menuBtn');
        var mobileMenu = document.getElementById('mobileMenu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });

            mobileMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    mobileMenu.classList.add('hidden');
                });
            });
        }

        // ===== SKILL BARS ANIMATION =====
        var bars = document.querySelectorAll('.skill-bar');
        if (bars.length) {
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            var bar = entry.target;
                            var value = parseInt(bar.getAttribute('data-percent') || '0', 10);
                            bar.style.width = Math.min(100, Math.max(0, value)) + '%';
                            observer.unobserve(bar);
                        }
                    });
                }, { threshold: 0.15 });

                bars.forEach(function (bar) { observer.observe(bar); });
            } else {
                bars.forEach(function (bar) {
                    bar.style.width = (bar.getAttribute('data-percent') || 0) + '%';
                });
            }
        }

        // ===== PROJECT PREVIEW MODAL =====
        var modal = document.getElementById('projectModal');
        if (modal) {
            var modalImage = document.getElementById('modalImage');
            var modalTitle = document.getElementById('modalTitle');
            var modalDescription = document.getElementById('modalDescription');
            var modalProblem = document.getElementById('modalProblem');
            var modalProblemWrap = document.getElementById('modalProblemWrap');
            var modalGoal = document.getElementById('modalGoal');
            var modalGoalWrap = document.getElementById('modalGoalWrap');
            var modalMeta = document.getElementById('modalMeta');
            var modalDetail = document.getElementById('modalDetail');
            var modalDemo = document.getElementById('modalDemo');
            var modalGithub = document.getElementById('modalGithub');

            function setText(el, value) {
                if (el) { el.textContent = value || ''; }
            }

            function openModal(button) {
                setText(modalTitle, button.getAttribute('data-title'));
                setText(modalDescription, button.getAttribute('data-description'));

                var problem = button.getAttribute('data-problem');
                setText(modalProblem, problem);
                modalProblemWrap.style.display = problem ? '' : 'none';

                var goal = button.getAttribute('data-goal');
                setText(modalGoal, goal);
                modalGoalWrap.style.display = goal ? '' : 'none';

                if (modalImage) {
                    modalImage.src = button.getAttribute('data-image') || '';
                    modalImage.alt = button.getAttribute('data-title') || '';
                }

                if (modalMeta) {
                    modalMeta.innerHTML = '';
                    var role = button.getAttribute('data-role');
                    var tech = button.getAttribute('data-tech');
                    var chips = [];
                    if (role) { chips.push('Peran: ' + role); }
                    if (tech) { chips.push('Teknologi: ' + tech); }
                    chips.forEach(function (text) {
                        var span = document.createElement('span');
                        span.className = 'px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold';
                        span.textContent = text;
                        modalMeta.appendChild(span);
                    });
                }

                if (modalDetail) {
                    modalDetail.href = button.getAttribute('data-detail-url') || '#';
                }

                var demo = button.getAttribute('data-demo');
                if (modalDemo) {
                    if (demo) { modalDemo.href = demo; modalDemo.classList.remove('hidden'); }
                    else { modalDemo.classList.add('hidden'); }
                }

                var github = button.getAttribute('data-github');
                if (modalGithub) {
                    if (github) { modalGithub.href = github; modalGithub.classList.remove('hidden'); }
                    else { modalGithub.classList.add('hidden'); }
                }

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.preview-btn').forEach(function (button) {
                button.addEventListener('click', function () { openModal(button); });
            });

            modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
                el.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        }

        // ===== PAGE TRANSITION =====
        var pageContent = document.getElementById('pageContent');
        var pageTransition = document.getElementById('pageTransition');

        function clearPageTransition() {
            if (pageContent) {
                pageContent.classList.remove('page-leaving');
            }
            document.documentElement.classList.remove('page-transitioning');
        }

        if (pageTransition && document.documentElement.classList.contains('page-transitioning')) {
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    document.documentElement.classList.remove('page-transitioning');
                });
            });
        }

        if (pageContent) {
            var isTransitioning = false;
            var reduceMotion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)').matches : false;

            document.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    if (isTransitioning || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                        return;
                    }

                    var href = link.getAttribute('href');
                    if (!href || href.charAt(0) === '#') { return; }
                    if (link.target === '_blank' || link.hasAttribute('download')) { return; }
                    if (link.hasAttribute('data-no-transition')) { return; }
                    if (/^(mailto:|tel:|javascript:)/i.test(href)) { return; }
                    if (link.host !== window.location.host) { return; }
                    if (link.pathname === window.location.pathname && link.hash) { return; }
                    if (link.pathname === window.location.pathname && link.search === window.location.search && !link.hash) { return; }

                    e.preventDefault();
                    isTransitioning = true;

                    try {
                        sessionStorage.setItem('page-transition', '1');
                    } catch (error) {}

                    pageContent.classList.add('page-leaving');
                    document.documentElement.classList.add('page-transitioning');

                    setTimeout(function () {
                        window.location.href = link.href;
                    }, reduceMotion ? 0 : 200);
                });
            });
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                clearPageTransition();
            }
        });
    });
})();
