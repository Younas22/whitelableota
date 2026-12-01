@extends('common.layout')
@section('content')

<style>
    body { font-family: 'Inter', sans-serif; }

    /* ── Shared tokens (matches home/pricing/features/platform) ── */
    .hp-grad-text { color: #2563eb; }
    .hp-section-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;
        padding: 6px 14px; border-radius: 100px;
        font-size: .72rem; font-weight: 700; letter-spacing: .03em;
    }
    /* Card — same as .hp-pc on pricing */
    .ct-card {
        background: #fff; border: 1.5px solid #e0e7ff; border-radius: 24px;
        padding: 32px 26px; position: relative; overflow: hidden;
        transition: transform .25s, box-shadow .25s, border-color .25s;
        box-shadow: 0 4px 24px rgba(37,99,235,.06);
        display: flex; flex-direction: column;
    }
    .ct-card:hover { transform: translateY(-5px); box-shadow: 0 20px 56px rgba(37,99,235,.13); border-color: #bfdbfe; }

    /* Contact method card — illustrated banner + overlapping icon */
    .ct-mcard {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 22px; overflow: hidden;
        box-shadow: 0 4px 24px rgba(37,99,235,.06);
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }
    .ct-mcard:hover { transform: translateY(-5px); box-shadow: 0 20px 56px rgba(37,99,235,.13); border-color: #bfdbfe; }
    .ct-mcard-banner {
        position: relative; height: 130px;
        background: #dbeafe;
    }
    .ct-mcard-banner::before {
        content: ''; position: absolute; inset: 0;
        background-image: radial-gradient(circle, rgba(37,99,235,.16) 1px, transparent 1px);
        background-size: 20px 20px; opacity: .6;
    }
    .ct-mcard-banner::after {
        content: ''; position: absolute; left: -12%; right: -12%; bottom: -2px; height: 42px;
        background: #fff;
        border-radius: 50%;
        transform: scaleX(1.3);
    }
    .ct-mcard-deco { position: absolute; color: #2563eb; opacity: .32; }
    .ct-mcard-deco-plane { top: 18px; left: 22px; font-size: .95rem; transform: rotate(-18deg); }
    .ct-mcard-deco-pin   { top: 20px; right: 24px; font-size: .85rem; }
    .ct-mcard-deco-beach { bottom: 30px; left: 30px; font-size: .8rem; opacity: .22; }
    .ct-mcard-icon {
        position: absolute; left: 50%; bottom: -30px; transform: translateX(-50%);
        width: 62px; height: 62px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 8px 22px rgba(15,23,42,.16), 0 0 0 6px #fff;
        font-size: 1.4rem; z-index: 3;
    }
    .ct-mcard-body { padding: 42px 24px 26px; text-align: center; }
    .ct-mcard-pill {
        display: inline-flex; align-items: center; gap: 5px;
        background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;
        padding: 3px 10px; border-radius: 100px;
        font-size: .62rem; font-weight: 700; letter-spacing: .03em; margin-bottom: 10px;
    }
    .ct-mcard-title { font-size: 1.1rem; font-weight: 900; color: #111827; margin-bottom: 6px; }
    .ct-mcard-desc { font-size: .78rem; color: #6b7280; line-height: 1.55; margin-bottom: 14px; min-height: 38px; }
    .ct-mcard-detail {
        background: #f8fafc; border: 1px solid #eef2fb; border-radius: 10px;
        padding: 9px 12px; font-size: .84rem; font-weight: 800; margin-bottom: 16px;
    }

    /* Buttons — flat #2563eb, squared corners (matches hp-btn-primary/secondary site-wide) */
    .hp-btn-primary {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: #2563eb; color: #fff !important;
        padding: 13px 26px; border-radius: 0; font-weight: 700; font-size: .87rem;
        text-decoration: none; box-shadow: 0 8px 28px -4px rgba(37,99,235,.40);
        transition: all .22s; border: none; cursor: pointer;
    }
    .hp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 36px -4px rgba(37,99,235,.52); color: #fff !important; }
    .hp-btn-primary:disabled { opacity: .7; cursor: not-allowed; transform: none; }

    .hp-btn-outline {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: #fff; color: #1e3a8a !important; padding: 12px 22px; border-radius: 0;
        font-weight: 600; font-size: .87rem; text-decoration: none;
        border: 1.5px solid #bfdbfe; box-shadow: 0 2px 8px rgba(0,0,0,.05);
        transition: all .22s;
    }
    .hp-btn-outline:hover { border-color: #2563eb; background: #eff6ff; transform: translateY(-2px); color: #1e3a8a !important; }

    .hp-btn-wa {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        background: #16a34a; color: #fff !important; padding: 13px 26px; border-radius: 0;
        font-weight: 700; font-size: .87rem; text-decoration: none;
        box-shadow: 0 8px 28px -4px rgba(22,163,74,.35); transition: all .22s;
    }
    .hp-btn-wa:hover { opacity: .88; transform: translateY(-2px); color: #fff !important; }

    /* Grids */
    .ct-method-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    @media (min-width: 768px) { .ct-method-grid { grid-template-columns: repeat(3,1fr); } }

    .ct-two-col { display: grid; grid-template-columns: 1fr; gap: 24px; align-items: start; }
    @media (min-width: 1024px) { .ct-two-col { grid-template-columns: 1fr 1fr; } }

    .ct-form-grid-2 { display: grid; grid-template-columns: 1fr; gap: 14px; }
    @media (min-width: 640px) { .ct-form-grid-2 { grid-template-columns: 1fr 1fr; } }

    /* Form inputs */
    .ct-label { display: block; font-size: .72rem; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 5px; }
    .ct-input {
        width: 100%; padding: 10px 14px; border: 1.5px solid #e0e7ff; border-radius: 10px;
        font-size: .84rem; color: #111827; outline: none; transition: border-color .18s, box-shadow .18s;
        background: #fff; font-family: 'Inter', sans-serif;
        box-shadow: 0 1px 4px rgba(37,99,235,.04);
    }
    .ct-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.08); }
    .ct-form-msg { display: none; font-size: .8rem; font-weight: 600; padding: 10px 14px; border-radius: 10px; margin-top: 4px; }
    .ct-form-msg.is-ok  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .ct-form-msg.is-err { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Trust / icon badge */
    .hp-icon-box {
        width: 36px; height: 36px; border-radius: 10px; background: #eff6ff;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }

    /* FAQ */
    .ct-faq-item {
        background: #fff; border: 1.5px solid #e0e7ff; border-radius: 16px; overflow: hidden;
        transition: box-shadow .22s, border-color .22s;
    }
    .ct-faq-item:hover { box-shadow: 0 8px 32px rgba(37,99,235,.10); border-color: #bfdbfe; }
    .ct-faq-item details summary { list-style: none; }
    .ct-faq-item details summary::-webkit-details-marker { display: none; }
    .ct-faq-item details[open] .ct-chevron { transform: rotate(180deg); }
    .ct-chevron { transition: transform .25s; flex-shrink: 0; color: #2563eb; }

    /* Help card */
    .hp-help-card {
        background: #fff; border: 1.5px solid #e0e7ff; border-radius: 20px;
        padding: 40px 32px; text-align: center; box-shadow: 0 4px 20px rgba(37,99,235,.05);
    }

    /* Trust bar */
    .hp-trust-bar { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px 32px; }
    .hp-trust-item { display: inline-flex; align-items: center; gap: 7px; font-size: .78rem; color: #4b5563; font-weight: 600; }

    /* Stats */
    .ct-stat-num { font-size: 1.3rem; font-weight: 900; color: #2563eb; }
    .ct-stat-label { font-size: .6rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; }

    /* Divider */
    .hp-divider { height: 1px; background: #eef2fb; margin: 20px 0; }

    /* Office info icon circles */
    .ct-office-icon { width: 42px; height: 42px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; margin-top: 3px; background: #eff6ff; }

    /* CTA strip — flat #2563eb, no gradient (matches hp-cta-section / fp-cta / plt-cta) */
    .ct-cta-strip { background: #2563eb; padding: 64px 16px; position: relative; overflow: hidden; }
    .ct-cta-glow {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
        width: 700px; height: 400px;
        background: radial-gradient(ellipse, rgba(255,255,255,.07) 0%, transparent 65%);
        pointer-events: none;
    }
    .ct-cta-btn {
        display: inline-flex; align-items: center; gap: 7px;
        background: #fff; color: #1e3a8a !important; padding: 14px 28px;
        border-radius: 0; font-size: .9rem; font-weight: 800;
        text-decoration: none; box-shadow: 0 6px 24px rgba(0,0,0,.15);
        transition: all .2s;
    }
    .ct-cta-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(0,0,0,.20); color: #1e3a8a !important; }

    @keyframes hp-pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.35;transform:scale(.65)} }
    .badge-dot { width: 7px; height: 7px; border-radius: 50%; background: #2563eb; display: inline-block; animation: hp-pulse 2s ease-in-out infinite; }

    /* Scroll fade */
    .hp-fade { opacity: 0; transform: translateY(22px); transition: opacity .6s ease, transform .6s ease; }
    .hp-fade.visible { opacity: 1; transform: none; }

    /* Hero background image */
    .ct-hero-bg {
        position: absolute; inset: 0;
        background-image: url('{{ url("public/assets/images/main/features-hero-bg.png") }}');
        background-repeat: no-repeat;
        background-position: center 60%;
        background-size: cover;
    }
    .ct-hero-scrim {
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at center, rgba(255,255,255,.6) 0%, rgba(255,255,255,.25) 50%, rgba(255,255,255,0) 78%);
    }
    @media (max-width: 767px) {
        .ct-hero-bg, .ct-hero-scrim { display: none; }
    }
</style>

<!-- ══ HERO ══════════════════════════════════════════════════════════ -->
<section style="background:linear-gradient(150deg,#f0f5ff 0%,#ffffff 55%,#eef2ff 100%);padding:36px 0 28px;position:relative;overflow:hidden;">
    <div class="ct-hero-bg"></div>
    <div class="ct-hero-scrim"></div>
    <div style="position:absolute;inset:0;background-image:radial-gradient(circle,rgba(30,58,138,.12) 1px,transparent 1px);background-size:36px 36px;opacity:.2;pointer-events:none;"></div>

    <div class="max-w-3xl mx-auto px-6 text-center" style="position:relative;z-index:1;">
        <div class="hp-section-badge mb-3">
            <span class="badge-dot"></span>
            24/7 Support Available
        </div>
        <h1 class="font-black text-gray-900 leading-tight mb-2" style="font-size:clamp(1.6rem,4vw,2.4rem);">
            Get In Touch. <span class="hp-grad-text">With Our Team.</span>
        </h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-6 max-w-xl mx-auto">
            Ready to launch your travel booking platform? Our experts are here to help you get started in 15 minutes!
        </p>

        <div class="flex flex-wrap justify-center gap-6">
            <div class="text-center">
                <div class="ct-stat-num">24/7</div>
                <div class="ct-stat-label">Support</div>
            </div>
            <div class="text-center">
                <div class="ct-stat-num">⚡</div>
                <div class="ct-stat-label">Instant Reply</div>
            </div>
            <div class="text-center">
                <div class="ct-stat-num">💬</div>
                <div class="ct-stat-label">WhatsApp Ready</div>
            </div>
            <div class="text-center">
                <div class="ct-stat-num">👥</div>
                <div class="ct-stat-label">Expert Team</div>
            </div>
        </div>
    </div>
</section>

<!-- ══ CONTACT METHOD CARDS ══════════════════════════════════════════ -->
<section class="py-16" style="background:#fff;">
    <div class="max-w-6xl mx-auto px-6">
        <div class="ct-method-grid hp-fade">

            <!-- WhatsApp -->
            <div class="ct-mcard">
                <div class="ct-mcard-banner">
                    <i class="fas fa-plane ct-mcard-deco ct-mcard-deco-plane"></i>
                    <i class="fas fa-map-marker-alt ct-mcard-deco ct-mcard-deco-pin"></i>
                    <i class="fas fa-umbrella-beach ct-mcard-deco ct-mcard-deco-beach"></i>
                    <div class="ct-mcard-icon" style="background:#dcfce7;">
                        <i class="fab fa-whatsapp" style="color:#16a34a;"></i>
                    </div>
                </div>
                <div class="ct-mcard-body">
                    <div class="ct-mcard-pill">WhatsApp</div>
                    <div class="ct-mcard-title">WhatsApp Support</div>
                    <p class="ct-mcard-desc">Get instant responses on WhatsApp. 24/7 available.</p>
                    <div class="ct-mcard-detail" style="color:#16a34a;">+92 320 7560200</div>
                    <a href="https://wa.me/923207560200?text=Hi, I'm interested in TravelBookingPanel and would like to know more about how to get started. Please let me know the next steps." target="_blank" class="hp-btn-wa" style="width:100%;">
                        <i class="fab fa-whatsapp"></i> Chat Now
                    </a>
                </div>
            </div>

            <!-- Email -->
            <div class="ct-mcard">
                <div class="ct-mcard-banner">
                    <i class="fas fa-plane ct-mcard-deco ct-mcard-deco-plane"></i>
                    <i class="fas fa-map-marker-alt ct-mcard-deco ct-mcard-deco-pin"></i>
                    <i class="fas fa-umbrella-beach ct-mcard-deco ct-mcard-deco-beach"></i>
                    <div class="ct-mcard-icon" style="background:#eff6ff;">
                        <i class="fas fa-envelope" style="color:#2563eb;"></i>
                    </div>
                </div>
                <div class="ct-mcard-body">
                    <div class="ct-mcard-pill">Email</div>
                    <div class="ct-mcard-title">Email Support</div>
                    <p class="ct-mcard-desc">Send detailed questions and get answers within hours.</p>
                    <div class="ct-mcard-detail" style="color:#2563eb;font-size:.76rem;">contact@travelbookingpanel.com</div>
                    <a href="mailto:contact@travelbookingpanel.com?subject=TravelBookingPanel Inquiry" class="hp-btn-primary" style="width:100%;">
                        <i class="fas fa-envelope"></i> Send Email
                    </a>
                </div>
            </div>

            <!-- Phone -->
            <div class="ct-mcard">
                <div class="ct-mcard-banner">
                    <i class="fas fa-plane ct-mcard-deco ct-mcard-deco-plane"></i>
                    <i class="fas fa-map-marker-alt ct-mcard-deco ct-mcard-deco-pin"></i>
                    <i class="fas fa-umbrella-beach ct-mcard-deco ct-mcard-deco-beach"></i>
                    <div class="ct-mcard-icon" style="background:#eff6ff;">
                        <i class="fas fa-phone" style="color:#2563eb;"></i>
                    </div>
                </div>
                <div class="ct-mcard-body">
                    <div class="ct-mcard-pill">Phone</div>
                    <div class="ct-mcard-title">Direct Call</div>
                    <p class="ct-mcard-desc">Speak directly with our experts.</p>
                    <div class="ct-mcard-detail" style="color:#2563eb;">+92 320 7560200</div>
                    <a href="tel:+923207560200" class="hp-btn-primary" style="width:100%;">
                        <i class="fas fa-phone"></i> Call Now
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══ FORM + OFFICE INFO ════════════════════════════════════════════ -->
<section class="py-16" style="background:#f8fafc;">
    <div class="max-w-6xl mx-auto px-6">
        <div class="ct-two-col hp-fade" style="transition-delay:.1s;">

            <!-- Contact Form -->
            <div class="ct-card" style="padding:36px 30px;">
                <h2 class="font-black text-gray-900 mb-1" style="font-size:1.3rem;">Send Us a Message</h2>
                <p style="font-size:.78rem;color:#6b7280;margin-bottom:24px;">We respond within 2 hours, every day.</p>
                <div class="hp-divider" style="margin-top:0;"></div>

                <form id="ctContactForm" style="display:flex;flex-direction:column;gap:14px;">
                    @csrf
                    <div class="ct-form-grid-2">
                        <div>
                            <label class="ct-label">Full Name *</label>
                            <input type="text" name="name" required class="ct-input" placeholder="Enter your name">
                        </div>
                        <div>
                            <label class="ct-label">Email Address *</label>
                            <input type="email" name="email" required class="ct-input" placeholder="your@email.com">
                        </div>
                    </div>

                    <div class="ct-form-grid-2">
                        <div>
                            <label class="ct-label">Phone Number</label>
                            <input type="tel" name="phone" class="ct-input" placeholder="+92 300 1234567">
                        </div>
                        <div>
                            <label class="ct-label">I'm Interested In</label>
                            <select name="service" class="ct-input">
                                <option value="">Select an option</option>
                                <option value="Pricing & Packages">Pricing & Packages</option>
                                <option value="Live Demo Request">Live Demo Request</option>
                                <option value="Technical Support">Technical Support</option>
                                <option value="Partnership / Reseller">Partnership / Reseller</option>
                                <option value="General Inquiry">General Inquiry</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="ct-label">Subject *</label>
                        <input type="text" name="subject" required class="ct-input" placeholder="How can we help?">
                    </div>

                    <div>
                        <label class="ct-label">Message *</label>
                        <textarea name="message" required rows="4" class="ct-input" style="resize:none;" placeholder="Tell us your requirements..."></textarea>
                    </div>

                    <div id="ctFormMsg" class="ct-form-msg"></div>

                    <button type="submit" class="hp-btn-primary" style="width:100%;padding:14px;font-size:.9rem;">
                        <i class="fas fa-paper-plane"></i> <span class="ct-submit-text">Send Message</span>
                    </button>
                    <p style="font-size:.7rem;color:#9ca3af;text-align:center;">We'll get back to you within 2 hours!</p>
                </form>
            </div>

            <!-- Office Info + Map -->
            <div style="display:flex;flex-direction:column;gap:20px;">

                <!-- Office Card -->
                <div class="ct-card" style="padding:32px 26px;">
                    <h3 class="font-black text-gray-900 mb-1" style="font-size:1.1rem;">Our Office</h3>
                    <p style="font-size:.75rem;color:#9ca3af;margin-bottom:20px;">Find us, call us, or write to us.</p>
                    <div class="hp-divider" style="margin-top:0;"></div>

                    <div style="display:flex;flex-direction:column;gap:18px;">

                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div class="ct-office-icon">
                                <i class="fas fa-map-marker-alt" style="color:#2563eb;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:3px;">Address</div>
                                <p style="font-size:.82rem;color:#374151;font-weight:500;line-height:1.55;">123 Tech Hub, DHA Phase 5<br>Lahore, Punjab 54000<br>Pakistan</p>
                            </div>
                        </div>

                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div class="ct-office-icon">
                                <i class="fas fa-clock" style="color:#2563eb;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:3px;">Business Hours</div>
                                <p style="font-size:.82rem;color:#374151;font-weight:500;line-height:1.55;">Monday - Sunday: 24/7<br>Online Support Available</p>
                            </div>
                        </div>

                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div class="ct-office-icon">
                                <i class="fas fa-globe" style="color:#2563eb;font-size:.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-size:.72rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;margin-bottom:3px;">Languages</div>
                                <p style="font-size:.82rem;color:#374151;font-weight:500;">English, Urdu, Hindi, Punjabi, Arabic</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Map -->
                <div style="border-radius:20px;overflow:hidden;border:1.5px solid #e0e7ff;height:260px;box-shadow:0 4px 24px rgba(37,99,235,.06);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3402.036827056658!2d74.35874031543219!3d31.520370681339745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190435f40abf6b%3A0x7ab3d12d96dc4b0!2sDHA%20Phase%205%2C%20Lahore%2C%20Punjab%2C%20Pakistan!5e0!3m2!1sen!2s!4v1647123456789!5m2!1sen!2s"
                        width="100%" height="100%" style="border:0;display:block;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ══ FAQ ═══════════════════════════════════════════════════════════ -->
<section class="py-16" style="background:#fff;">
    <div style="max-width:760px;margin:0 auto;padding:0 24px;">

        <div class="text-center mb-10 hp-fade">
            <div class="hp-section-badge mb-3">
                <i class="fas fa-question-circle" style="color:#2563eb;font-size:.7rem;"></i>
                Common Questions
            </div>
            <h2 class="font-black text-gray-900 mb-2" style="font-size:clamp(1.4rem,3.5vw,2rem);">Frequently Asked Questions</h2>
            <p style="font-size:.82rem;color:#6b7280;">Get answers to the most common questions about TravelBookingPanel.</p>
        </div>

        <div class="hp-fade" style="display:flex;flex-direction:column;gap:10px;transition-delay:.1s;">

            @php $faqs = [
                ['q' => 'Is the Umrah booking module included?',
                 'a' => '<strong>Yes, absolutely!</strong> The Umrah booking module is fully included in your purchase. You can create complete Umrah packages with Makkah & Madinah hotels, ground transport, flights, and visa assistance. It\'s perfect for Umrah agents serving pilgrims from anywhere in the world.'],
                ['q' => 'Is Arabic RTL (right-to-left) fully supported?',
                 'a' => '<strong>Yes, 100%!</strong> Arabic is one of our supported languages with full RTL support. When a customer selects Arabic, the entire portal layout flips to right-to-left — text, navigation, forms, everything. This is essential for serving Middle East markets and Muslim customers worldwide.'],
                ['q' => 'Can I control prices differently for each currency?',
                 'a' => '<strong>Yes!</strong> You have full control over pricing per currency. Set different markups for USD, SAR, GBP, EUR, or any supported currency. This lets you charge premium prices in high-income markets while staying competitive in price-sensitive regions.'],
                ['q' => 'Can I create and sell my own tour packages?',
                 'a' => '<strong>Absolutely!</strong> The tour module lets you create unlimited custom tour packages. Build group tours with fixed departures or tailor-made itineraries. Add photos, descriptions, inclusions, and set your own prices. Perfect for selling weekend getaways, honeymoon packages, or grand adventures.'],
                ['q' => 'Is this suitable for Middle East travel agents?',
                 'a' => '<strong>Designed for it!</strong> With full Arabic RTL support, an Umrah booking module, SAR/AED currency support, and the ability to serve customers in Arabic and other regional languages — this platform is perfect for agents in Saudi Arabia, UAE, Kuwait, Qatar, and the wider Middle East.'],
                ['q' => 'What about updates and support after purchase?',
                 'a' => '<strong>Lifetime included!</strong> Your one-time payment includes lifetime updates and 24/7 expert support. We continuously improve the platform with new features, security patches, and enhancements — and you get it all at no extra cost. Our support team is available around the clock to help you succeed.'],
                ['q' => 'Do I need technical skills to set this up?',
                 'a' => '<strong>No technical skills needed!</strong> We handle the complete setup for you. Just provide your logo, colors, and domain — and we\'ll have your platform ready in 15 minutes. The admin panel is designed to be simple enough that anyone can manage it without coding knowledge.'],
                ['q' => 'Is there a money-back guarantee?',
                 'a' => '<strong>Yes, 30 days!</strong> We offer a 30-day money-back guarantee. If you\'re not completely satisfied with TravelBookingPanel, contact us within 30 days for a full refund. No questions asked. We\'re confident you\'ll love it.'],
            ]; @endphp

            @foreach($faqs as $faq)
            <div class="ct-faq-item">
                <details>
                    <summary style="display:flex;align-items:center;justify-content:space-between;padding:18px 22px;cursor:pointer;">
                        <span style="font-size:.87rem;font-weight:700;color:#111827;padding-right:14px;">{{ $faq['q'] }}</span>
                        <i class="fas fa-chevron-down ct-chevron" style="font-size:.72rem;"></i>
                    </summary>
                    <div style="padding:0 22px 18px;font-size:.81rem;color:#4b5563;line-height:1.65;">{!! $faq['a'] !!}</div>
                </details>
            </div>
            @endforeach

        </div>

        <!-- Still have questions -->
        <div class="hp-help-card mt-10 hp-fade" style="transition-delay:.15s;">
            <h3 class="font-black text-gray-900 mb-2" style="font-size:1.15rem;">Still Have Questions?</h3>
            <p style="font-size:.8rem;color:#6b7280;max-width:340px;margin:0 auto 22px;line-height:1.6;">
                Get answers to the most common questions about TravelBookingPanel.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="https://wa.me/923207560200?text=Hi, I'm interested in TravelBookingPanel and would like to know more about how to get started. Please let me know the next steps." target="_blank" class="hp-btn-wa">
                    <i class="fab fa-whatsapp"></i> Chat With Us
                </a>
                <a href="{{ route('contact') }}" class="hp-btn-outline">
                    <i class="fas fa-calendar-check" style="color:#2563eb;"></i> Schedule Demo
                </a>
            </div>
        </div>

    </div>
</section>

<!-- ══ TRUST BAR ═════════════════════════════════════════════════════ -->
<section style="padding:28px 24px;background:#f8fafc;border-top:1px solid #eef2fb;">
    <div class="max-w-5xl mx-auto">
        <div class="hp-trust-bar">
            <div class="hp-trust-item">
                <div style="width:28px;height:28px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-clock" style="font-size:11px;color:#2563eb;"></i>
                </div>
                24/7 Support
            </div>
            <div class="hp-trust-item">
                <div style="width:28px;height:28px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-reply" style="font-size:11px;color:#2563eb;"></i>
                </div>
                Instant Reply
            </div>
            <div class="hp-trust-item">
                <div style="width:28px;height:28px;border-radius:8px;background:#dcfce7;display:flex;align-items:center;justify-content:center;">
                    <i class="fab fa-whatsapp" style="font-size:11px;color:#16a34a;"></i>
                </div>
                WhatsApp Ready
            </div>
            <div class="hp-trust-item">
                <div style="width:28px;height:28px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-users" style="font-size:11px;color:#2563eb;"></i>
                </div>
                Expert Team
            </div>
            <div class="hp-trust-item">
                <div style="width:28px;height:28px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-shield-alt" style="font-size:11px;color:#2563eb;"></i>
                </div>
                30-Day Guarantee
            </div>
        </div>
    </div>
</section>

<!-- ══ BOTTOM CTA STRIP ══════════════════════════════════════════════ -->
<section class="ct-cta-strip">
    <div class="ct-cta-glow"></div>
    <div style="max-width:680px;margin:0 auto;text-align:center;position:relative;z-index:1;">
        <h2 class="font-black text-white mb-3" style="font-size:clamp(1.4rem,3.5vw,2rem);">Ready to Get Started?</h2>
        <p style="font-size:.88rem;color:#bfdbfe;margin-bottom:24px;line-height:1.6;">
            Join 500+ travel businesses who launched their OTA platform with us.
        </p>
        <a href="{{ route('contact') }}" class="ct-cta-btn">
            <i class="fas fa-layer-group" style="font-size:.85rem;"></i>
            Pricing & Packages
        </a>
    </div>
</section>

<script>
    /* ===== Contact form (AJAX submit) ===== */
    (function() {
        const form = document.getElementById('ctContactForm');
        if (!form) return;
        const msg = document.getElementById('ctFormMsg');
        const btn = form.querySelector('button[type="submit"]');
        const btnText = form.querySelector('.ct-submit-text');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            btn.disabled = true;
            btnText.textContent = 'Sending…';
            msg.style.display = 'none';

            fetch('{{ route('contact.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || form.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: form.name.value.trim(),
                    email: form.email.value.trim(),
                    phone: form.phone.value.trim(),
                    service: form.service.value,
                    subject: form.subject.value.trim(),
                    message: form.message.value.trim()
                })
            })
            .then(r => r.json().then(data => ({ ok: r.ok, data })))
            .then(({ ok, data }) => {
                msg.style.display = 'block';
                if (ok && data.success) {
                    msg.textContent = data.message;
                    msg.className = 'ct-form-msg is-ok';
                    form.reset();
                } else {
                    const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                    msg.textContent = firstError || data.message || 'Something went wrong. Please try again.';
                    msg.className = 'ct-form-msg is-err';
                }
            })
            .catch(() => {
                msg.style.display = 'block';
                msg.textContent = 'Something went wrong. Please try again.';
                msg.className = 'ct-form-msg is-err';
            })
            .finally(() => {
                btn.disabled = false;
                btnText.textContent = 'Send Message';
            });
        });
    })();

    /* ===== Scroll Fade Animations ===== */
    (function() {
        const obs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.hp-fade').forEach(el => obs.observe(el));
    })();
</script>

@endsection
