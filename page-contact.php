<?php
/**
 * Contact & Lead Capture (brief p. 27). El formulario es el componente React ContactForm.
 */
get_header(); ?>

<main id="main">
  <section class="bg-surface">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 md:grid-cols-12 md:py-28">
      <div class="md:col-span-5">
        <p class="text-sm font-semibold uppercase tracking-widest text-ink-muted">Request an Estimate</p>
        <h1 class="mt-3 text-4xl font-semibold tracking-tight text-balance text-ink md:text-5xl">Tell Us About Your Roofing Project</h1>
        <p class="mt-6 text-lg leading-relaxed text-ink-muted">Share a few details about your property and roofing needs. Our team will review your request and discuss the next steps with you.</p>
      </div>
      <div class="md:col-span-7">
        <div id="pcr-contact-form" class="rounded-lg border border-line bg-white p-6 md:p-10">
          <noscript><p class="text-ink-muted">Please enable JavaScript to submit the estimate form.</p></noscript>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer();
