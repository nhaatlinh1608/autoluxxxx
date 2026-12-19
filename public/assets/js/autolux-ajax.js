/* ==========================================================================
   AUTOLUX — MODULE TƯƠNG TÁC JQUERY & AJAX (v5)
   Chức năng chính:
   1. Tìm kiếm nhanh xe theo thời gian thực trên thanh điều hướng (AJAX Debounce)
   2. Thêm / bỏ xe yêu thích không cần tải lại trang (AJAX Favorite Toggle)
   3. Thêm xe vào danh sách so sánh & cập nhật huy hiệu trực tiếp (AJAX Compare)
   4. Gửi biểu mẫu tư vấn / liên hệ kèm kiểm tra hợp lệ phía client (AJAX Form)
   5. Lọc danh sách Showroom theo thành phố bằng AJAX (có fallback link gốc)
   6. Chuyển tab danh mục xe trên trang chủ bằng jQuery (Tất cả / Mới về / Nổi bật)
   ========================================================================== */
(function (window, document) {
    'use strict';

    // Hàm hỗ trợ escape HTML nhằm ngăn chặn lỗi XSS khi đổ dữ liệu JSON ra giao diện
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Lấy mã CSRF Token từ thẻ meta trong <head> để gửi kèm mọi request POST/PUT
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') || '' : '';
    }

    // Hàm cập nhật số lượng trên huy hiệu điều hướng (So sánh / Yêu thích)
    function updateHeaderBadge(badgeSelector, count) {
        if (!window.jQuery) return;
        const $badge = window.jQuery(badgeSelector);
        if (!$badge.length) return;

        const numeric = Math.max(0, parseInt(count, 10) || 0);
        $badge.text(numeric);
        if (numeric > 0) {
            $badge.removeClass('hidden is-empty');
        } else {
            $badge.addClass('hidden is-empty');
        }
    }

    // Hiển thị thông báo nổi dùng chung (ưu tiên autoluxToast nếu đã sẵn sàng)
    function notify(message, type) {
        if (typeof window.autoluxToast === 'function') {
            window.autoluxToast(message, type || 'info');
        }
    }

    // ----------------------------------------------------------------------
    // 1. AJAX Thêm xe vào danh sách so sánh (không tải lại toàn bộ trang)
    // ----------------------------------------------------------------------
    window.addToCompare = function (vehicleId) {
        const endpointMeta = document.querySelector('meta[name="compare-add-url"]');
        const endpoint = endpointMeta ? endpointMeta.content : '/comparison/add';
        const csrfToken = getCsrfToken();

        if (!window.jQuery) {
            // Dự phòng thuần Fetch nếu jQuery chưa kịp tải
            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ vehicle_id: vehicleId }),
            })
                .then((res) => res.json())
                .then((data) => {
                    notify(data.message || 'Đã cập nhật danh sách so sánh.', data.success ? 'success' : 'error');
                    if (data.success && (data.comparison_count !== undefined || data.count !== undefined)) {
                        updateHeaderBadge('#navCompareCount', data.comparison_count ?? data.count);
                    }
                })
                .catch(() => notify('Không thể thêm xe vào so sánh lúc này.', 'error'));
            return;
        }

        window.jQuery.ajax({
            url: endpoint,
            method: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            data: { vehicle_id: vehicleId },
            success: function (data) {
                notify(data.message || 'Đã thêm xe vào danh sách so sánh.', data.success ? 'success' : 'error');
                if (data.success) {
                    const total = data.comparison_count !== undefined ? data.comparison_count : data.count;
                    if (total !== undefined) {
                        updateHeaderBadge('#navCompareCount', total);
                    }
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Không thể thêm xe vào so sánh lúc này.';
                notify(msg, 'error');
            },
        });
    };

    // Khởi tạo toàn bộ module jQuery khi tài liệu DOM đã sẵn sàng
    function bootAutoLuxAjax() {
        if (!window.jQuery) return;
        const $ = window.jQuery;

        // Thiết lập mặc định CSRF Token cho toàn bộ yêu cầu $.ajax của jQuery
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        // ------------------------------------------------------------------
        // 2. Tìm kiếm nhanh bằng AJAX trên thanh điều hướng (.lux-search-input)
        // ------------------------------------------------------------------
        (function initLiveQuickSearch() {
            const $wrap = $('.lux-search-wrap');
            const $input = $wrap.find('.lux-search-input');
            const $dropdown = $('#luxSearchDropdown');
            if (!$input.length || !$dropdown.length) return;

            const searchUrl = $input.data('search-url') || '/vehicles/quick-search';
            let debounceTimer = null;
            let activeRequest = null;

            function closeDropdown() {
                $dropdown.addClass('hidden').empty();
            }

            function renderLoading() {
                $dropdown
                    .removeClass('hidden')
                    .html(
                        '<div class="p-4 text-center text-xs text-zinc-400">' +
                            '<i class="fa-solid fa-spinner fa-spin text-amber-400 mr-2"></i>' +
                            'Đang tìm kiếm xe phù hợp...' +
                        '</div>'
                    );
            }

            function renderResults(items, keyword) {
                if (!Array.isArray(items) || items.length === 0) {
                    $dropdown
                        .removeClass('hidden')
                        .html(
                            '<div class="p-4 text-center text-xs text-zinc-400 space-y-1">' +
                                '<i class="fa-solid fa-magnifying-glass text-amber-400 text-base mb-1 block"></i>' +
                                '<p>Không tìm thấy mẫu xe khớp với <strong class="text-white">"' + escapeHtml(keyword) + '"</strong></p>' +
                            '</div>'
                        );
                    return;
                }

                const htmlRows = items.map(function (item) {
                    const thumb = escapeHtml(item.thumb || item.thumbnail_url || item.image_url || '');
                    const title = escapeHtml(item.title || 'Mẫu xe AutoLux');
                    const price = escapeHtml(item.price || '');
                    const showroom = escapeHtml(item.showroom || item.showroom_name || '');
                    const url = escapeHtml(item.url || ('/vehicles/' + encodeURIComponent(item.id || '')));

                    return (
                        '<a href="' + url + '" class="lux-search-item group">' +
                            '<img src="' + thumb + '" alt="' + title + '" class="w-14 h-10 rounded-lg object-cover flex-shrink-0 border border-white/10">' +
                            '<div class="min-w-0 flex-1">' +
                                '<p class="text-xs font-bold text-white truncate group-hover:text-amber-400 transition-colors">' + title + '</p>' +
                                '<div class="flex items-center justify-between gap-2 mt-0.5">' +
                                    '<span class="text-[11px] font-extrabold text-amber-400 lux-tabular">' + price + '</span>' +
                                    (showroom ? '<span class="text-[10px] text-zinc-400 truncate">' + showroom + '</span>' : '') +
                                '</div>' +
                            '</div>' +
                            '<i class="fa-solid fa-chevron-right text-[10px] text-zinc-500 group-hover:text-amber-400"></i>' +
                        '</a>'
                    );
                });

                const fullSearchHref = '/vehicles?keyword=' + encodeURIComponent(keyword);
                const footerHtml =
                    '<div class="border-t border-white/10 mt-1 pt-2 px-2 pb-1 flex items-center justify-between text-[11px]">' +
                        '<span class="text-zinc-400">Hiển thị ' + items.length + ' kết quả gợi ý</span>' +
                        '<a href="' + fullSearchHref + '" class="font-bold text-amber-400 hover:underline">Xem tất cả →</a>' +
                    '</div>';

                $dropdown.removeClass('hidden').html(htmlRows.join('') + footerHtml);
            }

            // Lắng nghe gõ phím có trì hoãn 220ms (debounce) để tối ưu số lượng request
            $input.on('input', function () {
                const keyword = $.trim($(this).val());
                clearTimeout(debounceTimer);

                if (keyword.length < 1) {
                    if (activeRequest && activeRequest.readyState !== 4) activeRequest.abort();
                    closeDropdown();
                    return;
                }

                debounceTimer = setTimeout(function () {
                    if (activeRequest && activeRequest.readyState !== 4) activeRequest.abort();
                    renderLoading();

                    activeRequest = $.ajax({
                        url: searchUrl,
                        method: 'GET',
                        dataType: 'json',
                        data: { q: keyword },
                        success: function (data) {
                            renderResults(data, keyword);
                        },
                        error: function (xhr, status) {
                            if (status === 'abort') return;
                            $dropdown
                                .removeClass('hidden')
                                .html('<div class="p-3 text-center text-xs text-rose-400">Không thể tải gợi ý lúc này.</div>');
                        },
                    });
                }, 220);
            });

            // Đóng khung gợi ý khi bấm ra ngoài hoặc nhấn phím ESC
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.lux-search-wrap').length) {
                    closeDropdown();
                }
            });

            $(document).on('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeDropdown();
                }
            });
        })();

        // ------------------------------------------------------------------
        // 3. AJAX Yêu thích xe (form[data-ajax-favorite] & [data-ajax-favorite-btn])
        // ------------------------------------------------------------------
        (function initAjaxFavorite() {
            function submitFavorite(url, vehicleId, $triggerBtn) {
                if (!vehicleId) return;
                $triggerBtn.prop('disabled', true);

                $.ajax({
                    url: url || '/favorites/toggle',
                    method: 'POST',
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                    data: { vehicle_id: vehicleId },
                    success: function (res) {
                        const isFav = typeof res.favorited === 'boolean' ? res.favorited : Boolean(res.isFavorited);
                        const total = res.favorites_count !== undefined ? res.favorites_count : res.totalFavorites;

                        // Cập nhật trạng thái icon trái tim ngay lập tức
                        const $icon = $triggerBtn.find('i.fa-heart');
                        if ($icon.length) {
                            $icon.toggleClass('fa-solid', isFav).toggleClass('fa-regular', !isFav);
                        }
                        $triggerBtn
                            .toggleClass('text-rose-500', isFav)
                            .toggleClass('is-favorited', isFav)
                            .toggleClass('text-zinc-300', !isFav)
                            .attr('aria-pressed', isFav ? 'true' : 'false');

                        const $label = $triggerBtn.find('[data-favorite-label]');
                        if ($label.length) {
                            $label.text(isFav ? 'Đã Yêu Thích' : 'Lưu Yêu Thích');
                        }

                        if (total !== undefined) {
                            updateHeaderBadge('#navFavCount', total);
                        }
                        notify(res.message || (isFav ? 'Đã thêm vào danh sách yêu thích!' : 'Đã bỏ khỏi yêu thích.'), 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 401 || xhr.status === 419) {
                            notify('Vui lòng đăng nhập để lưu mẫu xe yêu thích.', 'warning');
                            setTimeout(function () {
                                window.location.href = '/login';
                            }, 650);
                            return;
                        }
                        notify('Không thể cập nhật trạng thái yêu thích lúc này.', 'error');
                    },
                    complete: function () {
                        $triggerBtn.prop('disabled', false);
                    },
                });
            }

            // Bắt sự kiện submit trên các form yêu thích có gắn thuộc tính data-ajax-favorite
            $(document).on('submit', 'form[data-ajax-favorite]', function (e) {
                e.preventDefault();
                const $form = $(this);
                const vehicleId = $form.find('input[name="vehicle_id"]').val();
                const $btn = $form.find('button[type="submit"]').first();
                submitFavorite($form.attr('action'), vehicleId, $btn);
            });

            // Hỗ trợ thêm nút bấm trực tiếp có gắn [data-ajax-favorite-btn]
            $(document).on('click', '[data-ajax-favorite-btn]', function (e) {
                e.preventDefault();
                const $btn = $(this);
                submitFavorite($btn.data('url') || '/favorites/toggle', $btn.data('vehicle-id'), $btn);
            });
        })();

        // ------------------------------------------------------------------
        // 4. AJAX Gửi biểu mẫu Tư vấn & Liên hệ (form[data-ajax-consultation])
        // ------------------------------------------------------------------
        (function initAjaxConsultationForm() {
            $(document).on('submit', 'form[data-ajax-consultation]', function (e) {
                e.preventDefault();
                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]').first();
                let $feedback = $form.find('.lux-inline-feedback').first();

                if (!$feedback.length) {
                    $feedback = $('<div class="lux-inline-feedback hidden" role="status"></div>');
                    $form.prepend($feedback);
                }

                // Xóa trạng thái lỗi cũ trước khi kiểm tra hợp lệ phía client
                $feedback.addClass('hidden').removeClass('is-success is-error').empty();

                const fullName = $.trim($form.find('[name="full_name"]').val() || '');
                const phone = $.trim($form.find('[name="phone"]').val() || '');
                const phoneDigits = phone.replace(/[\s.\-()]/g, '');

                if (fullName.length < 2) {
                    $feedback
                        .removeClass('hidden')
                        .addClass('is-error')
                        .html('<i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>Vui lòng nhập họ và tên của bạn (tối thiểu 2 ký tự).</span>');
                    notify('Vui lòng nhập họ và tên hợp lệ.', 'warning');
                    return;
                }

                if (!/^\+?\d{9,15}$/.test(phoneDigits)) {
                    $feedback
                        .removeClass('hidden')
                        .addClass('is-error')
                        .html('<i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>Số điện thoại chưa hợp lệ (vui lòng nhập 9–15 chữ số).</span>');
                    notify('Số điện thoại liên hệ chưa hợp lệ.', 'warning');
                    return;
                }

                // Lưu nhãn nút gốc để khôi phục sau khi AJAX hoàn tất
                const originalHtml = $submitBtn.html();
                $submitBtn
                    .prop('disabled', true)
                    .html('<i class="fa-solid fa-spinner fa-spin mr-2"></i><span>Đang gửi yêu cầu...</span>');

                // Chuẩn bị dữ liệu form (tự bổ sung preferred_contact nếu biểu mẫu liên hệ không có trường chọn)
                let payload = $form.serialize();
                if (!$form.find('[name="preferred_contact"]').length) {
                    payload += (payload ? '&' : '') + 'preferred_contact=PHONE';
                }

                $.ajax({
                    url: $form.attr('action') || '/consultation',
                    method: ($form.attr('method') || 'POST').toUpperCase(),
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                    data: payload,
                    success: function (res) {
                        const msg = res.message || 'Yêu cầu tư vấn của bạn đã được ghi nhận thành công!';
                        const codeHtml = res.code
                            ? ' <strong class="font-mono text-amber-300">(' + escapeHtml(res.code) + ')</strong>'
                            : '';

                        $feedback
                            .removeClass('hidden is-error')
                            .addClass('is-success')
                            .html(
                                '<i class="fa-solid fa-circle-check mt-0.5"></i>' +
                                '<div><p class="font-semibold">' + escapeHtml(msg) + codeHtml + '</p></div>'
                            );

                        notify(msg, 'success');
                        $form[0].reset();
                    },
                    error: function (xhr) {
                        let errorHtml = 'Không thể gửi yêu cầu tư vấn lúc này. Vui lòng thử lại sau.';
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const listItems = [];
                            $.each(xhr.responseJSON.errors, function (_, messages) {
                                if (Array.isArray(messages) && messages.length) {
                                    listItems.push('<li>' + escapeHtml(messages[0]) + '</li>');
                                }
                            });
                            if (listItems.length) {
                                errorHtml = '<ul class="list-disc list-inside space-y-1">' + listItems.join('') + '</ul>';
                            }
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorHtml = escapeHtml(xhr.responseJSON.message);
                        }

                        $feedback
                            .removeClass('hidden is-success')
                            .addClass('is-error')
                            .html('<i class="fa-solid fa-triangle-exclamation mt-0.5"></i><div>' + errorHtml + '</div>');
                        notify('Vui lòng kiểm tra lại thông tin biểu mẫu.', 'error');
                    },
                    complete: function () {
                        $submitBtn.prop('disabled', false).html(originalHtml);
                    },
                });
            });
        })();

        // ------------------------------------------------------------------
        // 5. AJAX Lọc danh sách Showroom theo thành phố ([data-showroom-city-filter])
        // ------------------------------------------------------------------
        (function initShowroomCityFilter() {
            const $grid = $('#showroomGrid');
            if (!$grid.length) return;

            function buildShowroomCard(sr) {
                const name = escapeHtml(sr.name || 'Chi nhánh Showroom AutoLux');
                const code = escapeHtml(sr.code || 'SHOWROOM');
                const city = escapeHtml(sr.city || '');
                const address = escapeHtml(sr.address || '');
                const phone = escapeHtml(sr.phone || '');
                const email = escapeHtml(sr.email || 'contact@autolux.vn');
                const hours = escapeHtml(
                    sr.opening_hours ||
                    ((sr.opening_time && sr.closing_time) ? (sr.opening_time + ' – ' + sr.closing_time) : '08:00 – 21:00 hàng ngày')
                );
                const img = escapeHtml(sr.image_url || '/uploads/showrooms/showroom-hcm.jpg');
                const count = parseInt(sr.vehicles_count, 10) || 0;
                const vehiclesUrl = escapeHtml(sr.vehicles_link || ('/vehicles?showroom_id=' + encodeURIComponent(sr.id || '')));
                const testDriveUrl = escapeHtml(sr.test_drive_link || '/test-drive');

                return (
                    '<article class="lux-glass rounded-2xl overflow-hidden flex flex-col">' +
                        '<div class="lux-stage-frame h-56 relative overflow-hidden">' +
                            '<img src="' + img + '" alt="' + name + '" class="w-full h-full object-cover">' +
                            '<div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/70 to-transparent"></div>' +
                            '<div class="absolute top-3 left-3 flex flex-wrap gap-1.5">' +
                                '<span class="lux-badge-gold">' + code + '</span>' +
                                (city ? '<span class="lux-badge-platinum"><i class="fa-solid fa-city text-[9px]"></i> ' + city + '</span>' : '') +
                            '</div>' +
                            '<div class="absolute bottom-3 right-3">' +
                                '<span class="lux-badge-emerald lux-tabular"><i class="fa-solid fa-car-side text-[10px]"></i> ' + count + ' xe sẵn có</span>' +
                            '</div>' +
                        '</div>' +
                        '<div class="p-6 flex-1 flex flex-col justify-between space-y-5">' +
                            '<div class="space-y-3">' +
                                '<h3 class="text-lg font-extrabold font-heading text-white">' + name + '</h3>' +
                                '<div class="space-y-2 text-xs text-zinc-400">' +
                                    '<p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-amber-400 mt-0.5 w-4"></i><span>' + address + '</span></p>' +
                                    '<p class="flex items-center gap-2.5"><i class="fa-solid fa-phone text-amber-400 w-4"></i><span>Hotline: <strong class="text-white lux-tabular">' + phone + '</strong></span></p>' +
                                    '<p class="flex items-center gap-2.5"><i class="fa-solid fa-envelope text-amber-400 w-4"></i><span>' + email + '</span></p>' +
                                    '<p class="flex items-center gap-2.5"><i class="fa-solid fa-clock text-amber-400 w-4"></i><span>' + hours + '</span></p>' +
                                '</div>' +
                            '</div>' +
                            '<div class="grid grid-cols-2 gap-2.5 pt-2">' +
                                '<a href="' + vehiclesUrl + '" class="py-2.5 px-3 rounded-xl text-xs font-bold lux-btn-gold text-center">Xem Xe Tại Showroom</a>' +
                                '<a href="' + testDriveUrl + '" class="py-2.5 px-3 rounded-xl text-xs font-semibold lux-btn-crystal text-center">Đặt Lịch Lái Thử</a>' +
                            '</div>' +
                        '</div>' +
                    '</article>'
                );
            }

            $(document).on('click', '[data-showroom-city-filter]', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const href = $btn.attr('href') || '/showrooms';
                const city = $btn.data('city') !== undefined ? String($btn.data('city')) : '';

                // Cập nhật trạng thái nút đang được chọn
                $('[data-showroom-city-filter]').removeClass('is-active');
                $btn.addClass('is-active');
                $grid.css('opacity', 0.45);

                $.ajax({
                    url: href,
                    method: 'GET',
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                    success: function (res) {
                        const list = Array.isArray(res.showrooms) ? res.showrooms : [];
                        if (!list.length) {
                            $grid.html(
                                '<div class="md:col-span-3 lux-empty-state">' +
                                    '<i class="fa-solid fa-store-slash text-3xl text-amber-400 mb-3"></i>' +
                                    '<h3 class="text-base font-bold text-white">Chưa có showroom tại khu vực này</h3>' +
                                    '<p class="text-xs text-zinc-400 mt-1">Vui lòng chọn khu vực khác hoặc liên hệ hotline để được hỗ trợ.</p>' +
                                '</div>'
                            );
                        } else {
                            $grid.html(list.map(buildShowroomCard).join(''));
                        }

                        // Cập nhật bộ đếm kết quả (nếu trang có phần tử hiển thị)
                        const $counter = $('#showroomResultCount');
                        if ($counter.length) {
                            $counter.text(list.length);
                        }

                        // Đồng bộ URL thanh địa chỉ mà không reload trang
                        if (window.history && window.history.replaceState) {
                            const nextUrl = city ? ('/showrooms?city=' + encodeURIComponent(city)) : '/showrooms';
                            window.history.replaceState({}, '', nextUrl);
                        }
                    },
                    error: function () {
                        // Fallback sang chuyển trang bình thường nếu endpoint chưa trả JSON
                        window.location.href = href;
                    },
                    complete: function () {
                        $grid.css('opacity', 1);
                    },
                });
            });
        })();

        // ------------------------------------------------------------------
        // 6. jQuery Chuyển tab danh mục xe trên trang chủ ([data-home-tab])
        // ------------------------------------------------------------------
        (function initHomeShowcaseTabs() {
            const $tabs = $('[data-home-tab]');
            const $cards = $('[data-home-vehicle-card]');
            if (!$tabs.length || !$cards.length) return;

            $tabs.on('click', function (e) {
                e.preventDefault();
                const $btn = $(this);
                const filterKey = String($btn.data('home-tab') || 'all');

                // Kích hoạt trạng thái đang chọn trên tab
                $tabs.removeClass('is-active').attr('aria-selected', 'false');
                $btn.addClass('is-active').attr('aria-selected', 'true');

                let visibleCount = 0;
                $cards.each(function () {
                    const $card = $(this);
                    const isNewest = String($card.attr('data-newest')) === '1';
                    const isExclusive = String($card.attr('data-exclusive')) === '1';

                    const shouldShow =
                        filterKey === 'all' ||
                        (filterKey === 'newest' && isNewest) ||
                        (filterKey === 'exclusive' && isExclusive);

                    if (shouldShow) {
                        visibleCount++;
                        $card.stop(true, true).fadeIn(180);
                    } else {
                        $card.stop(true, true).hide();
                    }
                });

                // Trường hợp tab lọc không có xe khớp, hiển thị thông báo trống nhẹ nhàng
                const $empty = $('#homeTabEmpty');
                if ($empty.length) {
                    $empty.toggleClass('hidden', visibleCount > 0);
                }
            });
        })();
    }

    // Gắn khởi chạy khi DOM sẵn sàng
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootAutoLuxAjax);
    } else {
        bootAutoLuxAjax();
    }
})(window, document);
