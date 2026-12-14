<?php
/*
Template Name: Health Packages Page
*/
?>

<?php get_header(); ?>






    <!-- Health Packages -->
    <?php
        $packages_img = get_template_directory_uri() . '/assets/images/health-packages/';
        $packages_appointment = get_field('appointment_button', 'option');
        $packages_contact = get_field('contact', 'option');
        $packages_phone = $packages_contact[0]['phone_number'] ?? '';
    ?>
    <section class="swf-packages-section" id="health-packages">
        <div class="swf-packages-container">
            <div class="swf-doctors-heading swf-packages-heading">
                <span class="swf-doctors-eyebrow"><span></span>HEALTH PACKAGES<span></span></span>
                <h2>Preventive Health Checkups for Every Stage of Life</h2>
                <p>Empower yourself with the right health professional by your side. Each package brings together specialist consultations and lab tests, planned around your age, gender and health needs.</p>
            </div>

            <div class="swf-packages-grid">

                <article class="swf-package-card" style="--swf-pkg-accent: #ea5a91; --swf-pkg-tint: #fde8f0;">
                    <a href="<?php echo esc_url(home_url('/health-package/well-women-health-checkup/')); ?>" class="swf-package-card__media" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo esc_url($packages_img . 'well-women-health-checkup.svg'); ?>" alt="" width="640" height="420" loading="lazy">
                    </a>
                    <span class="swf-package-card__tag"><i class="fas fa-venus" aria-hidden="true"></i>For Women</span>
                    <div class="swf-package-card__body">
                        <h3><a href="<?php echo esc_url(home_url('/health-package/well-women-health-checkup/')); ?>">Well Women Health Checkup</a></h3>
                        <p>A complete check-up for women, with a gynaecologist's breast and pelvic examination, scans and specialist reviews.</p>
                        <ul class="swf-package-card__meta">
                            <li><i class="fas fa-user-md" aria-hidden="true"></i>7 Consultations</li>
                            <li><i class="fas fa-vials" aria-hidden="true"></i>6 Test Profiles</li>
                        </ul>
                        <ul class="swf-package-card__highlights">
                            <li>Gynaecology Check</li>
                            <li>Pap Smear</li>
                            <li>USG Breast</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/health-package/well-women-health-checkup/')); ?>" class="swf-read-more swf-package-card__btn">
                            <span>View Package</span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article class="swf-package-card" style="--swf-pkg-accent: #24aae1; --swf-pkg-tint: #e3f4fc;">
                    <a href="<?php echo esc_url(home_url('/health-package/basic-checkup-men/')); ?>" class="swf-package-card__media" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo esc_url($packages_img . 'basic-checkup-men.svg'); ?>" alt="" width="640" height="420" loading="lazy">
                    </a>
                    <span class="swf-package-card__tag"><i class="fas fa-mars" aria-hidden="true"></i>For Men</span>
                    <div class="swf-package-card__body">
                        <h3><a href="<?php echo esc_url(home_url('/health-package/basic-checkup-men/')); ?>">Basic Checkup Men</a></h3>
                        <p>Heart, blood sugar, kidney, liver and prostate screening, reviewed by a cardiologist and family physician.</p>
                        <ul class="swf-package-card__meta">
                            <li><i class="fas fa-user-md" aria-hidden="true"></i>7 Consultations</li>
                            <li><i class="fas fa-vials" aria-hidden="true"></i>6 Test Profiles</li>
                        </ul>
                        <ul class="swf-package-card__highlights">
                            <li>Echo &amp; TMT</li>
                            <li>PSA</li>
                            <li>Chest X-Ray</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/health-package/basic-checkup-men/')); ?>" class="swf-read-more swf-package-card__btn">
                            <span>View Package</span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article class="swf-package-card" style="--swf-pkg-accent: #d8901a; --swf-pkg-tint: #fdf1d8;">
                    <a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-gold/')); ?>" class="swf-package-card__media" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo esc_url($packages_img . 'healthy-ageing-package-gold.svg'); ?>" alt="" width="640" height="420" loading="lazy">
                    </a>
                    <span class="swf-package-card__tag"><i class="fas fa-medal" aria-hidden="true"></i>Seniors &middot; Gold</span>
                    <div class="swf-package-card__body">
                        <h3><a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-gold/')); ?>">Healthy Ageing Package (Gold)</a></h3>
                        <p>An essential check-up for older adults, led by a geriatrician, with heart, diabetes, kidney and liver screening.</p>
                        <ul class="swf-package-card__meta">
                            <li><i class="fas fa-user-md" aria-hidden="true"></i>5 Consultations</li>
                            <li><i class="fas fa-vials" aria-hidden="true"></i>6 Test Profiles</li>
                        </ul>
                        <ul class="swf-package-card__highlights">
                            <li>Geriatric Consultation</li>
                            <li>Echo</li>
                            <li>Diet Counselling</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-gold/')); ?>" class="swf-read-more swf-package-card__btn">
                            <span>View Package</span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article class="swf-package-card" style="--swf-pkg-accent: #5b6b8c; --swf-pkg-tint: #e6eaf4;">
                    <a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-platinum/')); ?>" class="swf-package-card__media" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo esc_url($packages_img . 'healthy-ageing-package-platinum.svg'); ?>" alt="" width="640" height="420" loading="lazy">
                    </a>
                    <span class="swf-package-card__tag"><i class="fas fa-crown" aria-hidden="true"></i>Seniors &middot; Platinum</span>
                    <div class="swf-package-card__body">
                        <h3><a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-platinum/')); ?>">Healthy Ageing Package (Platinum)</a></h3>
                        <p>Our most complete senior package, adding a DEXA bone scan, TMT, thyroid test and a full medication review.</p>
                        <ul class="swf-package-card__meta">
                            <li><i class="fas fa-user-md" aria-hidden="true"></i>10 Consultations</li>
                            <li><i class="fas fa-vials" aria-hidden="true"></i>6 Test Profiles</li>
                        </ul>
                        <ul class="swf-package-card__highlights">
                            <li>DEXA Scan</li>
                            <li>Echo &amp; TMT</li>
                            <li>Medication Review</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/health-package/healthy-ageing-package-platinum/')); ?>" class="swf-read-more swf-package-card__btn">
                            <span>View Package</span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article class="swf-package-card" style="--swf-pkg-accent: #079fb7; --swf-pkg-tint: #dff6f3;">
                    <a href="<?php echo esc_url(home_url('/health-package/little-champ-health-check/')); ?>" class="swf-package-card__media" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo esc_url($packages_img . 'little-champ-health-check.svg'); ?>" alt="" width="640" height="420" loading="lazy">
                    </a>
                    <span class="swf-package-card__tag"><i class="fas fa-child" aria-hidden="true"></i>For Children</span>
                    <div class="swf-package-card__body">
                        <h3><a href="<?php echo esc_url(home_url('/health-package/little-champ-health-check/')); ?>">Little Champ Health Check</a></h3>
                        <p>Reviews your child's growth and development, with paediatric, dental, hearing, vision and speech assessments.</p>
                        <ul class="swf-package-card__meta">
                            <li><i class="fas fa-user-md" aria-hidden="true"></i>8 Consultations</li>
                            <li><i class="fas fa-vials" aria-hidden="true"></i>4 Test Profiles</li>
                        </ul>
                        <ul class="swf-package-card__highlights">
                            <li>Paediatric Exam</li>
                            <li>Hearing &amp; Vision</li>
                            <li>Speech Therapy</li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/health-package/little-champ-health-check/')); ?>" class="swf-read-more swf-package-card__btn">
                            <span>View Package</span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <!-- Help card: fills the sixth grid slot, reuses the header appointment button and first phone number -->
                <aside class="swf-package-help">
                    <span class="swf-package-help__icon"><i class="fas fa-notes-medical" aria-hidden="true"></i></span>
                    <h3>Not sure which package is right for you?</h3>
                    <p>Talk to our care team. We'll help you choose a check-up for your age, health history and goals.</p>
                    <div class="swf-package-help__actions">
                        <?php
                            if($packages_appointment && $packages_appointment['url']) :
                                echo '<a href="'.esc_url($packages_appointment['url']).'" target="'.esc_attr($packages_appointment['target'] ?: '_self').'" class="swf-read-more swf-package-help__btn">
                                        <span>'.esc_html(trim($packages_appointment['title']) ?: __('Book an Appointment', 'spwellfort')).'</span>
                                        <i class="icon-arrow-right" aria-hidden="true"></i>
                                    </a>';
                            endif;

                            if($packages_phone) :
                                echo '<a href="tel:'.esc_attr(preg_replace('/[^0-9+]/', '', $packages_phone)).'" class="swf-package-help__call">
                                        <i class="fas fa-phone-alt" aria-hidden="true"></i>'.esc_html($packages_phone).'
                                    </a>';
                            endif;
                        ?>
                    </div>
                </aside>

            </div>
        </div>
    </section>







<?php get_footer(); ?>