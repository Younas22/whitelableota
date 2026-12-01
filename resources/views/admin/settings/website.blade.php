@extends('admin.layouts.app')

@section('page_class', 'pg-settings-website')
@section('title', 'Website Settings')

@section('content')
<div class="content-area p-4">
    <section class="cm-banner mb-4">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-gear"></i></span>
            <div>
                <h2 class="cm-banner-title">Website Settings</h2>
                <p class="cm-banner-sub">Configure your website settings and preferences.</p>
            </div>
        </div>
    </section>

    <!-- Settings Container -->
    <div class="settings-container">

        <!-- Settings Tabs -->
        <ul class="nav nav-tabs settings-tabs" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main" type="button" role="tab">
                    <i class="bi bi-gear me-2"></i>Main Settings
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo" type="button" role="tab">
                    <i class="bi bi-search me-2"></i>SEO
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="accounts-tab" data-bs-toggle="tab" data-bs-target="#accounts" type="button" role="tab">
                    <i class="bi bi-people me-2"></i>Accounts
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button" role="tab">
                    <i class="bi bi-cpu me-2"></i>System
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                    <i class="bi bi-envelope me-2"></i>Contact
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="branding-tab" data-bs-toggle="tab" data-bs-target="#branding" type="button" role="tab">
                    <i class="bi bi-palette me-2"></i>Branding
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="homepage-tab" data-bs-toggle="tab" data-bs-target="#homepage" type="button" role="tab">
                    <i class="bi bi-house me-2"></i>Home Page
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab">
                    <i class="bi bi-share me-2"></i>Social Links
                </button>
            </li>
            @if($updates)
            @php $updPending = count($updates['migrations']) + collect($updates['seeders'])->whereNull('ran_at')->count(); @endphp
            <li class="nav-item" role="presentation">
                <button class="nav-link modern-btn" id="updates-tab" data-bs-toggle="tab" data-bs-target="#updates" type="button" role="tab">
                    <i class="bi bi-database-gear me-2"></i>Database Updates
                    @if($updPending)<span class="su-count" id="suTabCount">{{ $updPending }}</span>@endif
                </button>
            </li>
            @endif
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="settingsTabContent">
            <!-- Main Settings Tab -->
            <div class="tab-pane fade show active" id="main" role="tabpanel">
                <div class="settings-content">
                    <form id="mainSettingsForm" onsubmit="saveSettingsGroup(event, 'main')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-file-earmark-text"></i></span>
                                <div>
                                    <div class="section-title">Application Name and Tags</div>
                                    <div class="section-description">Basic information about your travel booking platform</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="sBusinessName">Business Name</label>
                                <div class="ws-input"><i class="bi bi-building"></i>
                                    <input type="text" class="form-control" id="sBusinessName" name="business_name"
                                           value="{{ $settings['main']['business_name'] ?? config('app.name') }}"
                                           placeholder="Enter your business name" required maxlength="255"></div>
                                <div class="form-text">Shown in the website title, emails and invoices.</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="sDomain">Domain Name</label>
                                <div class="ws-input"><i class="bi bi-globe2"></i>
                                    <input type="text" class="form-control" id="sDomain" name="domain_name"
                                           value="{{ $settings['main']['domain_name'] ?? 'skybooking.com' }}"
                                           placeholder="yourdomain.com"></div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="sLicense">License Key</label>
                                <div class="ws-input ws-input--action"><i class="bi bi-key"></i>
                                    <input type="text" class="form-control" id="sLicense" name="license_key" autocomplete="off"
                                           value="{{ $settings['main']['license_key'] ?? '' }}"
                                           placeholder="Enter your license key">
                                    <button type="button" class="ws-eye" id="sLicenseToggle" aria-label="Hide license key"><i class="bi bi-eye-slash"></i></button>
                                </div>
                                <div class="form-text">Contact support to get your license key.</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Website Status</label>
                                @php $offline = (bool) ($settings['main']['website_offline'] ?? false); @endphp
                                <div class="ws-switch" id="sOfflineBox">
                                    <input type="checkbox" class="form-check-input ws-toggle" name="website_offline"
                                           id="websiteOffline" value="1" role="switch" @checked($offline)>
                                    <label class="ws-switch-text" for="websiteOffline">
                                        <strong>Website Offline (Maintenance Mode)</strong>
                                        <span>Enable this to put your website in maintenance mode. Currently: <b id="sOfflineState">{{ $offline ? 'Offline' : 'Online' }}</b></span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Main Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SEO Tab -->
            <div class="tab-pane fade" id="seo" role="tabpanel">
                <div class="settings-content">
                    <form id="seoSettingsForm" onsubmit="saveSettingsGroup(event, 'seo')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-search"></i></span>
                                <div>
                                    <div class="section-title">SEO and Meta Tags</div>
                                    <div class="section-description">Optimize your website for search engines</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Meta Title</label>
                                <input type="text" class="form-control" name="meta_title" 
                                       value="{{ $settings['seo']['meta_title'] ?? 'SkyBooking - Best Flight Booking Platform' }}" 
                                       placeholder="Enter meta title" maxlength="60">
                                <div class="form-text">Recommended length: 50-60 characters</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Meta Description</label>
                                <textarea class="form-control" rows="3" name="meta_description" 
                                          placeholder="Enter meta description" maxlength="160">{{ $settings['seo']['meta_description'] ?? 'Book flights at the best prices with SkyBooking. Compare flights from multiple airlines and save on your next trip. Easy booking, 24/7 support.' }}</textarea>
                                <div class="form-text">Recommended length: 150-160 characters</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Keywords</label>
                                <input type="text" class="form-control" name="meta_keywords" 
                                       value="{{ $settings['seo']['meta_keywords'] ?? 'flight booking, cheap flights, airline tickets, travel' }}" 
                                       placeholder="Enter keywords separated by commas">
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save SEO Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Accounts Tab -->
            <div class="tab-pane fade" id="accounts" role="tabpanel">
                <div class="settings-content">
                    <form id="accountsSettingsForm" onsubmit="saveSettingsGroup(event, 'accounts')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-people"></i></span>
                                <div>
                                    <div class="section-title">Users and Accounts Settings</div>
                                    <div class="section-description">Configure user registration and booking permissions</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="guest_booking" 
                                           id="guestBooking" value="1" 
                                           {{ ($settings['accounts']['guest_booking'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="guestBooking">
                                        Allow Guest Booking
                                    </label>
                                </div>
                                <div class="form-text">If disabled, only registered users can make bookings</div>
                            </div>

                            <div class="form-group">
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="user_registration" 
                                           id="userRegistration" value="1" 
                                           {{ ($settings['accounts']['user_registration'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="userRegistration">
                                        Enable User Registration
                                    </label>
                                </div>
                                <div class="form-text">Allow new users to create accounts</div>
                            </div>

                            <div class="form-group">
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="supplier_registration" 
                                           id="supplierRegistration" value="1" 
                                           {{ ($settings['accounts']['supplier_registration'] ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="supplierRegistration">
                                        Enable Suppliers Registration
                                    </label>
                                </div>
                                <div class="form-text">Allow suppliers to register and add their services</div>
                            </div>

                            <div class="form-group">
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="agent_registration" 
                                           id="agentRegistration" value="1" 
                                           {{ ($settings['accounts']['agent_registration'] ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="agentRegistration">
                                        Enable Agents Registration
                                    </label>
                                </div>
                                <div class="form-text">Allow travel agents to register and earn commissions</div>
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Account Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- System Settings Tab -->
            <div class="tab-pane fade" id="system" role="tabpanel">
                <div class="settings-content">
                    <form id="systemSettingsForm" onsubmit="saveSettingsGroup(event, 'system')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-stack"></i></span>
                                <div>
                                    <div class="section-title">System Settings and Configurations</div>
                                    <div class="section-description">Configure system-level settings and integrations</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Google Analytics Tracking ID</label>
                                <input type="text" class="form-control" name="google_analytics_id" 
                                       value="{{ $settings['system']['google_analytics_id'] ?? '' }}" 
                                       placeholder="G-XXXXXXXXXX">
                                <div class="form-text">Your Google Analytics 4 measurement ID</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Google Tag Manager ID</label>
                                <input type="text" class="form-control" name="google_tag_manager_id" 
                                       value="{{ $settings['system']['google_tag_manager_id'] ?? '' }}" 
                                       placeholder="GTM-XXXXXXX">
                                <div class="form-text">Your Google Tag Manager container ID</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Facebook Pixel ID</label>
                                <input type="text" class="form-control" name="facebook_pixel_id" 
                                       value="{{ $settings['system']['facebook_pixel_id'] ?? '' }}" 
                                       placeholder="Enter Facebook Pixel ID">
                                <div class="form-text">For tracking conversions and creating custom audiences</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Custom Tracking Code</label>
                                <textarea class="form-control" rows="4" name="custom_tracking_code" 
                                          placeholder="Enter custom tracking scripts">{{ $settings['system']['custom_tracking_code'] ?? '' }}</textarea>
                                <div class="form-text">Additional tracking codes (will be added to head section)</div>
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save System Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Tab -->
            <div class="tab-pane fade" id="contact" role="tabpanel">
                <div class="settings-content">
                    <form id="contactSettingsForm" onsubmit="saveSettingsGroup(event, 'contact')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <div class="section-title">Contact Details</div>
                                    <div class="section-description">Your business contact information</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Business Address</label>
                                <textarea class="form-control" rows="3" name="business_address" 
                                          placeholder="Enter your business address">{{ $settings['contact']['business_address'] ?? '' }}</textarea>
                                <div class="form-text">Printed on invoices, contracts and proposals together with the contact email and phone below.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="sLegalName">Registered (Legal) Name</label>
                                        <input type="text" class="form-control" id="sLegalName" name="business_legal_name" maxlength="255"
                                               value="{{ $settings['contact']['business_legal_name'] ?? '' }}" placeholder="Your Company Ltd.">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label" for="sTaxLabel">Tax ID Type</label>
                                        <input type="text" class="form-control" id="sTaxLabel" name="business_tax_label" maxlength="30"
                                               value="{{ $settings['contact']['business_tax_label'] ?? '' }}" placeholder="NTN">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label" for="sTaxNumber">Company Tax Number</label>
                                        <input type="text" class="form-control" id="sTaxNumber" name="business_tax_number" maxlength="60"
                                               value="{{ $settings['contact']['business_tax_number'] ?? '' }}" placeholder="Leave empty to hide on invoices">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Address on Map (Embed Code)</label>
                                <textarea class="form-control" rows="3" name="map_embed_code" 
                                          placeholder="Enter Google Maps embed code">{{ $settings['contact']['map_embed_code'] ?? '' }}</textarea>
                                <div class="form-text">Get embed code from Google Maps</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Contact Email</label>
                                        <input type="email" class="form-control" name="contact_email" 
                                               value="{{ $settings['contact']['contact_email'] ?? '' }}" 
                                               placeholder="contact@yourcompany.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Contact Phone</label>
                                        <input type="tel" class="form-control" name="contact_phone" 
                                               value="{{ $settings['contact']['contact_phone'] ?? '' }}" 
                                               placeholder="+1 (555) 123-4567">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Support Email</label>
                                        <input type="email" class="form-control" name="support_email" 
                                               value="{{ $settings['contact']['support_email'] ?? '' }}" 
                                               placeholder="support@yourcompany.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Emergency Contact</label>
                                        <input type="tel" class="form-control" name="emergency_contact" 
                                               value="{{ $settings['contact']['emergency_contact'] ?? '' }}" 
                                               placeholder="+1 (555) 911-HELP">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Contact Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Branding Tab -->
            <div class="tab-pane fade" id="branding" role="tabpanel">
                <div class="settings-content">
                    <form id="brandingSettingsForm" onsubmit="saveSettingsGroup(event, 'branding')" enctype="multipart/form-data">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-palette"></i></span>
                                <div>
                                    <div class="section-title">Business Logo and Favicon</div>
                                    <div class="section-description">Upload your brand assets</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Business Logo</label>
                                @if(!empty($settings['branding']['business_logo']))
                                    <div class="current-image">
                                        <img src="{{ asset('public/' . $settings['branding']['business_logo']) }}" alt="Current Logo" class="image-preview" style="max-height: 60px;">
                                        <div class="mt-2 small text-muted">Current Logo — <code>{{ $settings['branding']['business_logo'] }}</code></div>
                                    </div>
                                @endif
                                <div class="file-upload-area" onclick="document.getElementById('logoUpload').click()">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <div class="upload-text">Click to upload new logo</div>
                                    <div class="upload-hint">PNG, JPG, GIF supported, max size 2 MB</div>
                                </div>
                                <input type="file" id="logoUpload" name="business_logo" accept="image/*" style="display: none;">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="whiteLogoUpload">White Logo</label>
                                <div class="current-image ws-logo-dark">
                                    <img id="whiteLogoPreview" src="{{ \App\Services\BrandLogo::url('white') }}" alt="Current white logo" class="image-preview">
                                </div>
                                <div class="mt-2 mb-2 small text-muted">
                                    @if(!empty($settings['branding']['business_logo_white']))
                                        Current White Logo — <code>{{ $settings['branding']['business_logo_white'] }}</code>
                                    @else
                                        Using the default white logo. Upload your own white / light version for dark and blue backgrounds.
                                    @endif
                                </div>
                                <div class="file-upload-area" onclick="document.getElementById('whiteLogoUpload').click()">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <div class="upload-text">Click to upload white logo</div>
                                    <div class="upload-hint">Transparent PNG recommended, max size 2 MB. Used on blue backgrounds: admin login page, invoice PDF, and any logo you switch to white.</div>
                                </div>
                                <input type="file" id="whiteLogoUpload" name="business_logo_white" accept="image/*" class="d-none">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Favicon</label>
                                @if(!empty($settings['branding']['favicon']))
                                    <div class="current-image">
                                        <img src="{{ asset('public/' . $settings['branding']['favicon']) }}" alt="Current Favicon" style="width: 32px; height: 32px;">
                                        <div class="mt-2 small text-muted">Current Favicon — <code>{{ $settings['branding']['favicon'] }}</code></div>
                                    </div>
                                @endif
                                <div class="file-upload-area" onclick="document.getElementById('faviconUpload').click()">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <div class="upload-text">Click to upload new favicon</div>
                                    <div class="upload-hint">PNG, ICO supported, max size 1 MB</div>
                                </div>
                                <input type="file" id="faviconUpload" name="favicon" accept="image/*,.ico" style="display: none;">
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Branding Assets
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Home Page Tab -->
            <div class="tab-pane fade" id="homepage" role="tabpanel">
                <div class="settings-content">
                    <form id="homepageSettingsForm" onsubmit="saveSettingsGroup(event, 'homepage')" enctype="multipart/form-data">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-house"></i></span>
                                <div>
                                    <div class="section-title">Homepage Cover</div>
                                    <div class="section-description">Upload homepage hero/cover image</div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Homepage Cover Image</label>
                                @if(!empty($settings['homepage']['cover_image']))
                                    <div class="current-image">
                                        <img src="{{ asset('public/storage/' . $settings['homepage']['cover_image']) }}" alt="Current Cover" class="image-preview" style="max-width: 300px; max-height: 150px;">
                                        <div class="mt-2 small text-muted">Current Cover Image</div>
                                    </div>
                                @endif
                                <div class="file-upload-area" onclick="document.getElementById('coverUpload').click()">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <div class="upload-text">Click to upload homepage cover</div>
                                    <div class="upload-hint">PNG, JPG supported, max size 5 MB<br>Recommended size: 1920x800 pixels</div>
                                </div>
                                <input type="file" id="coverUpload" name="cover_image" accept="image/*" style="display: none;">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Cover Title</label>
                                <input type="text" class="form-control" name="cover_title" 
                                       value="{{ $settings['homepage']['cover_title'] ?? 'Find Your Perfect Flight' }}" 
                                       placeholder="Enter cover title">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Cover Subtitle</label>
                                <input type="text" class="form-control" name="cover_subtitle" 
                                       value="{{ $settings['homepage']['cover_subtitle'] ?? 'Compare prices and book flights from top airlines worldwide' }}" 
                                       placeholder="Enter cover subtitle">
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Homepage Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Social Links Tab -->
            <div class="tab-pane fade" id="social" role="tabpanel">
                <div class="settings-content">
                    <form id="socialSettingsForm" onsubmit="saveSettingsGroup(event, 'social')">
                        <div class="settings-section">
                            <div class="ws-sec-head">
                                <span class="ws-sec-icon"><i class="bi bi-share"></i></span>
                                <div>
                                    <div class="section-title">Social Links</div>
                                    <div class="section-description">Social media pages links</div>
                                </div>
                            </div>
                            
                            <div class="social-input-group">
                                <div class="social-icon social-facebook">
                                    <i class="bi bi-facebook"></i>
                                </div>
                                <input type="url" class="form-control" name="facebook_url" 
                                       value="{{ $settings['social']['facebook_url'] ?? '' }}" 
                                       placeholder="https://facebook.com/yourpage">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-twitter">
                                    <i class="bi bi-twitter"></i>
                                </div>
                                <input type="url" class="form-control" name="twitter_url" 
                                       value="{{ $settings['social']['twitter_url'] ?? '' }}" 
                                       placeholder="https://twitter.com/youraccount">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-linkedin">
                                    <i class="bi bi-linkedin"></i>
                                </div>
                                <input type="url" class="form-control" name="linkedin_url" 
                                       value="{{ $settings['social']['linkedin_url'] ?? '' }}" 
                                       placeholder="https://linkedin.com/company/yourcompany">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-instagram">
                                    <i class="bi bi-instagram"></i>
                                </div>
                                <input type="url" class="form-control" name="instagram_url" 
                                       value="{{ $settings['social']['instagram_url'] ?? '' }}" 
                                       placeholder="https://instagram.com/youraccount">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-google">
                                    <i class="bi bi-google"></i>
                                </div>
                                <input type="url" class="form-control" name="google_business_url" 
                                       value="{{ $settings['social']['google_business_url'] ?? '' }}" 
                                       placeholder="https://business.google.com/yourprofile">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-youtube">
                                    <i class="bi bi-youtube"></i>
                                </div>
                                <input type="url" class="form-control" name="youtube_url" 
                                       value="{{ $settings['social']['youtube_url'] ?? '' }}" 
                                       placeholder="https://youtube.com/c/yourchannel">
                            </div>

                            <div class="social-input-group">
                                <div class="social-icon social-whatsapp">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <input type="tel" class="form-control" name="whatsapp_number" 
                                       value="{{ $settings['social']['whatsapp_number'] ?? '' }}" 
                                       placeholder="+1-555-123-4567">
                            </div>
                        </div>

                        <div class="save-section">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Save Social Links
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($updates)
            <!-- Database Updates Tab (Administrators only) -->
            <div class="tab-pane fade" id="updates" role="tabpanel">
                <div class="settings-content">
                    <div class="settings-section">
                        <div class="ws-sec-head">
                            <span class="ws-sec-icon"><i class="bi bi-database-gear"></i></span>
                            <div>
                                <div class="section-title">Structure Updates</div>
                                <div class="section-description">New tables and columns added in code that this server's database does not have yet. Run them in order, top to bottom.</div>
                            </div>
                        </div>

                        <div class="su-list" id="suMigrations">
                            @forelse($updates['migrations'] as $m)
                            <div class="su-row" data-name="{{ $m['name'] }}">
                                <span class="su-icon"><i class="bi bi-diagram-3"></i></span>
                                <div class="su-body">
                                    <strong>{{ $m['label'] }}</strong>
                                    <code>{{ $m['name'] }}</code>
                                    <span class="su-msg" role="status" aria-live="polite"></span>
                                </div>
                                <span class="su-state">Pending</span>
                                <div class="su-actions">
                                    <button type="button" class="btn btn-primary btn-sm js-su-migrate"><i class="bi bi-play-fill me-1"></i>Run</button>
                                    <button type="button" class="btn btn-light btn-sm js-su-mark" title="Use only if this table or column already exists on this server">Mark as done</button>
                                </div>
                            </div>
                            @empty
                            <div class="su-empty"><i class="bi bi-check-circle"></i>The database is up to date — {{ $updates['ran'] }} updates applied.</div>
                            @endforelse
                        </div>
                        <div class="su-empty d-none" id="suMigrationsDone"><i class="bi bi-check-circle"></i>The database is up to date.</div>
                    </div>

                    <div class="settings-section">
                        <div class="ws-sec-head">
                            <span class="ws-sec-icon"><i class="bi bi-box-arrow-in-down"></i></span>
                            <div>
                                <div class="section-title">Data Updates</div>
                                <div class="section-description">Ready-made content to add to this server, such as sample templates. Run the structure updates above first.</div>
                            </div>
                        </div>

                        <div class="su-list">
                            @forelse($updates['seeders'] as $sd)
                            <div class="su-row" data-class="{{ $sd['class'] }}">
                                <span class="su-icon"><i class="bi bi-collection"></i></span>
                                <div class="su-body">
                                    <strong>{{ $sd['label'] }}</strong>
                                    <span>{{ $sd['description'] }}</span>
                                    <span class="su-msg" role="status" aria-live="polite"></span>
                                </div>
                                <span class="su-state {{ $sd['ran_at'] ? 'is-done' : '' }}">{{ $sd['ran_at'] ? 'Done · ' . \Carbon\Carbon::parse($sd['ran_at'])->format('M j, Y g:i A') : 'Not added yet' }}</span>
                                <div class="su-actions">
                                    <button type="button" class="btn btn-sm js-su-seed {{ $sd['ran_at'] ? 'btn-light' : 'btn-primary' }}" data-ran="{{ $sd['ran_at'] ? 1 : 0 }}">
                                        <i class="bi {{ $sd['ran_at'] ? 'bi-arrow-repeat' : 'bi-play-fill' }} me-1"></i>{{ $sd['ran_at'] ? 'Run again' : 'Run' }}
                                    </button>
                                </div>
                            </div>
                            @empty
                            <div class="su-empty"><i class="bi bi-check-circle"></i>No data updates available.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
// Save individual settings group
// ── UX helpers: license show/hide, maintenance confirm, unsaved-changes warning, save loading ──
var wsDirty = false;
document.addEventListener('DOMContentLoaded', function () {
    var lic = document.getElementById('sLicense'), eye = document.getElementById('sLicenseToggle');
    if (lic && eye) eye.addEventListener('click', function () {
        var show = lic.type === 'password';
        lic.type = show ? 'text' : 'password';
        eye.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
        eye.setAttribute('aria-label', show ? 'Hide license key' : 'Show license key');
    });
    var off = document.getElementById('websiteOffline');
    if (off) off.addEventListener('change', function () {
        if (off.checked && !confirm('Put the website in maintenance mode? Visitors will not be able to use the site until you turn it off and save.')) { off.checked = false; }
        var st = document.getElementById('sOfflineState');
        st.textContent = off.checked ? 'Offline' : 'Online';
    });
    document.querySelectorAll('[id$="SettingsForm"]').forEach(function (f) {
        f.addEventListener('input', function () { wsDirty = true; });
        f.addEventListener('change', function () { wsDirty = true; });
    });
    window.addEventListener('beforeunload', function (e) { if (wsDirty) { e.preventDefault(); e.returnValue = ''; } });
});
function wsBusy(btn, on) {
    if (!btn) return;
    if (on) { btn.dataset.html = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving…'; }
    else { btn.disabled = false; if (btn.dataset.html) btn.innerHTML = btn.dataset.html; }
}

function saveSettingsGroup(event, group) {
    event.preventDefault();

    const form = event.target;
    const saveBtn = event.submitter || form.querySelector('[type="submit"]');
    wsBusy(saveBtn, true);
    const formData = new FormData(form);
    
    // Add group to form data
    formData.append('group', group);
    
    fetch('{{ route("admin.settings.website.update") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            wsDirty = false;
            showNotification('Settings saved successfully!', 'success');
            setTimeout(function () { location.reload(); }, 600);
        } else {
            showNotification('Error saving settings: ' + data.message, 'error');
            wsBusy(saveBtn, false);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while saving settings', 'error');
        wsBusy(saveBtn, false);
    });
}

// Save all settings at once
function saveAllSettings() {
    const forms = document.querySelectorAll('[id$="SettingsForm"]');
    let completedForms = 0;
    let totalForms = forms.length;
    let hasErrors = false;
    const allBtn = document.getElementById('saveAllBtn');
    wsBusy(allBtn, true);
    
    forms.forEach(form => {
        const formData = new FormData(form);
        const group = form.id.replace('SettingsForm', '').toLowerCase();
        formData.append('group', group);
        
        fetch('{{ route("admin.settings.website.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            completedForms++;
            if (!data.success) {
                hasErrors = true;
            }
            
            // Check if all forms are completed
            if (completedForms === totalForms) {
                wsBusy(allBtn, false);
                if (!hasErrors) wsDirty = false;
                if (hasErrors) {
                    showNotification('Some settings could not be saved. Please check individual tabs.', 'warning');
                } else {
                    showNotification('All settings saved successfully!', 'success');
                }
            }
        })
        .catch(error => {
            completedForms++;
            hasErrors = true;
            console.error('Error:', error);
            
            if (completedForms === totalForms) {
                showNotification('Error occurred while saving some settings', 'error');
            }
        });
    });
}

// Show notification
function showNotification(message, type = 'success') {
    // You can customize this based on your notification system
    alert(message);
}

// File upload preview
function setupFilePreview(inputId, previewSelector) {
    document.getElementById(inputId).addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector(previewSelector);
                if (preview) {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// Setup file previews when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupFilePreview('logoUpload', '.current-image img');
    setupFilePreview('faviconUpload', '.current-image img');
    setupFilePreview('coverUpload', '.current-image img');
    setupFilePreview('whiteLogoUpload', '#whiteLogoPreview');
});
</script>

@if($updates)
<script>
// ── Database Updates tab: run one migration / seeder per click ──
(function () {
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    var URLS = {
        migrate: @json(route('admin.settings.updates.migrate')),
        mark:    @json(route('admin.settings.updates.mark-done')),
        seed:    @json(route('admin.settings.updates.seed'))
    };
    function post(url, body) {
        return fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(body) })
            .then(function (r) { return r.json().catch(function () { return { ok: false, message: 'Server error (' + r.status + '). Check storage/logs/laravel.log.' }; }); });
    }
    function busy(row, on, label) {
        row.querySelectorAll('button').forEach(function (b) { b.disabled = on; });
        var btn = row.querySelector('.btn-primary, .js-su-seed');
        if (on) { btn.dataset.html = btn.innerHTML; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + label; }
        else if (btn.dataset.html) btn.innerHTML = btn.dataset.html;
    }
    function msg(row, text, isError) { var m = row.querySelector('.su-msg'); m.textContent = text; m.classList.toggle('is-error', !!isError); }
    function bumpCount() {
        var c = document.getElementById('suTabCount'); if (!c) return;
        var n = (+c.textContent || 1) - 1; if (n <= 0) c.remove(); else c.textContent = n;
    }
    function migrationDone(row, text) {
        var st = row.querySelector('.su-state'); st.textContent = 'Done'; st.classList.add('is-done');
        row.querySelector('.su-actions').remove(); msg(row, text, false); row.classList.add('is-done');
        bumpCount();
        if (!document.querySelector('#suMigrations .su-row:not(.is-done)')) document.getElementById('suMigrationsDone').classList.remove('d-none');
    }
    document.querySelectorAll('.js-su-migrate').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('.su-row');
            if (!confirm('Run this database update now?\n\n' + row.dataset.name)) return;
            busy(row, true, 'Running…'); msg(row, '', false);
            post(URLS.migrate, { name: row.dataset.name }).then(function (d) {
                busy(row, false); if (d.ok) migrationDone(row, d.message); else msg(row, d.message, true);
            }).catch(function () { busy(row, false); msg(row, 'Connection error. Please try again.', true); });
        });
    });
    document.querySelectorAll('.js-su-mark').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('.su-row');
            if (!confirm('Mark this update as done WITHOUT running it?\n\nOnly do this if the table or column already exists on this server.')) return;
            busy(row, true, 'Saving…');
            post(URLS.mark, { name: row.dataset.name }).then(function (d) {
                busy(row, false); if (d.ok) migrationDone(row, d.message); else msg(row, d.message, true);
            }).catch(function () { busy(row, false); msg(row, 'Connection error. Please try again.', true); });
        });
    });
    document.querySelectorAll('.js-su-seed').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('.su-row'), again = btn.dataset.ran === '1';
            if (!confirm(again ? 'Run this data update again? Content it added before is reset to the original version.' : 'Add this data to the database now?')) return;
            busy(row, true, 'Running…'); msg(row, '', false);
            post(URLS.seed, { class: row.dataset.class }).then(function (d) {
                busy(row, false);
                if (!d.ok) { msg(row, d.message, true); return; }
                var st = row.querySelector('.su-state'); st.textContent = 'Done · ' + d.ran_at; st.classList.add('is-done');
                if (!again) bumpCount();
                btn.dataset.ran = '1'; btn.classList.remove('btn-primary'); btn.classList.add('btn-light');
                btn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i>Run again'; btn.dataset.html = btn.innerHTML;
                msg(row, 'Data added.', false);
            }).catch(function () { busy(row, false); msg(row, 'Connection error. Please try again.', true); });
        });
    });
})();
</script>
@endif

@endsection

