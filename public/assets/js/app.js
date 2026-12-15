(function () {
    'use strict';
    var CONFIG = {
        alertAutoDismiss: 7000,
        searchDebounce: 350,
        toastDuration: 4000,
    };

    var sidebar = document.getElementById('sidebar');
    var scrim = document.getElementById('sidebar-scrim');
    var sidebarTriggers = document.querySelectorAll('[data-sidebar-toggle]');
    var sidebarOpenButton = document.querySelector('button[aria-controls="sidebar"]');
    var mobileQuery = window.matchMedia('(max-width: 1023.98px)');
    function $ (selector, root) {
        return (root || document).querySelector(selector);
    }

    function $$ (selector, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(selector));
    }

    function debounce (fn, wait) {
        var timer;
        return function () {
            var context = this, args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () { fn.apply(context, args); }, wait);
        };
    }

    function escapeHtml (text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    function setSidebar (open) {
        if (!sidebar) return;

        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.classList.toggle('translate-x-0', open);

        if (scrim) scrim.classList.toggle('hidden', !open);
        if (sidebarOpenButton) sidebarOpenButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function toggleSidebar () {
        if (!sidebar) return;
        var open = !sidebar.classList.contains('-translate-x-full');
        setSidebar(open);
        localStorage.setItem('siakad_sidebar_open', open ? '1' : '0');
    }

    sidebarTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleSidebar();
        });
    });
    document.addEventListener('click', function (event) {
        if (!sidebar || !scrim) return;
        if (mobileQuery.matches && !sidebar.contains(event.target) && !sidebarOpenButton.contains(event.target)) {
            if (!sidebar.classList.contains('-translate-x-full')) {
                setSidebar(false);
                localStorage.setItem('siakad_sidebar_open', '0');
            }
        }
    });
    if (sidebar) {
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (mobileQuery.matches) setSidebar(false);
            });
        });
    }
    if (sidebar && !mobileQuery.matches) {
        var saved = localStorage.getItem('siakad_sidebar_open');
        if (saved === null) {
            setSidebar(true);
        } else {
            setSidebar(saved === '1');
        }
    }

    mobileQuery.addEventListener('change', function () {
        if (!mobileQuery.matches) {
            setSidebar(true);
        } else {
            setSidebar(false);
        }
    });
    var dropdowns = [];

    $$('[data-dropdown]').forEach(function (wrapper) {
        var button = wrapper.querySelector('[data-dropdown-toggle]');
        var menu = wrapper.querySelector('[data-dropdown-menu]');
        if (!button || !menu) return;

        dropdowns.push({ button: button, menu: menu });

        button.addEventListener('click', function (event) {
            event.stopPropagation();
            var willOpen = menu.classList.contains('hidden');
            closeDropdowns();
            if (willOpen) {
                menu.classList.remove('hidden');
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });

    function closeDropdowns () {
        dropdowns.forEach(function (d) {
            d.menu.classList.add('hidden');
            d.button.setAttribute('aria-expanded', 'false');
        });
    }

    document.addEventListener('click', closeDropdowns);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
            if (mobileQuery.matches) setSidebar(false);
            closeConfirmModal();
        }
    });
    $$('[data-alert]').forEach(function (alert) {
        var closeBtn = alert.querySelector('[data-alert-close]');

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                dismissAlert(alert);
            });
        }

        setTimeout(function () {
            dismissAlert(alert);
        }, CONFIG.alertAutoDismiss);
    });

    function dismissAlert (alert) {
        alert.style.opacity = '0';
        alert.style.transition = 'opacity 0.25s ease';
        setTimeout(function () {
            alert.remove();
        }, 250);
    }
    function showToast (message, type) {
        if (!type) type = 'info';

        var toneMap = {
            success: 'border-emerald-200 bg-emerald-50 text-emerald-800',
            error:   'border-red-200 bg-red-50 text-red-800',
            info:    'border-blue-200 bg-blue-50 text-blue-800',
            warning: 'border-amber-200 bg-amber-50 text-amber-800',
        };

        var iconMap = {
            success: 'fa-circle-check',
            error:   'fa-circle-exclamation',
            info:    'fa-circle-info',
            warning: 'fa-triangle-exclamation',
        };

        var tone = toneMap[type] || toneMap.info;
        var icon = iconMap[type] || iconMap.info;

        var toast = document.createElement('div');
        toast.className = 'fixed bottom-5 right-5 z-50 ' + tone + ' px-4 py-3 rounded-lg shadow-lg border flex items-start gap-3 animate-slide-in text-sm';
        toast.setAttribute('role', 'alert');
        toast.innerHTML =
            '<i class="fa-solid ' + icon + ' mt-0.5"></i>' +
            '<span class="flex-1 leading-relaxed">' + escapeHtml(message) + '</span>' +
            '<button type="button" class="ml-2 mt-0.5 text-current opacity-100" data-toast-close aria-label="Tutup">' +
            '<i class="fa-solid fa-xmark text-xs"></i>' +
            '</button>';

        document.body.appendChild(toast);

        toast.querySelector('[data-toast-close]').addEventListener('click', function () {
            removeToast(toast);
        });

        setTimeout(function () { removeToast(toast); }, CONFIG.toastDuration);
    }

    function removeToast (toast) {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.25s ease';
        setTimeout(function () {
            if (toast.parentNode) toast.remove();
        }, 250);
    }
    $$('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.hasAttribute('data-confirm') && form.getAttribute('data-confirmed') !== '1') {
                return;
            }

            if (event.defaultPrevented) {
                return;
            }

            var btn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (!btn) return;

            var originalHtml = btn.innerHTML;
            btn.setAttribute('data-original-html', originalHtml);
            btn.disabled = true;
            var spinner = document.createElement('span');
            spinner.className = 'flex h-4 w-4 items-center justify-center';
            spinner.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs"></i>';
            btn.innerHTML = '';
            btn.appendChild(spinner);
            setTimeout(function () {
                btn.disabled = false;
                btn.innerHTML = btn.getAttribute('data-original-html') || originalHtml;
            }, 3000);
        });
    });
    var confirmModal = null;
    var confirmCallback = null;

    function createConfirmModal () {
        if (confirmModal) return;

        var overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 hidden';
        overlay.id = 'confirm-modal';

        var box = document.createElement('div');
        box.className = 'rounded-xl border border-gray-200 bg-white shadow-2xl p-6 w-full max-w-md animate-scale-in';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-labelledby', 'confirm-title');

        box.innerHTML =
            '<div class="mb-4 flex items-start gap-3">' +
            '<i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-500"></i>' +
            '<h3 class="text-base font-semibold text-primary-900" id="confirm-title">Konfirmasi</h3>' +
            '</div>' +
            '<p class="mb-6 text-sm text-gray-600 leading-relaxed" id="confirm-message">Apakah Anda yakin?</p>' +
            '<div class="flex justify-end gap-2">' +
            '<button type="button" id="confirm-cancel" class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors ">Batal</button>' +
            '<button type="button" id="confirm-ok" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white transition-colors ">Hapus</button>' +
            '</div>';

        overlay.appendChild(box);
        document.body.appendChild(overlay);
        confirmModal = overlay;

        $('#confirm-cancel', overlay).addEventListener('click', closeConfirmModal);
        $('#confirm-ok', overlay).addEventListener('click', function () {
            var callback = confirmCallback;
            closeConfirmModal();
            if (typeof callback === 'function') callback();
        });

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) closeConfirmModal();
        });
    }

    function openConfirmModal (message, okLabel, callback) {
        createConfirmModal();
        $('#confirm-message', confirmModal).textContent = message;
        if (okLabel) $('#confirm-ok', confirmModal).textContent = okLabel;
        confirmCallback = callback;
        confirmModal.classList.remove('hidden');
        $('#confirm-ok', confirmModal).focus();
    }

    function closeConfirmModal () {
        if (!confirmModal) return;
        confirmModal.classList.add('hidden');
        confirmCallback = null;
    }
    $$('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.getAttribute('data-confirmed') === '1') {
                return;
            }

            event.preventDefault();

            var message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
            var okLabel = form.getAttribute('data-confirm-ok') || 'Ya, lanjutkan';

            openConfirmModal(message, okLabel, function () {
                form.setAttribute('data-confirmed', '1');
                form.requestSubmit ? form.requestSubmit() : form.submit();
            });
        });
    });
    $$('form input[name="q"]').forEach(function (input) {
        var form = input.form;
        if (!form) return;

        input.addEventListener('input', debounce(function () {
            var btn = form.querySelector('button[type="submit"]');
            if (btn) btn.click();
        }, CONFIG.searchDebounce));
    });
    $$('table tbody tr[data-href]').forEach(function (row) {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function () {
            window.location = row.getAttribute('data-href');
        });
    });
    var backToTop = document.createElement('button');
    backToTop.className = 'fixed bottom-5 left-5 z-40 hidden rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white shadow-lg transition-opacity opacity-0 ';
    backToTop.innerHTML = '<i class="fa-solid fa-arrow-up text-xs"></i>';
    backToTop.setAttribute('aria-label', 'Kembali ke atas');
    document.body.appendChild(backToTop);

    window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
            backToTop.classList.remove('hidden');
            requestAnimationFrame(function () { backToTop.classList.remove('opacity-0'); });
        } else {
            backToTop.classList.add('opacity-0');
            setTimeout(function () { backToTop.classList.add('hidden'); }, 250);
        }
    });

    backToTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    $$('input, select, textarea').forEach(function (el) {
        el.addEventListener('invalid', function (event) {
            event.target.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
            event.target.classList.remove('border-gray-300', 'focus:border-primary', 'focus:ring-primary');
        });

        el.addEventListener('input', function () {
            if (el.validity && el.validity.valid) {
                el.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
                el.classList.add('border-gray-300', 'focus:border-primary', 'focus:ring-primary');
            }
        });
    });
    $$('[data-currency]').forEach(function (el) {
        var raw = el.getAttribute('data-currency');
        if (!raw) return;
        var num = parseFloat(raw);
        if (!isNaN(num)) {
            el.textContent = 'Rp ' + num.toLocaleString('id-ID');
        }
    });
    $$('[data-print]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            window.print();
        });
    });
    document.addEventListener('keydown', function (event) {
        if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
            event.preventDefault();
            var search = $('input[name="q"]');
            if (search) {
                search.focus();
                search.select();
            }
        }
        if (event.key === 'Escape') {
            closeDropdowns();
            closeConfirmModal();
        }
    });
    $$('[data-year]').forEach(function (el) {
        el.textContent = new Date().getFullYear();
    });
    $$('[data-day-tabs]').forEach(function (tabList) {
        var tabs = $$('[data-day-tab]', tabList);
        var panels = $$('[data-day-panel]');
        var activeTabClasses = ['border-primary', 'bg-primary', 'text-white'];
        var inactiveTabClasses = ['border-gray-200', 'bg-white', 'text-gray-600'];

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function (event) {
                event.preventDefault();
                var targetDay = tab.getAttribute('data-day-tab');

                tabs.forEach(function (t) {
                    var selected = t.getAttribute('data-day-tab') === targetDay;
                    t.setAttribute('aria-selected', selected ? 'true' : 'false');
                    activeTabClasses.forEach(function (c) { t.classList.toggle(c, selected); });
                    inactiveTabClasses.forEach(function (c) { t.classList.toggle(c, !selected); });

                });

                panels.forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.getAttribute('data-day-panel') !== targetDay);
                });

                if (!tabList.hasAttribute('data-no-url-sync') && window.history && window.history.replaceState) {
                    var url = new URL(window.location.href);
                    url.searchParams.set('hari', targetDay);
                    window.history.replaceState({}, '', url.toString());
                }
            });
        });
    });
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.35s ease';
    window.addEventListener('load', function () {
        document.body.style.opacity = '1';
    });

})();
