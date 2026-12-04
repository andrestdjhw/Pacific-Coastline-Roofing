<?php
/**
 * Terms and Conditions (uso del sitio web; no sustituye el contrato de cada proyecto).
 * Incluye el uso de los formularios con EmailJS y Google reCAPTCHA v3.
 * ⚠ Texto base redactado para el proyecto: debe revisarlo el cliente (y su asesor legal) antes del lanzamiento.
 */
get_header();

$c     = pcr_site_config()['contact'];
$email = !empty($c['email']) ? $c['email'] : '';
$phone = !empty($c['phone']) ? $c['phone'] : '';
$mail  = $email ? '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>' : '';
$tel   = $phone ? '<a href="tel:+1' . esc_attr(preg_replace('/\D/', '', $phone)) . '">' . esc_html($phone) . '</a>' : '';
$ext   = function ($url, $label) {
  return '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($label) . '<span class="sr-only"> (opens in a new tab)</span></a>';
};
$privacy = '<a href="' . esc_url(pcr_url('privacy-policy')) . '">Privacy Policy</a>';
?>

<main id="main">
  <?php
  get_template_part('template-parts/legal-page', null, array(
    'title'   => 'Terms and Conditions',
    'intro'   => 'The terms that apply when you use this website and its forms.',
    'updated' => 'December 4, 2026',
    'note'    => 'revisión legal del cliente, razón social, ley aplicable y fecha de vigencia',
    'sections' => array(
      array('id' => 'agreement', 'title' => 'Agreement to these terms', 'html' =>
        '<p>This website is operated by Pacific Coastline Roofing, formerly J.O. Roofing ("we", "us", "our"). By accessing or using it, you agree to these Terms and Conditions and to our ' . $privacy . '. If you do not agree, please do not use the website.</p>'),

      array('id' => 'website-information', 'title' => 'Information on this website', 'html' =>
        '<p>The content on this website is general information about our services, roofing systems and how we work. It is not a quote, an inspection report or professional advice for your specific property.</p>'
        . '<p>Every roof is different. Recommendations, scope, schedule and cost are defined only after an on-site inspection and confirmed in writing. We try to keep the website accurate and current, but we do not guarantee that all content is complete or free of errors, and we may change it at any time.</p>'),

      array('id' => 'no-contract', 'title' => 'Requests are not contracts', 'html' =>
        '<p>Submitting a form, calling or sending us a message does not create a contract or an obligation for either party. Any roofing work is governed by a separate written agreement signed by you and us, which includes its own scope, terms and, where applicable, warranty information. If that agreement conflicts with these terms, the agreement controls.</p>'),

      array('id' => 'forms', 'title' => 'Use of our forms', 'html' =>
        '<p>When you use our contact or inspection forms, you agree to:</p>'
        . '<ul><li>Provide accurate information and only information you have the right to share.</li><li>Attach only files related to your project, free of viruses or harmful code.</li><li>Not use the forms to send spam, advertising or unlawful content.</li></ul>'
        . '<p>By submitting a form, you agree that we may contact you by phone or email about your request.</p>'
        . '<p><strong>Form delivery.</strong> Form submissions are delivered to us by email through EmailJS, a third-party service provided by EmailJS, Inc. Your use of the forms is also subject to the ' . $ext('https://www.emailjs.com/legal/terms-of-service/', 'EmailJS Terms of Service') . ' as they apply to that service.</p>'
        . '<p><strong>Spam protection.</strong> Our forms are protected by Google reCAPTCHA v3. Its use is subject to the Google ' . $ext('https://policies.google.com/privacy', 'Privacy Policy') . ' and ' . $ext('https://policies.google.com/terms', 'Terms of Service') . '. Submissions that reCAPTCHA identifies as likely automated may be blocked. If your request does not go through, please contact us by phone' . ($tel ? ' at ' . $tel : '') . ($mail ? ' or by email at ' . $mail : '') . '.</p>'
        . '<p>We are not responsible for delays or failures in form delivery caused by third-party services, network problems or browser settings.</p>'),

      array('id' => 'acceptable-use', 'title' => 'Acceptable use', 'html' =>
        '<p>You agree not to:</p>'
        . '<ul><li>Use the website in any way that breaks the law or infringes the rights of others.</li><li>Try to gain unauthorized access to the website, its servers or connected systems.</li><li>Interfere with the website’s operation, security or spam protection, or try to bypass reCAPTCHA.</li><li>Collect data from the website with automated tools without our written permission.</li></ul>'),

      array('id' => 'intellectual-property', 'title' => 'Intellectual property', 'html' =>
        '<p>The Pacific Coastline Roofing name, logos, text, graphics and project photos on this website belong to us or are used with permission. You may view and print pages for personal, non-commercial use. Any other use, copying or distribution requires our written permission.</p>'
        . '<p>Manufacturer names and logos belong to their respective owners and are shown to identify products and memberships.</p>'),

      array('id' => 'third-party', 'title' => 'Third-party links and services', 'html' =>
        '<p>This website links to or embeds content from third parties, such as Google Maps, Google reviews through Trustindex, social media profiles and manufacturer websites. We do not control those services and are not responsible for their content, availability or practices. Their own terms and privacy policies apply.</p>'),

      array('id' => 'reviews', 'title' => 'Reviews and feedback', 'html' =>
        '<p>Reviews shown on this website are published by clients on third-party platforms and displayed as they appear there. When you leave a review on Google, Yelp or another platform, that platform’s terms apply.</p>'),

      array('id' => 'disclaimer', 'title' => 'Disclaimer', 'html' =>
        '<p>The website is provided "as is" and "as available". To the extent permitted by law, we disclaim all warranties about the website, express or implied, including that it will be uninterrupted, secure or error-free. This disclaimer applies to the website only and does not affect any warranty included in a written agreement for roofing work.</p>'),

      array('id' => 'liability', 'title' => 'Limitation of liability', 'html' =>
        '<p>To the extent permitted by law, we are not liable for any indirect, incidental or consequential damages arising from your use of, or inability to use, this website or the information on it. Nothing in these terms limits liability that cannot be limited under applicable law.</p>'),

      array('id' => 'governing-law', 'title' => 'Governing law', 'html' =>
        '<p>These terms are governed by the laws of the State of California, without regard to its conflict of law rules.</p>'),

      array('id' => 'changes', 'title' => 'Changes to these terms', 'html' =>
        '<p>We may update these terms from time to time. The date at the top of this page shows when they were last updated. Continuing to use the website after changes are posted means you accept the updated terms.</p>'),

      array('id' => 'contact', 'title' => 'Contact us', 'html' =>
        '<p>Questions about these terms? Contact us:</p>'
        . '<ul>' . ($mail ? '<li>Email: ' . $mail . '</li>' : '') . ($tel ? '<li>Phone: ' . $tel . '</li>' : '') . (!empty($c['address']) ? '<li>Office: ' . esc_html($c['address']) . '</li>' : '') . (!empty($c['license']) ? '<li>' . esc_html($c['license']) . '</li>' : '') . '</ul>'),
    ),
    'related' => array(
      array('label' => 'Privacy Policy', 'url' => pcr_url('privacy-policy')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
      array('label' => 'How We Work', 'url' => pcr_url('our-process')),
    ),
  ));
  ?>
</main>

<?php get_footer();
