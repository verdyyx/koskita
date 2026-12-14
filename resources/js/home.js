window.__homeLazyBooted = true;

(function () {
    const STAGGER_MS = 40;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ========================================
    // 1. MORPH ANIMATION UNTUK TOMBOL
    // ========================================
    function initButtonMorph() {
        const selector = '.pill, .aksi.ya, .aksi.lihat, .btn-buka-ulasan, .ulasan-ajakan a, .filter-btn';

        document.addEventListener('pointermove', function (e) {
            const btn = e.target.closest(selector);
            if (!btn) return;
            const rect = btn.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            btn.style.setProperty('--mx', x.toFixed(1) + '%');
            btn.style.setProperty('--my', y.toFixed(1) + '%');
        }, { passive: true });

        document.addEventListener('pointerdown', function (e) {
            const btn = e.target.closest(selector);
            if (!btn) return;
            const rect = btn.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            btn.style.setProperty('--mx', x.toFixed(1) + '%');
            btn.style.setProperty('--my', y.toFixed(1) + '%');
        }, { passive: true });

        const ulasanForm = document.querySelector('#modalUlasan form');
        if (ulasanForm) {
            ulasanForm.addEventListener('submit', function () {
                const submitBtn = ulasanForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.classList.add('is-morphing-submit');
            });
        }
    }

    // ========================================
    // 2. LAZY LOADING MEDIA & SCROLL REVEAL (40ms STAGGER)
    // ========================================
    function loadLazyMedia(container) {
        if (!container) return;
        const targets = [];
        if (container.matches && container.matches('.lazy-media[data-src]')) {
            targets.push(container);
        }
        container.querySelectorAll?.('.lazy-media[data-src]').forEach((el) => targets.push(el));

        targets.forEach((el) => {
            const realSrc = el.getAttribute('data-src');
            if (!realSrc) return;

            const host = el.closest('.foto, .galeri-item, .peta');

            const markLoaded = () => {
                el.classList.add('is-loaded');
                if (host) host.classList.remove('is-media-loading');
            };

            if (el.tagName === 'IMG') {
                el.addEventListener('load', markLoaded, { once: true });
                el.addEventListener('error', markLoaded, { once: true });
                el.src = realSrc;
                el.removeAttribute('data-src');
                if (el.complete && el.naturalWidth > 0) {
                    markLoaded();
                }
            } else if (el.tagName === 'IFRAME') {
                el.addEventListener('load', markLoaded, { once: true });
                el.src = realSrc;
                el.removeAttribute('data-src');
                setTimeout(markLoaded, 1600);
            }
        });
    }

    function sortByDomOrder(elements) {
        return elements.slice().sort((a, b) => {
            if (a === b) return 0;
            return (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING) ? -1 : 1;
        });
    }

    function revealBatch(elements) {
        const sorted = sortByDomOrder(elements.filter((el) => !el.classList.contains('is-visible')));
        if (!sorted.length) return;

        sorted.forEach((el, index) => {
            const delayMs = index * STAGGER_MS;
            el.style.setProperty('--stagger-delay', delayMs + 'ms');

            loadLazyMedia(el);

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    el.classList.add('is-visible');
                });
            });

            window.setTimeout(() => {
                el.classList.add('is-settled');
                el.style.setProperty('--stagger-delay', '0ms');
            }, delayMs + 920);
        });
    }

    let verticalObserver = null;
    const sliderObservers = new WeakMap();

    function ensureSliderObserver(slider) {
        if (sliderObservers.has(slider)) return sliderObservers.get(slider);

        const obs = new IntersectionObserver((entries) => {
            if (slider.dataset.sliderInView !== '1') return;
            const batch = [];
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    obs.unobserve(entry.target);
                    batch.push(entry.target);
                }
            });
            if (batch.length) revealBatch(batch);
        }, {
            root: slider,
            threshold: 0.08,
            rootMargin: '0px 36px 0px 36px'
        });

        sliderObservers.set(slider, obs);
        return obs;
    }

    function registerLazyElements() {
        const allItems = Array.from(document.querySelectorAll('.lazy-reveal'));

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            allItems.forEach((el) => {
                el.classList.add('is-visible', 'is-settled');
                loadLazyMedia(el);
            });
            document.querySelectorAll('.lazy-media[data-src]').forEach((m) => loadLazyMedia(m));
            return;
        }

        if (!verticalObserver) {
            verticalObserver = new IntersectionObserver((entries) => {
                const batch = [];
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    const target = entry.target;
                    if (target.hasAttribute('data-lazy-slider')) {
                        target.dataset.sliderInView = '1';
                        verticalObserver.unobserve(target);
                        const hObs = ensureSliderObserver(target);
                        target.querySelectorAll('.lazy-reveal:not(.is-visible)').forEach((card) => {
                            hObs.observe(card);
                        });
                    } else {
                        verticalObserver.unobserve(target);
                        batch.push(target);
                    }
                });

                if (batch.length) revealBatch(batch);
            }, {
                root: null,
                threshold: 0.05,
                rootMargin: '0px 0px -24px 0px'
            });
        }

        allItems.forEach((el) => {
            if (el.classList.contains('is-visible')) return;
            const parentSlider = el.closest('[data-lazy-slider]');
            if (parentSlider) {
                if (parentSlider.dataset.sliderInView === '1') {
                    ensureSliderObserver(parentSlider).observe(el);
                }
            } else {
                verticalObserver.observe(el);
            }
        });

        document.querySelectorAll('[data-lazy-slider]').forEach((slider) => {
            if (slider.dataset.sliderInView !== '1') {
                verticalObserver.observe(slider);
            }
        });
    }

    window.__refreshHomeLazy = registerLazyElements;

    // ========================================
    // 3. BOTTOM LIQUID GLASS DOCK (MOBILE)
    // ========================================
    function initBottomDock() {
        const dock = document.getElementById('bottomDock');
        if (!dock) return;

        const indicator = dock.querySelector('.dock-indicator');
        const items = Array.from(dock.querySelectorAll('.dock-item'));
        if (!indicator || !items.length) return;

        let activeItem = items.find((i) => i.classList.contains('is-active')) || items[0];
        let morphTimer = null;
        let spyLockUntil = 0;

        function positionIndicator(target, immediate) {
            if (!target || dock.offsetParent === null) return;

            if (immediate) {
                indicator.style.transition = 'none';
            }

            indicator.style.width = target.offsetWidth + 'px';
            indicator.style.transform = `translate3d(${target.offsetLeft}px, 0, 0)`;
            indicator.classList.add('ready');

            if (immediate) {
                indicator.getBoundingClientRect();
                indicator.style.transition = '';
            }
        }

        function setActiveDock(target, animate = true) {
            if (!target) return;
            const changed = target !== activeItem;
            activeItem = target;

            items.forEach((item) => {
                item.classList.toggle('is-active', item === target);
            });

            if (animate && changed && !prefersReducedMotion) {
                indicator.classList.add('is-morphing');
                window.clearTimeout(morphTimer);
                morphTimer = window.setTimeout(() => {
                    indicator.classList.remove('is-morphing');
                }, 380);
            }

            positionIndicator(target, !animate);
        }

        // Kilau cair mengikuti sentuhan/kursor di dock
        const updateGlow = (e) => {
            const point = e.touches ? e.touches[0] : e;
            if (!point) return;
            const rect = dock.getBoundingClientRect();
            const x = point.clientX - rect.left;
            const y = point.clientY - rect.top;
            dock.style.setProperty('--dx', x.toFixed(1) + 'px');
            dock.style.setProperty('--dy', y.toFixed(1) + 'px');
        };

        dock.addEventListener('pointerdown', (e) => {
            dock.classList.add('is-touching');
            updateGlow(e);
        }, { passive: true });
        dock.addEventListener('pointermove', (e) => {
            if (dock.classList.contains('is-touching')) updateGlow(e);
        }, { passive: true });
        window.addEventListener('pointerup', () => dock.classList.remove('is-touching'), { passive: true });
        window.addEventListener('pointercancel', () => dock.classList.remove('is-touching'), { passive: true });

        items.forEach((item) => {
            item.addEventListener('click', () => {
                spyLockUntil = Date.now() + 750;
                setActiveDock(item, true);
            });
        });

        // Scroll-spy agar pill aktif ikut mengalir mengikuti section
        const sectionPairs = items
            .map((item) => ({
                item,
                section: document.getElementById(item.getAttribute('data-section'))
            }))
            .filter((p) => p.section);

        let scrollTicking = false;
        function syncDockOnScroll() {
            scrollTicking = false;
            if (Date.now() < spyLockUntil || !sectionPairs.length) return;

            const probeY = window.scrollY + window.innerHeight * 0.36;
            let matched = sectionPairs[0].item;

            for (const pair of sectionPairs) {
                const top = pair.section.getBoundingClientRect().top + window.scrollY;
                if (top <= probeY) {
                    matched = pair.item;
                }
            }

            if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 24)) {
                matched = sectionPairs[sectionPairs.length - 1].item;
            }

            if (matched !== activeItem) {
                setActiveDock(matched, true);
            }
        }

        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                scrollTicking = true;
                requestAnimationFrame(syncDockOnScroll);
            }
        }, { passive: true });

        positionIndicator(activeItem, true);

        return {
            refresh: () => positionIndicator(activeItem, true)
        };
    }

    // ========================================
    // 4. LIGHTBOX & MODAL ULASAN + LAYOUT FIELD
    // ========================================
    function initLightboxAndModal() {
        const dialog = document.getElementById('lightbox');
        const foto = document.getElementById('lightboxFoto');
        const judul = document.getElementById('lightboxJudul');
        const items = document.querySelectorAll('.galeri-item');

        if (dialog && foto && items.length) {
            items.forEach(function (item) {
                item.addEventListener('click', function () {
                    foto.src = item.getAttribute('data-foto');
                    judul.textContent = item.getAttribute('data-judul') || '';
                    dialog.showModal();
                });
            });

            dialog.querySelector('.lightbox-tutup')?.addEventListener('click', function () {
                dialog.close();
            });

            dialog.addEventListener('click', function (e) {
                if (e.target === dialog) dialog.close();
            });
        }

        window.bukaModalUlasan = function () {
            const modal = document.getElementById('modalUlasan');
            if (modal) {
                modal.classList.add('aktif');
                document.body.style.overflow = 'hidden';
            }
        };

        window.tutupModalUlasan = function () {
            const modal = document.getElementById('modalUlasan');
            if (modal) {
                modal.classList.remove('aktif');
                document.body.style.overflow = '';
            }
        };

        const modalUlasan = document.getElementById('modalUlasan');
        if (modalUlasan) {
            modalUlasan.addEventListener('click', function (e) {
                if (e.target === modalUlasan) window.tutupModalUlasan();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modalUlasan.classList.contains('aktif')) {
                    window.tutupModalUlasan();
                }
            });
        }

        const jenisUlasan = document.getElementById('jenisUlasan');
        const fieldNamaKaryawan = document.getElementById('fieldNamaKaryawan');
        const inputNamaKaryawan = document.querySelector('[name="nama_karyawan"]');

        if (jenisUlasan && fieldNamaKaryawan) {
            const syncKaryawanField = () => {
                const tentangKaryawan = jenisUlasan.value === 'karyawan';
                fieldNamaKaryawan.classList.toggle('is-open', tentangKaryawan);
                if (inputNamaKaryawan) {
                    inputNamaKaryawan.required = tentangKaryawan;
                    if (!tentangKaryawan) {
                        inputNamaKaryawan.value = '';
                    }
                }
            };
            jenisUlasan.addEventListener('change', syncKaryawanField);
            syncKaryawanField();
        }
    }

    // ========================================
    // 5. SLIDER DRAG & NAVIGASI
    // ========================================
    function bindSliderDrag(slider) {
        if (!slider || slider.dataset.dragBound === '1') return;
        slider.dataset.dragBound = '1';

        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;
        let moved = false;

        slider.addEventListener('mousedown', (e) => {
            if (e.target.closest('a, button')) return;
            isDown = true;
            moved = false;
            startX = e.pageX - slider.getBoundingClientRect().left;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            moved = true;
            const x = e.pageX - slider.getBoundingClientRect().left;
            const walk = (x - startX) * 1.5;
            slider.scrollLeft = scrollLeft - walk;
        });

        slider.addEventListener('click', (e) => {
            if (moved) {
                e.preventDefault();
                moved = false;
            }
        });
    }

    function initSliders() {
        const galeriSlider = document.querySelector('.galeri-grid');
        if (galeriSlider) {
            bindSliderDrag(galeriSlider);
            document.querySelector('.galeri-prev')?.addEventListener('click', function () {
                galeriSlider.scrollBy({ left: -galeriSlider.clientWidth * 0.8, behavior: 'smooth' });
            });
            document.querySelector('.galeri-next')?.addEventListener('click', function () {
                galeriSlider.scrollBy({ left: galeriSlider.clientWidth * 0.8, behavior: 'smooth' });
            });
        }

        document.querySelectorAll('.kamar-slider, .ulasan-slider').forEach(bindSliderDrag);

        window.geserSlider = function (className, arah) {
            const slider = document.querySelector('.' + className);
            if (!slider) return;
            const kartu = slider.querySelector('.kartu, .ulasan-card');
            if (!kartu) return;

            const gap = parseFloat(getComputedStyle(slider).gap) || 20;
            const jarak = kartu.getBoundingClientRect().width + gap;

            slider.scrollBy({
                left: jarak * 2 * arah,
                behavior: 'smooth'
            });
        };
    }

    // ========================================
    // 6. LAYOUT ANIMATION (TABS INDICATOR, FLIP KAMAR, FAQ, FILTER)
    // ========================================
    function updateTabIndicator(immediate) {
        const tabs = document.querySelector('#kamar .tabs');
        if (!tabs) return;
        const indicator = tabs.querySelector('.tab-indicator');
        const activeTab = tabs.querySelector('.tab.aktif');
        if (!indicator || !activeTab) return;

        tabs.classList.add('has-indicator');

        if (immediate) {
            indicator.style.transition = 'none';
        }

        indicator.style.width = activeTab.offsetWidth + 'px';
        indicator.style.height = Math.max(activeTab.offsetHeight - 4, 32) + 'px';
        indicator.style.transform = `translate3d(${activeTab.offsetLeft}px, ${activeTab.offsetTop - 2}px, 0)`;
        indicator.classList.add('ready');

        if (!immediate && tabs.scrollWidth > tabs.clientWidth) {
            activeTab.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', inline: 'nearest', block: 'nearest' });
        }

        if (immediate) {
            indicator.getBoundingClientRect();
            indicator.style.transition = '';
        }
    }

    function initFaqLayoutAnimation() {
        document.querySelectorAll('#faq .faq details').forEach((details) => {
            const summary = details.querySelector('summary');
            const body = details.querySelector('.faq-body');
            if (!summary || !body) return;

            let anim = null;

            summary.addEventListener('click', (e) => {
                if (prefersReducedMotion || typeof details.animate !== 'function') return;
                e.preventDefault();

                if (anim) {
                    anim.cancel();
                }

                const isClosing = details.open;
                const startHeight = details.offsetHeight;

                if (isClosing) {
                    const endHeight = summary.offsetHeight + 8;
                    details.style.overflow = 'hidden';
                    anim = details.animate(
                        [{ height: startHeight + 'px' }, { height: endHeight + 'px' }],
                        { duration: 360, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                    );
                    anim.onfinish = () => {
                        details.open = false;
                        details.style.height = '';
                        details.style.overflow = '';
                        anim = null;
                    };
                } else {
                    details.style.height = startHeight + 'px';
                    details.style.overflow = 'hidden';
                    details.open = true;
                    const endHeight = details.scrollHeight;

                    anim = details.animate(
                        [{ height: startHeight + 'px' }, { height: endHeight + 'px' }],
                        { duration: 400, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                    );
                    anim.onfinish = () => {
                        details.style.height = '';
                        details.style.overflow = '';
                        anim = null;
                    };
                }
            });
        });
    }

    function initFilterPanelBehavior() {
        const filterDetails = document.querySelector('details.filter');
        if (!filterDetails) return;

        document.addEventListener('click', (e) => {
            if (filterDetails.open && !filterDetails.contains(e.target)) {
                filterDetails.open = false;
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && filterDetails.open) {
                filterDetails.open = false;
            }
        });
    }

    function initKamarLayoutTransition() {
        const kamarSection = document.getElementById('kamar');
        const cariForm = document.querySelector('form.cari');
        if (!kamarSection) return;

        let activeController = null;

        async function transitionKamarView(url, options = {}) {
            const { pushHistory = true, scrollToSection = false } = options;

            if (activeController) activeController.abort();
            activeController = new AbortController();

            const stage = document.getElementById('kamarStage');
            const metaEl = kamarSection.querySelector('.meta');
            const tabsEl = kamarSection.querySelector('.tabs');
            if (!stage || !metaEl || !tabsEl) {
                window.location.href = url;
                return;
            }

            metaEl.classList.add('is-updating');

            try {
                const res = await fetch(url, {
                    signal: activeController.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextTabs = doc.querySelector('#kamar .tabs');
                const nextMeta = doc.querySelector('#kamar .meta');
                const nextStage = doc.getElementById('kamarStage');

                if (!nextTabs || !nextMeta || !nextStage) {
                    window.location.href = url;
                    return;
                }

                // 1. FIRST: Rekam tinggi stage & posisi kartu yang sudah ada
                const firstStageHeight = stage.getBoundingClientRect().height;
                const oldSlider = stage.querySelector('.kamar-slider');
                const firstRects = new Map();
                if (oldSlider) {
                    oldSlider.querySelectorAll('.kartu[data-kamar-key]').forEach((card) => {
                        firstRects.set(card.dataset.kamarKey, {
                            rect: card.getBoundingClientRect(),
                            node: card
                        });
                    });
                }

                // Sync tabs active state + morph tab-indicator
                const nextTabsLinks = Array.from(nextTabs.querySelectorAll('.tab'));
                const curTabsLinks = Array.from(tabsEl.querySelectorAll('.tab'));
                if (nextTabsLinks.length === curTabsLinks.length) {
                    curTabsLinks.forEach((tab, idx) => {
                        tab.className = nextTabsLinks[idx].className;
                        tab.href = nextTabsLinks[idx].href;
                    });
                }
                updateTabIndicator(false);

                // Sync meta text
                metaEl.innerHTML = nextMeta.innerHTML;
                metaEl.classList.remove('is-updating');

                // Kunci tinggi awal stage untuk layout height animation
                stage.style.height = firstStageHeight + 'px';
                stage.classList.add('is-animating-height');

                const newSlider = nextStage.querySelector('.kamar-slider');

                if (oldSlider && newSlider && !prefersReducedMotion) {
                    const newCards = Array.from(newSlider.querySelectorAll('.kartu[data-kamar-key]'));
                    const fragment = document.createDocumentFragment();
                    const survivingMoves = [];
                    const enteringCards = [];

                    newCards.forEach((freshCard) => {
                        const key = freshCard.dataset.kamarKey;
                        const prev = firstRects.get(key);
                        if (prev) {
                            const node = prev.node;
                            node.classList.add('is-visible', 'is-settled');
                            fragment.appendChild(node);
                            survivingMoves.push({ node, firstRect: prev.rect });
                        } else {
                            freshCard.classList.add('is-flip-enter');
                            freshCard.classList.remove('lazy-reveal');
                            fragment.appendChild(freshCard);
                            enteringCards.push(freshCard);
                        }
                    });

                    oldSlider.innerHTML = '';
                    oldSlider.appendChild(fragment);
                    oldSlider.dataset.sliderInView = '1';

                    // 2. LAST: ukur posisi baru
                    const lastStageHeight = stage.scrollHeight;

                    // 3. INVERT surviving cards
                    survivingMoves.forEach(({ node, firstRect }) => {
                        const lastRect = node.getBoundingClientRect();
                        const dx = firstRect.left - lastRect.left;
                        const dy = firstRect.top - lastRect.top;
                        if (Math.abs(dx) > 1 || Math.abs(dy) > 1) {
                            node.style.transition = 'none';
                            node.style.transform = `translate3d(${dx}px, ${dy}px, 0)`;
                        }
                    });

                    // 4. PLAY FLIP & 40ms stagger untuk kartu baru
                    requestAnimationFrame(() => {
                        stage.style.height = lastStageHeight + 'px';

                        survivingMoves.forEach(({ node }) => {
                            if (node.style.transform) {
                                node.style.transition = 'transform .48s cubic-bezier(0.22, 1, 0.36, 1)';
                                node.style.transform = 'translate3d(0, 0, 0)';
                                window.setTimeout(() => {
                                    node.style.transition = '';
                                    node.style.transform = '';
                                }, 500);
                            }
                        });

                        enteringCards.forEach((card, idx) => {
                            const delay = idx * STAGGER_MS;
                            card.style.transition =
                                `opacity .55s cubic-bezier(0.22, 1, 0.36, 1) ${delay}ms, ` +
                                `transform .55s cubic-bezier(0.22, 1, 0.36, 1) ${delay}ms`;
                            loadLazyMedia(card);
                            card.classList.remove('is-flip-enter');
                            card.classList.add('is-visible');
                            window.setTimeout(() => {
                                card.classList.add('is-settled');
                                card.style.transition = '';
                            }, delay + 580);
                        });
                    });

                    window.setTimeout(() => {
                        stage.style.height = '';
                        stage.classList.remove('is-animating-height');
                    }, 500);
                } else {
                    // Replace stage cleanly (e.g. empty <-> populated)
                    stage.innerHTML = nextStage.innerHTML;
                    const updatedSlider = stage.querySelector('.kamar-slider');
                    if (updatedSlider) {
                        updatedSlider.dataset.sliderInView = '1';
                        bindSliderDrag(updatedSlider);
                    }
                    const lastStageHeight = stage.scrollHeight;
                    requestAnimationFrame(() => {
                        stage.style.height = lastStageHeight + 'px';
                    });
                    window.setTimeout(() => {
                        stage.style.height = '';
                        stage.classList.remove('is-animating-height');
                    }, 500);

                    registerLazyElements();
                }

                if (pushHistory) {
                    history.pushState({ kamarUrl: url }, '', url);
                }

                if (scrollToSection) {
                    kamarSection.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
                }
            } catch (err) {
                if (err.name === 'AbortError') return;
                window.location.href = url;
            }
        }

        // Intercept klik tab harga & link status di meta
        kamarSection.addEventListener('click', function (e) {
            const link = e.target.closest('.tabs a.tab, .meta a');
            if (!link) return;
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

            e.preventDefault();
            transitionKamarView(link.href, { pushHistory: true, scrollToSection: false });
        });

        // Intercept form cari di hero
        if (cariForm) {
            cariForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const filterDetails = cariForm.querySelector('details.filter');
                if (filterDetails) filterDetails.open = false;

                const params = new URLSearchParams(new FormData(cariForm));
                const base = cariForm.getAttribute('action').split('#')[0];
                const url = base + '?' + params.toString() + '#kamar';
                transitionKamarView(url, { pushHistory: true, scrollToSection: true });
            });
        }

        window.addEventListener('popstate', function () {
            transitionKamarView(window.location.href, { pushHistory: false, scrollToSection: false });
        });
    }

    function initThemeToggle() {
        const btn = document.getElementById('themeToggle');
        if (!btn) return;
        const root = document.documentElement;

        function syncMeta() {
            const isLight = root.getAttribute('data-theme') === 'light';
            btn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
            btn.setAttribute('aria-label', isLight ? 'Ganti ke mode gelap' : 'Ganti ke mode terang');
            btn.setAttribute('title', isLight ? 'Mode Gelap' : 'Mode Terang');
        }

        syncMeta();

        btn.addEventListener('click', function () {
            const nextLight = root.getAttribute('data-theme') !== 'light';
            root.classList.add('theme-transitioning');

            if (nextLight) {
                root.setAttribute('data-theme', 'light');
                root.style.colorScheme = 'light';
                try { localStorage.setItem('koskita-theme', 'light'); } catch (e) {}
            } else {
                root.removeAttribute('data-theme');
                root.style.colorScheme = 'dark';
                try { localStorage.setItem('koskita-theme', 'dark'); } catch (e) {}
            }

            syncMeta();
            window.setTimeout(() => root.classList.remove('theme-transitioning'), 400);
        });
    }

    // ========================================
    // INISIALISASI SAAT DOM SIAP
    // ========================================
    document.addEventListener('DOMContentLoaded', function () {
        initThemeToggle();
        initButtonMorph();
        const dockApi = initBottomDock();
        initLightboxAndModal();
        initSliders();
        initFilterPanelBehavior();
        initFaqLayoutAnimation();
        initKamarLayoutTransition();
        registerLazyElements();
        updateTabIndicator(true);

        let resizeTimer = null;
        window.addEventListener('resize', function () {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                updateTabIndicator(false);
                dockApi?.refresh();
            }, 90);
        }, { passive: true });
    });
})();
