
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
    /**
     * Shared helpers for admin list pages (customers, jobs, demo requests, orders…).
     * Markup drives behaviour through data-* attributes:
     *   [data-bulk-url]  bulk button  → POST {ids-key: [...selected], data-bulk-field: data-bulk-value}
     *   [data-row-url]   row action   → data-row-method (PATCH/DELETE/POST) with JSON data-row-body
     *   [data-confirm]   asks before running; .js-check rows, #checkAll, #bulkBtn, #bulkCount, #selectedLabel
     *   #fDate + #fCustom custom date range, #perPage rows per page, #refreshBtn reload
     */
    window.tbp = (function () {
        var meta = document.querySelector('meta[name="csrf-token"]');
        var CSRF = meta ? meta.content : '';

        function toast(msg, ok) {
            var box = document.getElementById('cmToasts');
            if (!box) { box = document.createElement('div'); box.id = 'cmToasts'; box.className = 'cm-toasts'; box.setAttribute('aria-live', 'polite'); document.body.appendChild(box); }
            var t = document.createElement('div');
            t.className = 'cm-toast ' + (ok === false ? 'is-error' : 'is-ok');
            t.setAttribute('role', 'status');
            t.innerHTML = '<i class="bi ' + (ok === false ? 'bi-exclamation-circle' : 'bi-check-circle') + '"></i><span></span>';
            t.querySelector('span').textContent = msg;
            box.appendChild(t);
            setTimeout(function () { t.remove(); }, 4200);
        }
        function api(url, method, body) {
            return fetch(url, {
                method: method || 'GET',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
                body: body ? JSON.stringify(body) : undefined,
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (j) {
                    if (!r.ok || j.success === false) {
                        var msg = j.message || 'Something went wrong.';
                        if (j.errors) msg = Object.values(j.errors).flat().join(' ');
                        throw new Error(msg);
                    }
                    return j;
                });
            });
        }
        function busy(btn, on, label) {
            if (!btn) return;
            if (on) { btn.dataset.html = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + (label || 'Working…'); }
            else { btn.disabled = false; if (btn.dataset.html) btn.innerHTML = btn.dataset.html; }
        }
        function reloadSoon() { setTimeout(function () { window.location.reload(); }, 700); }

        function listPage() {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) { if (window.bootstrap) new bootstrap.Tooltip(el); });

            var date = document.getElementById('fDate'), custom = document.getElementById('fCustom');
            if (date && custom) date.addEventListener('change', function () { custom.classList.toggle('d-none', date.value !== 'custom'); });
            var form = document.getElementById('filterForm');
            if (form) form.addEventListener('submit', function () { busy(document.getElementById('applyBtn'), true, 'Applying…'); });
            var per = document.getElementById('perPage');
            if (per) per.addEventListener('change', function () { var u = new URL(window.location.href); u.searchParams.set('per_page', per.value); u.searchParams.delete('page'); window.location = u; });
            var refresh = document.getElementById('refreshBtn');
            if (refresh) refresh.addEventListener('click', function () { busy(refresh, true, 'Refreshing…'); window.location.reload(); });

            var checks = Array.prototype.slice.call(document.querySelectorAll('.js-check'));
            var all = document.getElementById('checkAll');
            function selected() { return checks.filter(function (c) { return c.checked; }).map(function (c) { return parseInt(c.value, 10); }); }
            function sync() {
                var ids = selected(), btn = document.getElementById('bulkBtn'), cnt = document.getElementById('bulkCount'), lab = document.getElementById('selectedLabel');
                if (btn) btn.disabled = !ids.length;
                if (cnt) { cnt.textContent = ids.length; cnt.classList.toggle('d-none', !ids.length); }
                if (lab) { lab.textContent = ids.length + ' selected'; lab.classList.toggle('d-none', !ids.length); }
                if (all) { all.checked = ids.length > 0 && ids.length === checks.length; all.indeterminate = ids.length > 0 && ids.length < checks.length; }
                checks.forEach(function (c) { var tr = c.closest('tr'); if (tr) tr.classList.toggle('is-selected', c.checked); });
            }
            checks.forEach(function (c) { c.addEventListener('change', sync); });
            if (all) all.addEventListener('change', function () { checks.forEach(function (c) { c.checked = all.checked; }); sync(); });

            document.querySelectorAll('[data-bulk-url]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var ids = selected(); if (!ids.length) return;
                    if (b.dataset.confirm && !confirm(b.dataset.confirm.replace(':n', ids.length))) return;
                    var body = {}; body[b.dataset.idsKey || 'ids'] = ids;
                    if (b.dataset.bulkField) body[b.dataset.bulkField] = b.dataset.bulkValue;
                    var main = document.getElementById('bulkBtn'); busy(main, true);
                    api(b.dataset.bulkUrl, 'POST', body)
                        .then(function (j) { toast(j.message || 'Done.'); reloadSoon(); })
                        .catch(function (e) { toast(e.message, false); busy(main, false); });
                });
            });
            document.querySelectorAll('[data-row-url]').forEach(function (b) {
                b.addEventListener('click', function () {
                    if (b.dataset.confirm && !confirm(b.dataset.confirm)) return;
                    api(b.dataset.rowUrl, b.dataset.rowMethod || 'PATCH', b.dataset.rowBody ? JSON.parse(b.dataset.rowBody) : null)
                        .then(function (j) { toast(j.message || 'Done.'); reloadSoon(); })
                        .catch(function (e) { toast(e.message, false); });
                });
            });
            return { selected: selected };
        }

        return { csrf: CSRF, toast: toast, api: api, busy: busy, reloadSoon: reloadSoon, listPage: listPage };
    })();
    </script>
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const themeIcon = document.getElementById('theme-icon');
            
            if (html.getAttribute('data-bs-theme') === 'dark') {
                html.setAttribute('data-bs-theme', 'light');
                themeIcon.className = 'bi bi-moon-fill';
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                themeIcon.className = 'bi bi-sun-fill';
            }
        }

        // Initialize Bootstrap dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            // Enable all Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
            // Row-action menus inside a scrolling table (.table-responsive) use fixed positioning,
            // otherwise the table's overflow clips the menu when the list has only a few rows.
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                var inTable = dropdownToggleEl.closest('.table-responsive');
                return bootstrap.Dropdown.getOrCreateInstance(dropdownToggleEl, inTable ? {
                    popperConfig: function (cfg) { cfg.strategy = 'fixed'; return cfg; }
                } : {});
            });
        });

        // Select all checkbox functionality
        // document.querySelector('thead input[type="checkbox"]').addEventListener('change', function() {
        //     const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
        //     checkboxes.forEach(checkbox => {
        //         checkbox.checked = this.checked;
        //     });
        // });
    </script>



<script>
        // File upload drag and drop functionality
        document.querySelectorAll('.file-upload-area').forEach(area => {
            area.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            area.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            area.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                // Handle file drop logic here
            });
        });

        // File input change handlers
        // document.getElementById('logoUpload').addEventListener('change', function(e) {
        //     if (e.target.files.length > 0) {
        //         console.log('Logo file selected:', e.target.files[0].name);
        //     }
        // });

        // document.getElementById('faviconUpload').addEventListener('change', function(e) {
        //     if (e.target.files.length > 0) {
        //         console.log('Favicon file selected:', e.target.files[0].name);
        //     }
        // });

        // document.getElementById('coverUpload').addEventListener('change', function(e) {
        //     if (e.target.files.length > 0) {
        //         console.log('Cover file selected:', e.target.files[0].name);
        //     }
        // });
    </script>


<script>
        function toggleConfig(paymentMethod) {
            const configForm = document.getElementById(paymentMethod + 'Config');
            
            if (configForm.style.display === 'none' || configForm.style.display === '') {
                // Close all other config forms
                document.querySelectorAll('.config-form').forEach(form => {
                    form.style.display = 'none';
                });
                
                // Show the selected config form
                configForm.style.display = 'block';
                
                // Smooth scroll to the form
                setTimeout(() => {
                    configForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);
            } else {
                configForm.style.display = 'none';
            }
        }

        // Update status badges based on toggle switches
        function updateStatusBadge(paymentMethod) {
            const toggle = document.getElementById(paymentMethod + 'Status');
            const badge = toggle.closest('.payment-method-card').querySelector('.status-badge');
            
            if (toggle.checked) {
                badge.className = 'status-badge status-active';
                badge.textContent = 'Active';
            } else {
                badge.className = 'status-badge status-inactive';
                badge.textContent = 'Inactive';
            }
        }

        // Add event listeners for status toggles
        document.addEventListener('DOMContentLoaded', function() {
            const toggles = ['stripe', 'paypal', 'razorpay', 'square'];
            
            toggles.forEach(method => {
                const toggle = document.getElementById(method + 'Status');
                if (toggle) {
                    toggle.addEventListener('change', () => updateStatusBadge(method));
                }
            });
        });

        // Handle form submissions
        document.querySelectorAll('.config-form form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get payment method name from the form's parent ID
                const configFormId = this.closest('.config-form').id;
                const paymentMethod = configFormId.replace('Config', '');
                
                // Simulate saving
                setTimeout(() => {
                    alert(`${paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1)} configuration saved successfully!`);
                    
                    // Update status badge to configured
                    const badge = this.closest('.payment-method-card').querySelector('.status-badge');
                    badge.className = 'status-badge status-configured';
                    badge.textContent = 'Configured';
                    
                    // Hide the config form
                    this.closest('.config-form').style.display = 'none';
                }, 500);
            });
        });
    </script>


<script>
        // Select all checkbox functionality
        // const selectAllCheckbox = document.querySelector('thead input[type="checkbox"]');
        // if (selectAllCheckbox) {
        //     selectAllCheckbox.addEventListener('change', function() {
        //         const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
        //         checkboxes.forEach(checkbox => {
        //             checkbox.checked = this.checked;
        //         });
        //     });
        // }

        // // Handle add subscriber form
        // document.getElementById('addSubscriberForm').addEventListener('submit', function(e) {
        //     e.preventDefault();
            
        //     // Simulate adding subscriber
        //     setTimeout(() => {
        //         alert('Subscriber added successfully!');
        //         bootstrap.Modal.getInstance(document.getElementById('addSubscriberModal')).hide();
        //     }, 500);
        // });

        // Handle file upload
        // document.getElementById('csvFile').addEventListener('change', function(e) {
        //     if (e.target.files.length > 0) {
        //         console.log('CSV file selected:', e.target.files[0].name);
        //     }
        // });

        // Drag and drop functionality
        const importArea = document.querySelector('.import-area');
        if (importArea) {
            importArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            importArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            importArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                // Handle file drop logic here
            });
        }
    </script>

