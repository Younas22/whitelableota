@extends('admin.layouts.app')
@section('page_class', 'pg-settings-email')
@section('title', 'Email Settings')

@php
    $connected = ($settings['api_status'] ?? 'disconnected') === 'connected';
    $hasKey = !empty($settings['has_api_key']);
@endphp

@section('content')
<div class="es">
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-envelope"></i></span>
            <div>
                <h2 class="cm-banner-title">Email Settings</h2>
                <p class="cm-banner-sub">Configure email delivery settings and test email functionality.</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <a href="{{ route('admin.settings.website') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-sliders me-1"></i>Website Settings</a>
        </div>
    </section>

    <div class="es-grid">
        {{-- ===== API CREDENTIALS ===== --}}
        <section class="db-card es-card">
            <div class="es-card-head">
                <span class="db-kpi-icon"><i class="bi bi-key"></i></span>
                <div>
                    <h3 class="es-title">API Credentials</h3>
                    <p class="es-sub">Configure your Resend API credentials to enable email delivery for booking confirmations, newsletters and notifications.</p>
                </div>
            </div>

            <div class="es-info">
                <span class="es-info-logo">R</span>
                <div>
                    <strong>Resend</strong> sends every email from this site — contact replies, demo confirmations, invoices and tests.
                    <a href="https://resend.com/signup" target="_blank" rel="noopener">Sign up at Resend <i class="bi bi-box-arrow-up-right"></i></a>
                </div>
            </div>

            <div class="es-status {{ $connected ? 'is-on' : 'is-off' }}" id="apiStatus" role="status">
                <i class="bi {{ $connected ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}" id="apiStatusIcon"></i>
                <div>
                    <strong id="apiStatusTitle">{{ $connected ? 'Connected' : 'Disconnected' }}</strong>
                    <span id="apiStatusText">{{ $connected ? 'The saved API key was accepted by Resend.' : ($hasKey ? 'The saved key has not been verified — use Test Connection.' : 'No API key saved yet.') }}</span>
                </div>
            </div>

            <form id="apiCredentialsForm" novalidate>
                <div class="es-field">
                    <label class="form-label" for="apiKey">API Key <span class="es-req">*</span></label>
                    <div class="es-input es-input--action">
                        <i class="bi bi-key"></i>
                        <input type="password" class="form-control" id="apiKey" name="resend_api_key" autocomplete="off" spellcheck="false"
                               placeholder="{{ $hasKey ? $settings['api_key_hint'] . '  (saved — leave empty to keep)' : 're_xxxxxxxxxxxxxxxx' }}"
                               @unless($hasKey) required @endunless>
                        <button type="button" class="es-eye" id="apiKeyToggle" aria-label="Show API key"><i class="bi bi-eye"></i></button>
                    </div>
                    <div class="form-text">Starts with <code>re_</code>. For security the saved key is never shown — type a new one only to replace it.</div>
                    <div class="invalid-feedback" id="apiKeyError"></div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 es-field">
                        <label class="form-label" for="senderName">Sender Name <span class="es-req">*</span></label>
                        <div class="es-input"><i class="bi bi-person"></i>
                            <input type="text" class="form-control" id="senderName" name="sender_name" maxlength="255" required
                                   value="{{ $settings['sender_name'] ?? '' }}" placeholder="Your Business Name"></div>
                        <div class="form-text">Shown as the "From" name in inboxes.</div>
                        <div class="invalid-feedback" id="senderNameError"></div>
                    </div>
                    <div class="col-md-6 es-field">
                        <label class="form-label" for="senderEmail">Sender Email <span class="es-req">*</span></label>
                        <div class="es-input"><i class="bi bi-at"></i>
                            <input type="email" class="form-control" id="senderEmail" name="sender_email" required
                                   value="{{ $settings['sender_email'] ?? '' }}" placeholder="noreply@yourdomain.com"></div>
                        <div class="form-text">Must use a domain verified in Resend.</div>
                        <div class="invalid-feedback" id="senderEmailError"></div>
                    </div>
                </div>

                <div class="es-field mt-3">
                    <label class="form-label" for="notificationEmails">Notification Emails</label>
                    <div class="es-input"><i class="bi bi-inbox"></i>
                        <input type="text" class="form-control" id="notificationEmails" name="notification_emails" maxlength="1000"
                               value="{{ $settings['notification_emails'] ?? '' }}" placeholder="contact@yourdomain.com, you@gmail.com"></div>
                    <div class="form-text">New contact form enquiries are emailed here. Separate several addresses with commas.</div>
                    <div class="invalid-feedback" id="notificationEmailsError"></div>
                </div>

                <div class="es-actions">
                    <button type="button" class="btn btn-outline-primary" id="testConnBtn"><i class="bi bi-plug me-1"></i>Test Connection</button>
                    <button type="submit" class="btn btn-primary" id="saveApiBtn"><i class="bi bi-check-lg me-1"></i>Save API Settings</button>
                </div>
            </form>
        </section>

        {{-- ===== EMAIL TESTING ===== --}}
        <section class="db-card es-card">
            <div class="es-card-head">
                <span class="db-kpi-icon"><i class="bi bi-send"></i></span>
                <div>
                    <h3 class="es-title">Email Testing</h3>
                    <p class="es-sub">Send a real email through Resend to confirm delivery works.</p>
                </div>
            </div>

            <div class="es-info es-info--list">
                <strong><i class="bi bi-info-circle me-1"></i>Testing instructions</strong>
                <ol>
                    <li>Save your API settings first.</li>
                    <li>Enter an inbox you can check.</li>
                    <li>Send, then look in the inbox and the spam folder.</li>
                </ol>
            </div>

            <form id="testEmailForm" novalidate>
                <div class="es-field">
                    <label class="form-label" for="testEmail">Test Email Address <span class="es-req">*</span></label>
                    <div class="es-input"><i class="bi bi-envelope"></i>
                        <input type="email" class="form-control" id="testEmail" name="test_email" required
                               value="{{ $settings['last_test_email'] ?? '' }}" placeholder="you@example.com"></div>
                    <div class="invalid-feedback" id="testEmailError"></div>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="sendTestBtn" @disabled(!$hasKey)>
                    <i class="bi bi-send me-1"></i>Send Test Email
                </button>
                @unless($hasKey)<div class="form-text text-center mt-2">Save an API key to enable test emails.</div>@endunless
            </form>

            <div class="es-result d-none" id="testResult" role="status">
                <i class="bi" id="testResultIcon"></i>
                <div><strong id="testResultTitle"></strong><span id="testResultText"></span></div>
            </div>
        </section>
    </div>

    <section class="es-note">
        <i class="bi bi-info-circle"></i>
        <div><strong>Email Configuration</strong><span>Make sure to save your settings after making any changes. Saving checks the API key with Resend first — an invalid key is not saved.</span></div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var urls = {
        save: @json(route('admin.settings.email.update')),
        test: @json(route('admin.settings.email.test-connection')),
        send: @json(route('admin.settings.email.send-test')),
    };
    var el = function (id) { return document.getElementById(id); };

    function post(url, data) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.tbp.csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(data),
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) {
                if (r.status === 422 && j.errors) { var e = new Error(j.message || 'Please fix the highlighted fields.'); e.errors = j.errors; throw e; }
                if (!r.ok || j.success === false) throw new Error(j.message || 'Request failed.');
                return j;
            });
        });
    }
    function clearErrors(form) {
        form.querySelectorAll('.is-invalid').forEach(function (i) { i.classList.remove('is-invalid'); });
    }
    function showErrors(map) {
        var fields = { resend_api_key: 'apiKey', sender_name: 'senderName', sender_email: 'senderEmail', notification_emails: 'notificationEmails', test_email: 'testEmail', api_key: 'apiKey' };
        Object.keys(map || {}).forEach(function (k) {
            var id = fields[k]; if (!id) return;
            el(id).classList.add('is-invalid');
            el(id + 'Error').textContent = map[k][0];
            el(id + 'Error').classList.add('d-block');
        });
    }
    function setStatus(ok, text) {
        var box = el('apiStatus');
        box.className = 'es-status ' + (ok ? 'is-on' : 'is-off');
        el('apiStatusIcon').className = 'bi ' + (ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill');
        el('apiStatusTitle').textContent = ok ? 'Connected' : 'Disconnected';
        el('apiStatusText').textContent = text;
    }

    // show / hide what is typed (the saved key is never in the page)
    el('apiKeyToggle').addEventListener('click', function () {
        var i = el('apiKey'), show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        this.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
        this.setAttribute('aria-label', show ? 'Hide API key' : 'Show API key');
    });

    // Test connection — typed key, or the saved one when the field is empty
    el('testConnBtn').addEventListener('click', function () {
        var btn = this, key = el('apiKey').value.trim();
        if (key && key.indexOf('re_') !== 0) { showErrors({ api_key: ['The API key must start with re_.'] }); return; }
        window.tbp.busy(btn, true, 'Testing…');
        post(urls.test, key ? { api_key: key } : {})
            .then(function (j) { setStatus(true, key ? 'This key works — save to use it.' : 'The saved API key was accepted by Resend.'); window.tbp.toast(j.message || 'Connection successful.'); })
            .catch(function (e) { setStatus(false, e.message); window.tbp.toast(e.message, false); })
            .finally(function () { window.tbp.busy(btn, false); });
    });

    // Save credentials
    el('apiCredentialsForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var form = this, btn = el('saveApiBtn');
        clearErrors(form);
        if (!form.checkValidity()) { form.reportValidity(); return; }
        if (btn.disabled) return;
        window.tbp.busy(btn, true, 'Saving…');
        var data = { sender_name: el('senderName').value.trim(), sender_email: el('senderEmail').value.trim(), notification_emails: el('notificationEmails').value.trim() };
        if (el('apiKey').value.trim()) data.resend_api_key = el('apiKey').value.trim();
        post(urls.save, data)
            .then(function (j) {
                setStatus(true, 'The saved API key was accepted by Resend.');
                window.tbp.toast(j.message || 'Saved.');
                el('apiKey').value = ''; el('sendTestBtn').disabled = false;
                setTimeout(function () { window.location.reload(); }, 900);
            })
            .catch(function (e) { if (e.errors) showErrors(e.errors); else setStatus(false, e.message); window.tbp.toast(e.message, false); })
            .finally(function () { window.tbp.busy(btn, false); });
    });

    // Send a real test email
    el('testEmailForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var form = this, btn = el('sendTestBtn');
        clearErrors(form);
        if (!form.checkValidity()) { form.reportValidity(); return; }
        if (btn.disabled) return;
        window.tbp.busy(btn, true, 'Sending…');
        var res = el('testResult');
        res.classList.add('d-none');
        post(urls.send, { test_email: el('testEmail').value.trim() })
            .then(function (j) {
                res.className = 'es-result is-ok';
                el('testResultIcon').className = 'bi bi-check-circle-fill';
                el('testResultTitle').textContent = 'Sent to Resend';
                el('testResultText').textContent = (j.message || 'Check your inbox.') + (j.email_id ? ' Message ID: ' + j.email_id : '');
            })
            .catch(function (e) {
                if (e.errors) showErrors(e.errors);
                res.className = 'es-result is-error';
                el('testResultIcon').className = 'bi bi-x-circle-fill';
                el('testResultTitle').textContent = 'Not sent';
                el('testResultText').textContent = e.message;
            })
            .finally(function () { window.tbp.busy(btn, false); });
    });
})();
</script>
@endpush
