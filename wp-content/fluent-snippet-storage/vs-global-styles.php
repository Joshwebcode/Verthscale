<?php
// <Internal Doc Start>
/*
@name: VerthScale Global Styles
@status: published
@type: css
@run_at: wp_head
@priority: 10
@group: verthscale
@description: Page background, typography, and glass-card base styles
*/
// <Internal Doc End> ?>
body.elementor-page {
  background-color: #F4F7FB;
  background-image:
    radial-gradient(1100px 700px at 12% -8%, rgba(0,82,255,0.10), transparent 60%),
    radial-gradient(900px 600px at 100% 0%, rgba(5,177,105,0.06), transparent 55%);
  background-attachment: fixed;
}
/* Ensure Elementor page wrapper inherits the background */
.elementor-section-wrap,
.e-container,
.e-con {
  position: relative;
}
/* Smooth entrance animations */
.animated { animation-fill-mode: both; }
