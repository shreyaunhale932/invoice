@extends('layout.superadmin')

@section('title', 'Settings - JewelERP Super Admin')

@section('content')
<div class="settings-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <span class="current">Settings</span>
    </div>

    <div class="settings-page-header">
        <h1>Settings</h1>
        <p>Set organization defaults, localization and platform preferences.</p>
    </div>

    <div class="settings-layout">
        <nav class="settings-nav" aria-label="Settings sections">
            <button class="settings-nav-item active" type="button" data-section="profile">Profile &amp; organization</button>
            <button class="settings-nav-item" type="button" data-section="localization">Localization</button>
            <button class="settings-nav-item" type="button" data-section="billing">Billing defaults</button>
            <button class="settings-nav-item" type="button" data-section="notifications">Notifications</button>
            <button class="settings-nav-item" type="button" data-section="privacy">Data &amp; privacy</button>
        </nav>

        <section class="settings-panel" aria-labelledby="organizationProfileTitle">
            <header class="settings-panel-header">
                <h1 id="organizationProfileTitle">Organization profile</h1>
                <p>Used across invoices, emails and reports</p>
            </header>

            <form class="settings-form" id="superadminSettingsForm">
                <div class="settings-field">
                    <label for="organizationName">Organization name</label>
                    <input id="organizationName" name="organizationName" type="text"
                           value="JewelERP Technologies Pvt. Ltd.">
                </div>

                <div class="settings-field">
                    <label for="supportEmail">Support email</label>
                    <input id="supportEmail" name="supportEmail" type="email"
                           value="support@jewelerp.com">
                </div>

                <div class="settings-field">
                    <label for="defaultCurrency">Default currency</label>
                    <select id="defaultCurrency" name="defaultCurrency">
                        <option selected>INR — Indian Rupee</option>
                        <option>USD — US Dollar</option>
                        <option>EUR — Euro</option>
                        <option>GBP — British Pound</option>
                    </select>
                </div>

                <div class="settings-field">
                    <label for="organizationTimezone">Timezone</label>
                    <select id="organizationTimezone" name="timezone">
                        <option selected>Asia/Kolkata (IST)</option>
                        <option>Asia/Dubai (GST)</option>
                        <option>Europe/London (GMT)</option>
                        <option>America/New_York (ET)</option>
                    </select>
                </div>

                <div class="settings-field settings-field-wide">
                    <label for="registeredAddress">Registered address</label>
                    <textarea id="registeredAddress" name="registeredAddress">91, Business Bay, Lower Parel, Mumbai 400013</textarea>
                </div>

                <div class="settings-form-actions">
                    <button class="settings-save-btn" type="button" id="saveSettingsBtn">Save changes</button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.settings-nav-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.settings-nav-item').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const title = document.getElementById('organizationProfileTitle');
            if (title) title.textContent = this.textContent.trim();
        });
    });

    document.getElementById('saveSettingsBtn')?.addEventListener('click', function () {
        const orig = this.textContent;
        this.textContent = 'Saved!';
        setTimeout(() => { this.textContent = orig; }, 1500);
    });
});
</script>
@endsection
