/* ==========================================================================
   AUTOLUX — MODULE TIỆN ÍCH GIAO DIỆN CƠ BẢN (v5)
   Cung cấp thông báo Toast, thanh tiến trình chuyển trang, gạch chân menu,
   tô màu thanh trượt dự toán và đếm số liệu thống kê gọn nhẹ.
   ========================================================================== */
(function () {
    'use strict';

    // Kiểm tra người dùng có bật chế độ giảm chuyển động trên hệ điều hành không
    const prefersReducedMotion = Boolean(
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );

    // ----------------------------------------------------------------------
    // 1. Hàm hiển thị thông báo nổi dùng chung toàn trang (window.autoluxToast)
    // ----------------------------------------------------------------------
    window.autoluxToast = function (message, type = 'info') {
        try {
            let container = document.getElementById('autoluxToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'autoluxToastContainer';
                document.body.appendChild(container);
            }

            const iconMap = {
                success: '<i class="fa-solid fa-circle-check text-emerald-400 text-base"></i>',
                error: '<i class="fa-solid fa-triangle-exclamation text-rose-400 text-base"></i>',
                warning: '<i class="fa-solid fa-circle-exclamation text-amber-400 text-base"></i>',
                info: '<i class="fa-solid fa-circle-info text-amber-400 text-base"></i>',
            };

            const toast = document.createElement('div');
            toast.className = 'autolux-toast';
            toast.setAttribute('role', 'status');

            const iconWrap = document.createElement('span');
            iconWrap.className = 'shrink-0';
            iconWrap.innerHTML = iconMap[type] || iconMap.info;

            const textWrap = document.createElement('span');
            textWrap.className = 'flex-1 font-medium';
            textWrap.textContent = String(message || '');

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'shrink-0 opacity-60 hover:opacity-100 transition-opacity ml-1';
            closeBtn.setAttribute('aria-label', 'Đóng thông báo');
            closeBtn.innerHTML = '<i class="fa-solid fa-xmark text-xs"></i>';

            toast.appendChild(iconWrap);
            toast.appendChild(textWrap);
            toast.appendChild(closeBtn);
            container.appendChild(toast);

            requestAnimationFrame(() => toast.classList.add('is-visible'));

            const dismiss = () => {
                toast.classList.remove('is-visible');
                toast.classList.add('is-leaving');
                setTimeout(() => toast.remove(), 220);
            };

            closeBtn.addEventListener('click', dismiss);
            setTimeout(dismiss, 3800);
        } catch (err) {
            console.warn('Thông báo dự phòng:', err);
        }
    };

    // ----------------------------------------------------------------------
    // 2. Hàm dự phòng thêm xe so sánh (chỉ chạy nếu autolux-ajax.js chưa nạp)
    // ----------------------------------------------------------------------
    if (typeof window.addToCompare !== 'function') {
        window.addToCompare = async function (vehicleId) {
            const endpointMeta = document.querySelector('meta[name="compare-add-url"]');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const endpoint = endpointMeta ? endpointMeta.content : '/comparison/add';
            const csrfToken = csrfMeta ? csrfMeta.content : '';

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ vehicle_id: vehicleId }),
                });
                const data = await res.json();

                if (window.autoluxToast) {
                    window.autoluxToast(data.message, data.success ? 'success' : 'error');
                }
                const badge = document.getElementById('navCompareCount');
                const nextCount = data.comparison_count ?? data.count;
                if (data.success && badge && nextCount !== undefined) {
                    badge.textContent = String(nextCount);
                    badge.classList.toggle('hidden', Number(nextCount) <= 0);
                }
            } catch (err) {
                console.error(err);
                if (window.autoluxToast) {
                    window.autoluxToast('Không thể thêm xe vào so sánh lúc này.', 'error');
                }
            }
        };
    }

    // ----------------------------------------------------------------------
    // 3. Thanh tiến trình mỏng ở đầu trang khi chuyển liên kết nội bộ
    // ----------------------------------------------------------------------
    function initProgressBar() {
        const bar = document.getElementById('autoluxProgressBar');
        if (!bar) return;

        let progressTimer = null;

        function startProgress() {
            clearTimeout(progressTimer);
            bar.classList.add('is-active');
            bar.style.width = '32%';
            progressTimer = setTimeout(() => {
                bar.style.width = '82%';
            }, 150);
        }

        function finishProgress() {
            clearTimeout(progressTimer);
            bar.style.width = '100%';
            setTimeout(() => {
                bar.classList.remove('is-active');
                setTimeout(() => {
                    bar.style.width = '0%';
                }, 200);
            }, 150);
        }

        document.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            const link = event.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href') || '';
            if (
                href.startsWith('#') ||
                href.startsWith('javascript:') ||
                href.startsWith('mailto:') ||
                href.startsWith('tel:') ||
                link.target === '_blank' ||
                link.hasAttribute('download') ||
                link.hasAttribute('data-showroom-city-filter')
            ) {
                return;
            }

            try {
                const url = new URL(link.href, window.location.href);
                if (url.origin === window.location.origin && url.href !== window.location.href) {
                    startProgress();
                }
            } catch (_) {
                // Bỏ qua liên kết không hợp lệ
            }
        });

        window.addEventListener('pageshow', finishProgress);
    }

    // ----------------------------------------------------------------------
    // 4. Đổ bóng nhẹ cho thanh Header khi cuộn trang xuống
    // ----------------------------------------------------------------------
    function initHeaderScroll() {
        const header = document.querySelector('header.lux-header');
        if (!header) return;

        let ticking = false;
        function updateHeader() {
            header.classList.toggle('is-scrolled', window.scrollY > 18);
            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateHeader);
            }
        }, { passive: true });

        updateHeader();
    }

    // ----------------------------------------------------------------------
    // 5. Hiệu ứng hiện khối nhẹ khi cuộn trang bằng IntersectionObserver
    // ----------------------------------------------------------------------
    function initScrollReveal() {
        const revealTargets = Array.from(document.querySelectorAll('.hero-reveal, [data-reveal], [data-reveal-item]'));
        if (!revealTargets.length) return;

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealTargets.forEach((el) => el.classList.add('reveal-visible'));
            return;
        }

        revealTargets.forEach((el) => el.classList.add('reveal-ready'));

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -16px 0px' });

        revealTargets.forEach((el) => observer.observe(el));
    }

    // ----------------------------------------------------------------------
    // 6. Thanh gạch chân theo mục menu đang chọn trên desktop
    // ----------------------------------------------------------------------
    function initSlidingNavIndicator() {
        const nav = document.querySelector('header nav.autolux-nav');
        if (!nav) return;

        const indicator = nav.querySelector('.nav-pill-indicator');
        const links = Array.from(nav.querySelectorAll('a'));
        if (!indicator || !links.length) return;

        const activeLink = links.find(
            (a) => a.classList.contains('is-active') || a.classList.contains('text-amber-400')
        ) || null;

        function moveTo(target) {
            if (!target) {
                indicator.style.opacity = '0';
                return;
            }
            const navRect = nav.getBoundingClientRect();
            const linkRect = target.getBoundingClientRect();
            const left = linkRect.left - navRect.left;
            indicator.style.width = `${linkRect.width}px`;
            indicator.style.transform = `translateX(${left}px)`;
            indicator.style.opacity = '1';
        }

        if (activeLink) {
            requestAnimationFrame(() => moveTo(activeLink));
        }

        links.forEach((link) => {
            link.addEventListener('mouseenter', () => moveTo(link));
            link.addEventListener('focus', () => moveTo(link));
        });

        nav.addEventListener('mouseleave', () => moveTo(activeLink));
        window.addEventListener('resize', () => {
            if (activeLink) moveTo(activeLink);
        });
    }

    // ----------------------------------------------------------------------
    // 7. Tô màu phần đã kéo cho thanh trượt dự toán trả góp (.lux-range)
    // ----------------------------------------------------------------------
    function initLuxRanges() {
        const ranges = document.querySelectorAll('.lux-range');
        if (!ranges.length) return;

        function paintTrack(input) {
            const min = parseFloat(input.min || '0');
            const max = parseFloat(input.max || '100');
            const val = parseFloat(input.value || '0');
            const pct = max > min ? Math.max(0, Math.min(100, ((val - min) / (max - min)) * 100)) : 0;
            const isLight = document.documentElement.classList.contains('light');
            const restColor = isLight ? '#CBD5E1' : '#334155';
            input.style.background = `linear-gradient(90deg, #F59E0B 0%, #F59E0B ${pct}%, ${restColor} ${pct}%, ${restColor} 100%)`;
        }

        ranges.forEach((input) => {
            paintTrack(input);
            input.addEventListener('input', () => paintTrack(input));
        });

        window.addEventListener('autolux:themechange', () => {
            ranges.forEach(paintTrack);
        });
    }

    // ----------------------------------------------------------------------
    // 8. Hiển thị số liệu thống kê rõ ràng theo định dạng tiền tệ/số Việt Nam
    // ----------------------------------------------------------------------
    function initCounters() {
        const counters = document.querySelectorAll('[data-count-to]');
        if (!counters.length) return;

        const formatNumber = (val, decimals) => {
            if (decimals > 0) {
                return val.toLocaleString('vi-VN', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
            }
            return Math.round(val).toLocaleString('vi-VN');
        };

        counters.forEach((el) => {
            const target = parseFloat(el.dataset.countTo || '0');
            const suffix = el.dataset.countSuffix || '';
            const decimals = parseInt(el.dataset.countDecimals || '0', 10);
            if (!isNaN(target)) {
                el.textContent = formatNumber(target, decimals) + suffix;
            }
        });
    }

    // ----------------------------------------------------------------------
    // 9. Hiệu ứng xoay nhẹ biểu tượng Sáng / Tối khi bấm chuyển đổi
    // ----------------------------------------------------------------------
    function initThemePolish() {
        window.addEventListener('autolux:themechange', () => {
            const icons = document.querySelectorAll('#themeIcon, .theme-icon-indicator');
            icons.forEach((icon) => {
                icon.classList.remove('theme-spin');
                void icon.offsetWidth;
                icon.classList.add('theme-spin');
            });
        });
    }

    // ----------------------------------------------------------------------
    // 10. Khởi tạo các module cơ bản khi DOM sẵn sàng
    //     (Đã loại bỏ hiệu ứng hạt sáng canvas, lóa theo chuột và nghiêng 3D)
    // ----------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        const modules = [
            initProgressBar,
            initHeaderScroll,
            initScrollReveal,
            initSlidingNavIndicator,
            initLuxRanges,
            initCounters,
            initThemePolish,
        ];
        modules.forEach((fn) => {
            try {
                fn();
            } catch (err) {
                console.warn('Cảnh báo module tiện ích AutoLux:', err);
            }
        });
    });
})();
