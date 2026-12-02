<?php

/**
 * Contenido compartido entre páginas.
 */

/**
 * FAQs generales (brief p. 26). Se usan en Home y en Resources.
 */
function pcr_general_faqs() {
  return array(
    array('q' => 'Do you work on commercial and residential properties?', 'a' => 'Yes. We discuss roofing needs for both property types. Contact us with the details of your project.'),
    array('q' => 'How do I request an estimate?', 'a' => 'Share your contact information, property location and roofing concerns through our estimate form.'),
    array('q' => 'How do I know if I need repair or replacement?', 'a' => 'The roof condition and extent of the issue help determine which options should be considered.'),
    array('q' => 'Will you explain the materials before work begins?', 'a' => 'Our approach includes discussing material options and the proposed scope so you understand the work.'),
    array('q' => 'Who handles permits?', 'a' => 'Applicable permit requirements and responsibilities are discussed as part of project coordination.'),
  );
}

/**
 * Ciudades de servicio CONFIRMADAS por el cliente (brief p. 25).
 * Vacío hasta validar: las del Industry Report (San Francisco, San Mateo, Marin, Sonoma, San José,
 * Santa Clara, Walnut Creek, Santa Rosa, Napa) son prioridades internas, no una lista pública.
 * Formato: array('San Francisco', 'San Mateo', ...).
 */
function pcr_service_areas() {
  return array();
}
