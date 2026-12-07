<?php
/**
 * Privacy Policy.
 * Describe lo que el sitio hace hoy y lo que se va a implementar en los formularios:
 *  - EmailJS (EmailJS, Inc.) para entregar por correo los mensajes de los formularios.
 *  - Google reCAPTCHA v3 para proteger los formularios contra spam y abuso.
 * También cubre los servicios de terceros que ya carga el sitio: mapa de Google, reseñas de Google vía Trustindex.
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
?>

<main id="main">
  <?php
  get_template_part('template-parts/legal-page', null, array(
    'title'   => 'Privacy Policy',
    'intro'   => 'How Pacific Coastline Roofing collects, uses and protects the information you share with us through this website.',
    'updated' => 'December 4, 2026',
    'note'    => 'revisión legal del cliente, razón social y fecha de vigencia',
    'sections' => array(
      array('id' => 'who-we-are', 'title' => 'Who we are', 'html' =>
        '<p>This website is operated by Pacific Coastline Roofing, formerly J.O. Roofing ("we", "us", "our"), a residential and commercial roofing contractor serving the San Francisco Bay Area.</p>'
        . '<p>This policy explains what information we collect when you visit this website or contact us through it, how we use it and the choices you have. By using this website, you acknowledge the practices described here.</p>'),

      array('id' => 'information-we-collect', 'title' => 'Information we collect', 'html' =>
        '<p><strong>Information you give us.</strong> When you request an inspection or send us a message, we collect the information you enter in the form:</p>'
        . '<ul><li>Your name, email address and phone number.</li><li>Your property location (address or ZIP code) and property type.</li><li>The service you’re interested in and the details you share about your roof or project.</li><li>For commercial requests: company name, role, property type, timeline and any specifications file you choose to attach.</li></ul>'
        . '<p><strong>Information collected automatically.</strong> Like most websites, our hosting provider records basic technical data such as IP address, browser type, pages visited and the date and time of the visit. Our forms also use Google reCAPTCHA v3, described below, which collects device and interaction data to tell people and automated programs apart.</p>'
        . '<p><strong>Information from calls and emails.</strong> If you call or email us, we keep the information you share so we can respond and follow up on your request.</p>'),

      array('id' => 'how-we-use-it', 'title' => 'How we use your information', 'html' =>
        '<ul><li>To respond to your request, schedule an inspection and prepare a scope of work.</li><li>To communicate with you about your project before, during and after the work.</li><li>To keep project records, such as photos, materials and documents.</li><li>To protect our forms and website from spam, fraud and abuse.</li><li>To maintain and improve the website.</li><li>To comply with legal obligations.</li></ul>'
        . '<p>We don’t use the information you submit through our forms for purposes unrelated to your request without your consent.</p>'),

      array('id' => 'emailjs', 'title' => 'Form delivery with EmailJS', 'html' =>
        '<p>Our contact and inspection forms use EmailJS, a service provided by EmailJS, Inc., to deliver your submission to our inbox as an email. When you send a form, the information you entered is transmitted from your browser to EmailJS, which processes it to send the message to us.</p>'
        . '<p>EmailJS acts as a service provider for this purpose. It may keep a record of the messages sent through our account according to its own policies and our account settings. You can read how EmailJS handles data in the ' . $ext('https://www.emailjs.com/legal/privacy-policy/', 'EmailJS Privacy Policy') . '.</p>'
        . '<p>If you prefer not to use the form, you can contact us directly by phone' . ($tel ? ' at ' . $tel : '') . ($mail ? ' or by email at ' . $mail : '') . '.</p>'),

      array('id' => 'recaptcha', 'title' => 'Spam protection with Google reCAPTCHA v3', 'html' =>
        '<p>This website uses Google reCAPTCHA v3, a service provided by Google LLC, to protect our forms from spam and automated abuse. reCAPTCHA v3 runs in the background, without a checkbox or a puzzle, and gives each interaction a score that helps us tell whether it comes from a person or an automated program.</p>'
        . '<p>To do this, reCAPTCHA collects hardware and software information, such as device and browser data, IP address and how you interact with the page, and sends it to Google for analysis. reCAPTCHA may also set or read cookies in your browser.</p>'
        . '<p>This site is protected by reCAPTCHA and the Google ' . $ext('https://policies.google.com/privacy', 'Privacy Policy') . ' and ' . $ext('https://policies.google.com/terms', 'Terms of Service') . ' apply.</p>'),

      array('id' => 'third-party-content', 'title' => 'Other third-party content', 'html' =>
        '<ul><li><strong>Google Maps.</strong> Some pages include an embedded Google map of our office and service area. When the map loads, Google may collect data under its own privacy policy.</li>'
        . '<li><strong>Google reviews.</strong> Client reviews are displayed through a widget provided by Trustindex, which loads review content and images from its servers. See the ' . $ext('https://www.trustindex.io/privacy-policy/', 'Trustindex Privacy Policy') . '.</li>'
        . '<li><strong>Social media and review sites.</strong> Links to Facebook, YouTube, Yelp, Google and other platforms take you to those services, which have their own privacy policies.</li></ul>'
        . '<p>We are not responsible for the privacy practices of third-party websites or services. We recommend reviewing their policies.</p>'),

      array('id' => 'cookies', 'title' => 'Cookies and similar technologies', 'html' =>
        '<p>This website uses a small number of technologies that store information in your browser:</p>'
        . '<ul><li>Cookies set by Google reCAPTCHA to protect our forms.</li><li>Cookies or local storage set by embedded third-party content, such as Google Maps and the reviews widget.</li>' . (apply_filters('pcr_has_analytics', false) ? '<li>Cookies set by Google Analytics, through Google Tag Manager, to measure how the site is used, such as page visits, calls and inspection requests. You can turn them off in Cookie Settings.</li>' : '') . '<li>A session value that remembers whether you already saw our chat assistant’s greeting. It contains no personal information and is cleared when you close the browser.</li><li>A value saved in your browser that remembers you already saw our welcome message, so it isn’t shown again. It contains no personal information, and you can remove it by clearing your browser’s site data.</li></ul>'
        . '<p><strong>Your choices.</strong> Use <a href="#cookie-settings" data-cookie-settings>Cookie Settings</a>, also linked in the footer of every page, to turn maps and reviews on or off. When they are off, those sections show a notice instead, and nothing is loaded from Google or Trustindex unless you choose to load it. Strictly necessary items, such as remembering your choices and protecting our forms, are always on.</p>'
        . '<p>You can also block or delete cookies in your browser settings. If you block cookies required by reCAPTCHA, our forms may not work and you can contact us by phone or email instead.</p>'),

      array('id' => 'sharing', 'title' => 'How we share information', 'html' =>
        '<p>We do not sell your personal information. We share it only as needed to run our business and respond to you:</p>'
        . '<ul><li>With service providers that help us operate the website and our communications, such as our hosting provider, EmailJS and Google reCAPTCHA.</li><li>With suppliers, inspectors or authorities when needed to carry out a project you hired us for, such as permits and inspections.</li><li>When required by law, or to protect our rights, our clients and the public.</li><li>In connection with a merger, sale or transfer of the business, subject to this policy.</li></ul>'),

      array('id' => 'retention', 'title' => 'How long we keep information', 'html' =>
        '<p>We keep the information you send us for as long as needed to respond to your request, carry out and document any work you hire us for, and meet our legal, tax and warranty record-keeping obligations. When it’s no longer needed, we delete it or keep it in a form that no longer identifies you.</p>'),

      array('id' => 'security', 'title' => 'Security', 'html' =>
        '<p>We use reasonable administrative, technical and physical measures to protect your information, and this website is served over an encrypted connection. No method of transmission or storage is completely secure, so we cannot guarantee absolute security.</p>'),

      array('id' => 'california-rights', 'title' => 'Your California privacy rights', 'html' =>
        '<p>If you are a California resident, you may have rights under California privacy law, including the California Consumer Privacy Act as amended. Depending on how the law applies to us, these may include the right to:</p>'
        . '<ul><li>Know what personal information we collect, use and disclose.</li><li>Request a copy of your personal information.</li><li>Request that we correct inaccurate information.</li><li>Request that we delete your personal information, subject to legal exceptions.</li><li>Not be treated differently for exercising these rights.</li></ul>'
        . '<p>We do not sell personal information and do not share it for cross-context behavioral advertising. To make a request, contact us using the details below. We may need to confirm your identity before responding.</p>'),

      array('id' => 'children', 'title' => 'Children’s privacy', 'html' =>
        '<p>This website is intended for property owners and managers. It is not directed to children under 16, and we do not knowingly collect personal information from them.</p>'),

      array('id' => 'changes', 'title' => 'Changes to this policy', 'html' =>
        '<p>We may update this policy as our website or services change. The date at the top of this page shows when it was last updated. Changes take effect when they are posted.</p>'),

      array('id' => 'contact', 'title' => 'Contact us', 'html' =>
        '<p>If you have questions about this policy or want to exercise your privacy rights, contact us:</p>'
        . '<ul>' . ($mail ? '<li>Email: ' . $mail . '</li>' : '') . ($tel ? '<li>Phone: ' . $tel . '</li>' : '') . (!empty($c['address']) ? '<li>Office: ' . esc_html($c['address']) . '</li>' : '') . '</ul>'),
    ),
    'related' => array(
      array('label' => 'Terms and Conditions', 'url' => pcr_url('terms-and-conditions')),
      array('label' => 'Contact', 'url' => pcr_url('contact')),
      array('label' => 'Resources & FAQs', 'url' => pcr_url('resources')),
    ),
  ));
  ?>
</main>

<?php get_footer();
