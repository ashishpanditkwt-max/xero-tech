<?php
/**
 * Front page template.
 *
 * @package xerotech-pro
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="parallax-site" id="top">
    <div class="parallax-layer" aria-hidden="true"></div>
    <img class="parallax-orb orb-left" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/parallax-orb-1.svg'); ?>" alt="" aria-hidden="true" data-parallax-speed="0.08">
    <img class="parallax-orb orb-right" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/parallax-orb-2.svg'); ?>" alt="" aria-hidden="true" data-parallax-speed="0.12">

    <nav class="top-nav glass" aria-label="Primary navigation">
        <a href="#top" class="brand">XeroTech <span>Marketing</span></a>
        <div class="nav-links">
            <a href="#services">Services</a>
            <a href="#workflow">Process</a>
            <a href="#plans">Plans</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <section class="section hero" data-parallax-speed="0.16">
        <div class="hero-grid">
            <div>
                <span class="badge">360° Digital Marketing Agency</span>
                <h1>Digital Marketing Service Website — SEO, Ads, Social & Lead Generation</h1>
                <p>
                    Aapka question sahi hai: "site service provide karegi ya nahi?" Ji haan — yeh website direct service-selling
                    landing page hai. Yahan hum complete digital marketing solutions dete hain: SEO, Google/Meta ads,
                    social media growth, lead generation, content marketing aur automation. Page ka content isi service delivery
                    model ke around structure kiya gaya hai.
                </p>
                <div class="action-row">
                    <button class="btn btn-primary" type="button" data-click-animate="popup">Book Free Audit</button>
                    <button class="btn btn-secondary" type="button" data-click-animate="feather">See Click Animation</button>
                </div>
                <ul class="trust-points" aria-label="Trust indicators">
                    <li>Service-based marketing website (direct inquiry model)</li>
                    <li>Dedicated strategy + execution + reporting team</li>
                    <li>Business niche ke hisaab se custom growth roadmap</li>
                </ul>
            </div>
            <figure class="hero-figure glass" data-parallax-speed="0.2">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-growth.svg'); ?>" alt="Digital marketing growth dashboard illustration">
            </figure>
        </div>
    </section>

    <section class="section" id="services" data-parallax-speed="0.22">
        <h2>Digital Marketing Services We Provide</h2>
        <p>
            Is section mein har service clearly define hai taaki visitor ko exact pata chale hum kya deliver karte hain.
            Aap isko apne packages ke hisaab se edit kar sakte ho.
        </p>
        <div class="services-grid">
            <?php
            $services = [
                'Technical SEO Audit + Error Fixing',
                'On-Page SEO (Title, Meta, H1-H3, Internal Links)',
                'Local SEO (Google Business Profile Ranking)',
                'Google Ads + Meta Ads Campaign Management',
                'Social Media Content Calendar + Posting',
                'Lead Funnel Landing Page + CRO Optimization',
                'Email + WhatsApp Automation Setup',
                'Monthly Analytics Dashboard + Growth Reporting',
            ];

            foreach ($services as $service) :
                ?>
                <article class="service-card glass" data-reveal>
                    <h3><?php echo esc_html($service); ?></h3>
                    <p>Execution-focused delivery with KPI-based optimization and continuous improvement.</p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section" id="workflow" data-parallax-speed="0.28">
        <h2>How We Work (Service Delivery Process)</h2>
        <div class="faq-grid">
            <article class="glass" data-reveal>
                <h3>Step 1: Business Audit</h3>
                <p>Current website, ads, SEO aur audience data ka deep audit karke growth gaps identify karte hain.</p>
            </article>
            <article class="glass" data-reveal>
                <h3>Step 2: Strategy Blueprint</h3>
                <p>30-90 day plan banate hain jisme clear channel priorities, budget split aur expected KPIs hote hain.</p>
            </article>
            <article class="glass" data-reveal>
                <h3>Step 3: Execution + Reporting</h3>
                <p>Campaign launch, weekly optimization aur transparent monthly reporting ke saath scale karte hain.</p>
            </article>
        </div>
    </section>

    <section class="section" id="plans" data-parallax-speed="0.32">
        <h2>Service Plans</h2>
        <div class="metric-wrap plans-wrap">
            <article class="metric glass" data-reveal>
                <strong>Starter</strong>
                <span>Local SEO + Social setup + Basic ads support</span>
            </article>
            <article class="metric glass" data-reveal>
                <strong>Growth</strong>
                <span>SEO + Performance Ads + Funnel Optimization</span>
            </article>
            <article class="metric glass" data-reveal>
                <strong>Scale</strong>
                <span>Multi-channel full-stack digital marketing execution</span>
            </article>
        </div>
    </section>

    <section class="section" id="contact" data-parallax-speed="0.36">
        <h2>Contact for Service Onboarding</h2>
        <div class="seo-checklist glass revealed">
            <h3>Start with Free Consultation</h3>
            <p>Agar aap chahte ho ki yeh website actual lead machine ban kar clients laaye, to contact details yahan daali gayi hain:</p>
            <ul>
                <li>Phone: +91-90000-00000</li>
                <li>Email: growth@xerotechmarketing.com</li>
                <li>WhatsApp: wa.me/919000000000</li>
                <li>Service Timing: Mon-Sat, 10 AM - 7 PM</li>
            </ul>
            <p>Is page ka objective clear hai: visitors ko digital marketing service inquiry mein convert karna.</p>
        </div>
    </section>

    <div class="floating-popup" id="offer-popup" role="status" aria-live="polite">
        ✅ Service inquiry received! Team aapse 24 hours ke andar connect karegi.
    </div>

    <div class="feather-burst" id="feather-burst" aria-hidden="true"></div>
</main>
<?php
get_footer();
