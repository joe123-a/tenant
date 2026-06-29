<?php

use yii\helpers\Url;

$this->title = 'Rental Management for East Africa';
$heroImage = Url::to('@web/web/images/landing-hero-houses.png');
?>

<section class="rf-landing-hero">
    <div class="rf-landing-container">
        <div class="rf-landing-hero-grid">
            <div class="rf-landing-hero-copy">
                <span class="rf-landing-eyebrow"><i class="rf-landing-eyebrow-dot"></i> Built for Uganda &amp; East Africa</span>
                <h1 class="rf-landing-hero-title">
                    Rental management that <em>actually works.</em>
                </h1>
                <p class="rf-landing-hero-lead">
                    Collect rent via Mobile Money, manage tenants and leases, track maintenance, and run reports — all from one professional workspace designed for modern landlords.
                </p>
                <div class="rf-landing-hero-actions">
                    <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-primary rf-landing-btn-lg">
                        Get started free <i class="typcn typcn-arrow-right"></i>
                    </a>
                    <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-outline rf-landing-btn-lg">Sign in</a>
                </div>
                <div class="rf-landing-hero-trust">
                    <div class="rf-landing-trust-item">
                        <strong>MoMo</strong>
                        <span>MTN &amp; Airtel</span>
                    </div>
                    <div class="rf-landing-trust-item">
                        <strong>UGX</strong>
                        <span>Local currency</span>
                    </div>
                    <div class="rf-landing-trust-item">
                        <strong>SMS</strong>
                        <span>Tenant alerts</span>
                    </div>
                </div>
            </div>
            <div class="rf-landing-hero-media">
                <div class="rf-landing-hero-visual">
                    <img src="<?= $heroImage ?>" alt="Modern rental properties and apartment buildings" width="800" height="500" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rf-landing-stats">
    <div class="rf-landing-container">
        <div class="rf-landing-stats-grid">
            <div class="rf-landing-stat">
                <span class="rf-landing-stat-value">500+</span>
                <span class="rf-landing-stat-label">Units managed</span>
            </div>
            <div class="rf-landing-stat">
                <span class="rf-landing-stat-value">UGX 2B+</span>
                <span class="rf-landing-stat-label">Rent tracked</span>
            </div>
            <div class="rf-landing-stat">
                <span class="rf-landing-stat-value">98%</span>
                <span class="rf-landing-stat-label">On-time collections</span>
            </div>
            <div class="rf-landing-stat">
                <span class="rf-landing-stat-value">24/7</span>
                <span class="rf-landing-stat-label">Cloud access</span>
            </div>
        </div>
    </div>
</section>

<section class="rf-landing-section" id="features">
    <div class="rf-landing-container">
        <div class="rf-landing-section-head">
            <span class="rf-landing-eyebrow rf-landing-eyebrow-light">Features</span>
            <h2>Everything you need to run rentals at scale</h2>
            <p>From single-building landlords to growing portfolios — RentFlow keeps properties, people, and payments organized.</p>
        </div>
        <div class="rf-landing-features">
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-business-card"></i></div>
                <h3>Properties &amp; Units</h3>
                <p>Register buildings, track occupancy, and manage every unit with rent amounts, status, and floor details.</p>
            </article>
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-group"></i></div>
                <h3>Tenants &amp; Leases</h3>
                <p>Onboard tenants, create lease agreements, auto-generate monthly payments, and view full rental history.</p>
            </article>
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-credit-card"></i></div>
                <h3>MoMo &amp; Cash Payments</h3>
                <p>Collect via MTN and Airtel Mobile Money or record cash payments. Track arrears and send reminders.</p>
            </article>
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-wrench"></i></div>
                <h3>Maintenance</h3>
                <p>Tenants submit repair requests from their portal. Landlords assign, update status, and resolve issues fast.</p>
            </article>
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-chart-bar"></i></div>
                <h3>Reports &amp; Analytics</h3>
                <p>Income statements, occupancy rates, lease expiry alerts, and arrears reports — export-ready insights.</p>
            </article>
            <article class="rf-landing-feature">
                <div class="rf-landing-feature-icon"><i class="typcn typcn-messages"></i></div>
                <h3>SMS &amp; Notifications</h3>
                <p>Automated tenant credentials, payment confirmations, and in-app alerts keep everyone informed.</p>
            </article>
        </div>
    </div>
</section>

<section class="rf-landing-section rf-landing-section-alt" id="how-it-works">
    <div class="rf-landing-container">
        <div class="rf-landing-section-head">
            <span class="rf-landing-eyebrow rf-landing-eyebrow-light">How it works</span>
            <h2>Up and running in three steps</h2>
            <p>No complicated setup. Add your portfolio, invite tenants, and start collecting rent.</p>
        </div>
        <div class="rf-landing-steps">
            <div class="rf-landing-step">
                <span class="rf-landing-step-num">01</span>
                <h3>Add your properties</h3>
                <p>Create properties and units with rent amounts, occupancy status, and location details.</p>
            </div>
            <div class="rf-landing-step">
                <span class="rf-landing-step-num">02</span>
                <h3>Onboard tenants</h3>
                <p>Register tenants, sign leases digitally, and auto-generate monthly rent schedules.</p>
            </div>
            <div class="rf-landing-step">
                <span class="rf-landing-step-num">03</span>
                <h3>Collect rent</h3>
                <p>Accept MoMo payments or record cash. Tenants pay from their portal — you see everything in real time.</p>
            </div>
        </div>
    </div>
</section>

<section class="rf-landing-section">
    <div class="rf-landing-container">
        <div class="rf-landing-audience-grid">
            <div class="rf-landing-audience rf-landing-audience-landlord">
                    <span class="rf-landing-audience-badge">For Landlords</span>
                    <h3>Run your portfolio like a pro</h3>
                    <ul>
                        <li><i class="typcn typcn-tick"></i> Multi-property dashboard with KPIs</li>
                        <li><i class="typcn typcn-tick"></i> Manager assignments &amp; role access</li>
                        <li><i class="typcn typcn-tick"></i> Arrears tracking &amp; income reports</li>
                        <li><i class="typcn typcn-tick"></i> Subscription plans that scale with units</li>
                    </ul>
                    <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-primary">Open Admin Panel</a>
            </div>
            <div class="rf-landing-audience rf-landing-audience-tenant">
                    <span class="rf-landing-audience-badge">For Tenants</span>
                    <h3>A simple portal for renters</h3>
                    <ul>
                        <li><i class="typcn typcn-tick"></i> Pay rent via Mobile Money</li>
                        <li><i class="typcn typcn-tick"></i> View lease and payment history</li>
                        <li><i class="typcn typcn-tick"></i> Submit maintenance requests</li>
                        <li><i class="typcn typcn-tick"></i> Update profile &amp; emergency contacts</li>
                    </ul>
                    <a href="<?= Url::to(['/portal']) ?>" class="rf-landing-btn rf-landing-btn-outline">Tenant Portal</a>
            </div>
        </div>
    </div>
</section>

<section class="rf-landing-section rf-landing-section-alt" id="pricing">
    <div class="rf-landing-container">
        <div class="rf-landing-section-head">
            <span class="rf-landing-eyebrow rf-landing-eyebrow-light">Pricing</span>
            <h2>Plans that grow with your portfolio</h2>
            <p>Transparent monthly pricing in UGX. No hidden fees.</p>
        </div>
        <div class="rf-landing-pricing">
            <div class="rf-landing-plan">
                <h3>Starter</h3>
                <p class="rf-landing-plan-price">UGX 50,000<small>/mo</small></p>
                <p class="rf-landing-plan-desc">Up to 10 units</p>
                <ul>
                    <li>Properties &amp; tenants</li>
                    <li>MoMo collections</li>
                    <li>Basic reports</li>
                </ul>
                <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-outline w-100">Get started</a>
            </div>
            <div class="rf-landing-plan rf-landing-plan-featured">
                <span class="rf-landing-plan-badge">Most popular</span>
                <h3>Professional</h3>
                <p class="rf-landing-plan-price">UGX 150,000<small>/mo</small></p>
                <p class="rf-landing-plan-desc">Up to 50 units</p>
                <ul>
                    <li>Everything in Starter</li>
                    <li>Manager accounts</li>
                    <li>SMS notifications</li>
                    <li>Advanced analytics</li>
                </ul>
                <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-primary w-100">Get started</a>
            </div>
            <div class="rf-landing-plan">
                <h3>Enterprise</h3>
                <p class="rf-landing-plan-price">Custom</p>
                <p class="rf-landing-plan-desc">Unlimited units</p>
                <ul>
                    <li>Multi-landlord platform</li>
                    <li>Priority support</li>
                    <li>Custom integrations</li>
                </ul>
                <a href="mailto:hello@rentflow.ug" class="rf-landing-btn rf-landing-btn-outline w-100">Contact sales</a>
            </div>
        </div>
    </div>
</section>

<section class="rf-landing-cta">
    <div class="rf-landing-container">
        <div class="rf-landing-cta-inner">
            <div>
                <h2>Ready to modernize your rental business?</h2>
                <p>Join landlords across East Africa who trust RentFlow to manage properties, tenants, and payments.</p>
            </div>
            <div class="rf-landing-cta-actions">
                <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-white rf-landing-btn-lg">Start now — it's free to try</a>
            </div>
        </div>
    </div>
</section>
