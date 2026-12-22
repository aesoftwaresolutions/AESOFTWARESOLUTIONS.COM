<?php /* Template Name: Work */ get_header(); ?>

<div class="page-hero work-page-hero">
    <div class="page-hero__eyebrow">Work</div>
    <h1 class="page-hero__headline">Recent <br><em>websites.</em></h1>
    <p class="page-hero__subtitle" data-reveal-text>A selection of websites we have designed and built.</p>
</div>

<section class="work-section">
    <div class="work-grid">

        <!-- 01: Monarch MVC -->
        <article class="work-card work-card--featured js-fade" style="--delay:0s">
            <div class="work-card__header">
                <span class="work-card__num">01</span>
                <span class="work-card__tag">Health Tech Platform</span>
            </div>
            <a href="https://monarchmvc.com" target="_blank" rel="noopener" aria-label="Visit monarchmvc.com">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/work/monarch-mvc.jpg' ); ?>" alt="Monarch MVC home page" loading="lazy" decoding="async" width="1440" height="900" class="work-card__shot">
            </a>
            <h2 class="work-card__title">Monarch MVC</h2>
            <p class="work-card__desc">A men's health platform with a custom patient portal and provider dashboard, covering patient onboarding, blood testing and treatment plans.</p>
            <ul class="work-card__outcomes">
                <li>Custom patient onboarding and assessment flow</li>
                <li>Provider portal and patient management</li>
                <li>Integrated lab ordering and results dashboard</li>
                <li>Subscription billing with FSA/HSA eligibility</li>
            </ul>
            <div class="work-card__meta">
                <span class="work-card__tech">Web App &middot; Patient Portal &middot; Health Tech</span>
                <a href="https://monarchmvc.com" target="_blank" rel="noopener" class="work-card__link">
                    monarchmvc.com <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </article>

        <!-- 02: Anthony Pioquinto -->
        <article class="work-card js-fade" style="--delay:0.08s">
            <div class="work-card__header">
                <span class="work-card__num">02</span>
                <span class="work-card__tag">Anthony&rsquo;s own site</span>
            </div>
            <a href="https://anthonypioquinto.com" target="_blank" rel="noopener" aria-label="Visit anthonypioquinto.com">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/work/anthony-pioquinto.jpg' ); ?>" alt="Anthony Pioquinto portfolio home page" loading="lazy" decoding="async" width="1440" height="900" class="work-card__shot">
            </a>
            <h2 class="work-card__title">Anthony Pioquinto</h2>
            <p class="work-card__desc">Anthony&rsquo;s own portfolio site, not a client project. Dark editorial design, built to show his real estate lending work, digital projects, and consulting services.</p>
            <ul class="work-card__outcomes">
                <li>Editorial dark theme design with custom typography</li>
                <li>Services and projects showcase sections</li>
                <li>Lead capture and direct contact integration</li>
                <li>Written for real estate and professional audiences</li>
            </ul>
            <div class="work-card__meta">
                <span class="work-card__tech">Portfolio Site &middot; WordPress &middot; Custom Theme</span>
                <a href="https://anthonypioquinto.com" target="_blank" rel="noopener" class="work-card__link">
                    anthonypioquinto.com <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </article>

        <!-- 03: Learn English with Evie -->
        <article class="work-card js-fade" style="--delay:0.16s">
            <div class="work-card__header">
                <span class="work-card__num">03</span>
                <span class="work-card__tag">Creator & Education Brand</span>
            </div>
            <a href="https://learnenglishwithevie.com" target="_blank" rel="noopener" aria-label="Visit learnenglishwithevie.com">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/work/learn-english-with-evie.jpg' ); ?>" alt="Learn English with Evie home page" loading="lazy" decoding="async" width="1440" height="900" class="work-card__shot">
            </a>
            <h2 class="work-card__title">Learn English with Evie</h2>
            <p class="work-card__desc">A custom built brand and marketing site for a UK based English educator, turning YouTube viewers and podcast listeners into paying students. Fast, responsive pages with a clear path from free content to memberships and courses.</p>
            <ul class="work-card__outcomes">
                <li>Custom design system tuned to the creator's brand</li>
                <li>Funnel from video content to membership signups</li>
                <li>Newsletter and lead capture integration</li>
                <li>Mobile first, performance optimised build</li>
            </ul>
            <div class="work-card__meta">
                <span class="work-card__tech">Custom Build &middot; Responsive Design &middot; Education</span>
                <a href="https://learnenglishwithevie.com" target="_blank" rel="noopener" class="work-card__link">
                    learnenglishwithevie.com <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </article>

    </div>
</section>

<section class="work-section work-trades">
    <div class="work-grid work-trades__grid">
        <article class="work-card work-card--featured js-fade" style="--delay:0s">
            <div class="work-card__header">
                <span class="work-card__tag">For owner-run trades</span>
            </div>
            <h2 class="work-card__title">Built for owner-run trades too</h2>
            <p class="work-card__desc">The builds above are not trade case studies, and we do not present them as that. The same stack fits one to three truck crews: cleaning, junk removal, moving, landscaping, pressure washing and pool service.</p>
            <ul class="work-card__outcomes">
                <li>Front Desk answers calls in your business name, texts back missed calls, and sends a summary after every call</li>
                <li>Starter Site from $495</li>
                <li>Contractor Lead System: $570 to start, then $99 a month</li>
            </ul>
            <div class="work-card__meta">
                <a href="<?php echo esc_url( home_url( '/front-desk/' ) ); ?>" class="work-card__link">See Front Desk <span aria-hidden="true">&rarr;</span></a>
                <a href="<?php echo esc_url( home_url( '/contractor-lead-system/' ) ); ?>" class="work-card__link">See the Contractor Lead System <span aria-hidden="true">&rarr;</span></a>
            </div>
        </article>
    </div>
</section>

<section class="work-cta-bar">
    <div class="work-cta-bar__inner">
        <p class="work-cta-bar__text">Have a project in mind? Tell us about it.</p>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--primary">Start a conversation &rarr;</a>
    </div>
</section>

<?php get_footer(); ?>