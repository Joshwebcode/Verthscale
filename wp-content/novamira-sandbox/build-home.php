<?php
/**
 * Rebuild: VerthScale Home page
 * Matches the original Claude Design HTML (light #F4F7FB glass design).
 */

// ── helpers ──
function hc( $h ) { return htmlspecialchars( $h, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ); }

// ── 1. HERO ──────────────────────────────────────────────────────────────────
$hero = vs_hero(
	'NEW · The Client Growth System, explained →',
	'Predictable growth<br>starts <span style="color:#0052FF">here.</span>',
	'Most businesses don't have a lead problem — they have a system problem. VerthScale builds the system that captures, converts, and keeps the leads you already earn.',
	array(
		array( 'text' => 'Get your free Client Growth Blueprint', 'url' => '/client-growth-blueprint/', 'primary' => true ),
		array( 'text' => 'See how it works', 'url' => '/the-client-growth-system/' ),
	)
);

// Sub-text under buttons
$hero_sub = vs_widget( 'text-editor', vs_anim( array(
	'editor'     => '<p style="font-size:13px;color:#8A919E;text-align:center;">Join 120+ owners building systems that scale</p>',
	'text_color' => '#8A919E',
), 'fadeInUp', 400 ) );

// 2-column mini stat cards (replaces animated SVG diagrams)
$stat_before = vs_card( array(
	svs_label( 'WITHOUT A SYSTEM', '#8A919E' ),
	vs_widget( 'heading', array(
		'title' => '▼ 68% of leads lost',
		'header_size' => 'h3',
		'align' => 'center',
		'title_color' => '#DF2935',
		'typography_typography' => 'custom',
		'typography_font_size' => array( 'unit' => 'px', 'size' => 20 ),
	) ),
	vs_widget( 'text-editor', array(
		'editor' => '<p style="text-align:center;font-size:13px;color:#8A919E;">Leads slip through gaps in follow-up, timing, and tracking.</p>',
	) ),
), array( 'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'isLinked' => true ) ), 0 );

$stat_after = vs_card( array(
	svs_label( 'WITH VERTHSCALE', '#0052FF' ),
	vs_widget( 'heading', array(
		'title' => '▲ 96% kept',
		'header_size' => 'h3',
		'align' => 'center',
		'title_color' => '#05B169',
		'typography_typography' => 'custom',
		'typography_font_size' => array( 'unit' => 'px', 'size' => 20 ),
	) ),
	vs_widget( 'text-editor', array(
		'editor' => '<p style="text-align:center;font-size:13px;color:#8A919E;">Every lead captured, qualified, and followed up automatically.</p>',
	) ),
), array(
	'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'isLinked' => true ),
	'border_color' => 'rgba(0,82,255,0.55)',
), 80 );

$mini_stats = vs_grid_row( array( $stat_before, $stat_after ), 2, 14 );

// Hero outer container
$hero_section = vs_container( array(
	'content_width' => 'boxed',
	'boxed_width'   => array( 'unit' => 'px', 'size' => 880 ),
	'flex_direction' => 'column',
	'flex_align_items' => 'center',
	'flex_gap' => array( 'unit' => 'px', 'column' => '20', 'row' => '20' ),
	'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ),
), array( $hero, $hero_sub, $mini_stats ) );

// ── 2. SPOTLIGHT (2-col) ─────────────────────────────────────────────────────
// Left: text + button
$spot_left = vs_container( array(
	'flex_direction' => 'column',
	'flex_gap'       => array( 'unit' => 'px', 'column' => '16', 'row' => '16' ),
	'padding'        => array( 'unit' => 'px', 'top' => '48', 'right' => '48', 'bottom' => '48', 'left' => '48', 'isLinked' => true ),
), array(
	vs_widget( 'heading', array(
		'title'                  => 'The VerthScale difference',
		'header_size'            => 'div',
		'title_color'            => '#0052FF',
		'typography_typography'  => 'custom',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => 12 ),
		'typography_font_weight' => '700',
	) ),
	vs_widget( 'heading', array(
		'title'                  => 'Your leads deserve a system, not a scramble.',
		'header_size'            => 'h2',
		'typography_typography'  => 'custom',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => 34 ),
		'typography_font_weight' => '700',
	) ),
	vs_widget( 'text-editor', array(
		'editor'     => '<p>We don't sell you another disconnected tool. We connect funnels, CRM, automation and AI into one journey where every lead is captured, qualified, and followed up — without anyone remembering to.</p>',
		'text_color' => '#5B616E',
	) ),
	vs_widget( 'button', array(
		'text'              => 'Explore the Growth System →',
		'link'              => array( 'url' => '/the-client-growth-system/' ),
		'button_text_color' => '#ffffff',
		'background_color'  => '#0052FF',
		'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
	) ),
) );

// Right: numbered pipeline steps
$step_item = function( $num, $label, $color = '#0052FF', $border = 'rgba(209,213,219,0.65)' ) {
	return vs_container( array(
		'flex_direction'   => 'row',
		'flex_align_items' => 'center',
		'flex_gap'         => array( 'unit' => 'px', 'column' => '13', 'row' => '13' ),
		'background_background' => 'classic',
		'background_color'      => '#ffffff',
		'border_border'   => 'solid',
		'border_width'    => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
		'border_color'    => $border,
		'border_radius'   => array( 'unit' => 'px', 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'isLinked' => true ),
		'padding'         => array( 'unit' => 'px', 'top' => '14', 'right' => '16', 'bottom' => '14', 'left' => '16', 'isLinked' => false ),
	), array(
		vs_widget( 'heading', array(
			'title'                  => $num,
			'header_size'            => 'div',
			'title_color'            => '#ffffff',
			'typography_typography'  => 'custom',
			'typography_font_size'   => array( 'unit' => 'px', 'size' => 13 ),
			'typography_font_weight' => '700',
			'background_background'  => 'classic',
			'background_color'       => $color,
			'border_radius'          => array( 'unit' => 'px', 'top' => '8', 'right' => '8', 'bottom' => '8', 'left' => '8', 'isLinked' => true ),
			'padding'                => array( 'unit' => 'px', 'top' => '3', 'right' => '9', 'bottom' => '3', 'left' => '9', 'isLinked' => false ),
		) ),
		vs_widget( 'heading', array(
			'title'                  => $label,
			'header_size'            => 'div',
			'typography_typography'  => 'custom',
			'typography_font_size'   => array( 'unit' => 'px', 'size' => 15 ),
			'typography_font_weight' => '600',
		) ),
	) );
};

$spot_right = vs_container( array(
	'flex_direction'        => 'column',
	'flex_gap'              => array( 'unit' => 'px', 'column' => '10', 'row' => '10' ),
	'background_background' => 'gradient',
	'background_color'      => 'rgba(0,82,255,0.10)',
	'background_color_b'    => 'rgba(255,255,255,0)',
	'background_gradient_angle' => array( 'unit' => 'deg', 'size' => 160 ),
	'flex_justify_content'  => 'center',
	'padding'               => array( 'unit' => 'px', 'top' => '40', 'right' => '40', 'bottom' => '40', 'left' => '40', 'isLinked' => true ),
	'border_border'         => 'solid',
	'border_width'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '1', 'isLinked' => false ),
	'border_color'          => 'rgba(209,213,219,0.65)',
), array(
	$step_item( '01', 'Lead captured the instant it arrives' ),
	vs_widget( 'heading', array( 'title' => '↓', 'header_size' => 'div', 'align' => 'center', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 13 ) ) ),
	$step_item( '02', 'AI qualifies and books the right ones' ),
	vs_widget( 'heading', array( 'title' => '↓', 'header_size' => 'div', 'align' => 'center', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 13 ) ) ),
	$step_item( '03', 'Follow-up runs until they convert', '#05B169', 'rgba(5,177,105,0.4)' ),
) );

$spotlight = vs_section(
	array( vs_two_col(
		vs_card( $spot_left['elements'], array_merge( $spot_left['settings'], array( 'padding' => array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>true) ) ) ),
		$spot_right,
		0, array( 1.05, 0.95 )
	) ),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '80', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ) )
);

// ── 3. SERVICE 3-COL CARDS ───────────────────────────────────────────────────
$svc_cards = vs_grid_row( array(
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'Capture every lead', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">Funnels and forms that turn anonymous visitors into contacts you can actually follow up with.</p>' ) ),
		vs_widget( 'button', array( 'text' => 'Learn more →', 'link' => array('url'=>'/sales-funnels/'), 'button_text_color' => '#0052FF', 'background_color' => 'transparent', 'border_border' => '' ) ),
	), array(), 0 ),
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'Follow up automatically', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">CRM and automation that respond in minutes and never let a hot lead go cold.</p>' ) ),
		vs_widget( 'button', array( 'text' => 'Learn more →', 'link' => array('url'=>'/crm-follow-up/'), 'button_text_color' => '#0052FF', 'background_color' => 'transparent', 'border_border' => '' ) ),
	), array(), 100 ),
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'Book on autopilot', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">AI agents qualify and schedule appointments 24/7, so opportunities never wait for business hours.</p>' ) ),
		vs_widget( 'button', array( 'text' => 'Learn more →', 'link' => array('url'=>'/ai-automation/'), 'button_text_color' => '#0052FF', 'background_color' => 'transparent', 'border_border' => '' ) ),
	), array(), 200 ),
), 3, 16 );

$services_section = vs_section(
	array( $svc_cards ),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ) )
);

// ── 4. PIPELINE STATS (2-col) ────────────────────────────────────────────────
$stats_left = vs_container( array(
	'flex_direction'        => 'column',
	'flex_justify_content'  => 'center',
	'flex_align_items'      => 'center',
	'background_background' => 'gradient',
	'background_color'      => 'rgba(0,82,255,0.10)',
	'background_color_b'    => 'rgba(255,255,255,0)',
	'background_gradient_angle' => array( 'unit' => 'deg', 'size' => 160 ),
	'padding'               => array( 'unit' => 'px', 'top' => '44', 'right' => '44', 'bottom' => '44', 'left' => '44', 'isLinked' => true ),
	'border_border'         => 'solid',
	'border_width'          => array( 'unit' => 'px', 'top' => '0', 'right' => '1', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
	'border_color'          => 'rgba(209,213,219,0.65)',
), array(
	vs_widget( 'heading', array(
		'title'                  => '01 → Captured<br>02 → Qualified<br>03 → Followed up<br>04 → Booked &amp; sold',
		'header_size'            => 'div',
		'align'                  => 'center',
		'typography_typography'  => 'custom',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => 16 ),
		'typography_font_weight' => '600',
		'typography_line_height' => array( 'unit' => 'em', 'size' => 2 ),
		'title_color'            => '#0052FF',
	) ),
) );

$stats_right = vs_container( array(
	'flex_direction' => 'column',
	'flex_gap'       => array( 'unit' => 'px', 'column' => '20', 'row' => '20' ),
	'padding'        => array( 'unit' => 'px', 'top' => '48', 'right' => '48', 'bottom' => '48', 'left' => '48', 'isLinked' => true ),
), array(
	vs_widget( 'heading', array( 'title' => 'The numbers', 'header_size' => 'div', 'title_color' => '#0052FF', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Keep your pipeline full. We seal the leaks.', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>32), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="color:#5B616E;">When the journey is connected end to end, the difference shows up where it counts — response time, booked calls, and revenue you stop leaving on the table.</p>' ) ),
	vs_grid_row( array(
		vs_counter( '3.4', '×', 'more booked calls', '#05B169' ),
		vs_counter( '62', '%', 'fewer leads lost', '#0052FF' ),
		vs_counter( '5', 'm', 'avg. lead response', '#050F1A' ),
		vs_counter( '18', 'h', 'saved weekly', '#05B169' ),
	), 2, 14 ),
) );

$pipeline_stats = vs_section(
	array( vs_two_col(
		vs_card( $stats_left['elements'], array_merge( $stats_left['settings'], array( 'padding' => array('unit'=>'px','top'=>'0','right'=>'0','bottom'=>'0','left'=>'0','isLinked'=>true) ) ) ),
		$stats_right,
		0, array( 0.9, 1.1 )
	) ),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '96', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ) )
);

// ── 5. CASE STUDIES ──────────────────────────────────────────────────────────
$case_left = vs_container( array(
	'flex_direction' => 'column',
	'flex_gap'       => array( 'unit' => 'px', 'column' => '14', 'row' => '14' ),
), array(
	vs_widget( 'heading', array( 'title' => 'Proof', 'header_size' => 'div', 'title_color' => '#0052FF', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'What changes when the leaks close.', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>36), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="color:#5B616E;">Every engagement starts with a broken journey and ends with a connected one.</p>' ) ),
	vs_widget( 'button', array( 'text' => 'Map my journey free', 'link' => array('url'=>'/client-growth-blueprint/'), 'button_text_color' => '#050F1A', 'background_color' => 'rgba(255,255,255,0.72)', 'border_border' => 'solid', 'border_width' => array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true), 'border_color' => '#D1D5DB', 'border_radius' => array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true) ) ),
) );

$case_right = vs_card( array(
	vs_widget( 'heading', array( 'title' => 'Featured · Home services', 'header_size' => 'div', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Leads went cold before anyone could call back.', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>24), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="color:#5B616E;">We added instant lead capture, AI qualification and automated multi-channel follow-up. Response time dropped from hours to minutes — and the calendar filled.</p>' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p><span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 12px;font-size:13px;font-weight:600;margin-right:8px;">↑ 3.1× booked calls</span> <span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 12px;font-size:13px;font-weight:600;margin-right:8px;">↑ 48% close rate</span> <span style="background:#fee2e2;color:#dc2626;border-radius:9999px;padding:4px 12px;font-size:13px;font-weight:600;">↓ 9h response time</span></p>' ) ),
), array(
	'border_color' => 'rgba(0,82,255,0.55)',
	'border_color_hover' => 'rgba(0,82,255,0.55)',
), 100 );

$case_mini = vs_grid_row( array(
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'Professional firm', 'header_size' => 'div', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
		vs_widget( 'heading', array( 'title' => 'Great traffic, almost no booked consults.', 'header_size' => 'h4', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">We replaced the brochure site with a conversion funnel wired into a CRM pipeline.</p>' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p><span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 10px;font-size:12px;font-weight:600;">↑ 212% consults</span></p>' ) ),
	), array(), 0 ),
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'Coaching', 'header_size' => 'div', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
		vs_widget( 'heading', array( 'title' => 'Founder was the entire follow-up process.', 'header_size' => 'h4', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">We automated nurture and booking so the pipeline runs without the founder in the loop.</p>' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p><span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 10px;font-size:12px;font-weight:600;">↑ 2.4× revenue</span></p>' ) ),
	), array(), 100 ),
	vs_card( array(
		vs_widget( 'heading', array( 'title' => 'E-commerce', 'header_size' => 'div', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
		vs_widget( 'heading', array( 'title' => 'Strong traffic leaked at checkout and after.', 'header_size' => 'h4', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>18), 'typography_font_weight' => '700' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">Automated cart recovery, onboarding and a retention loop now run hands-off.</p>' ) ),
		vs_widget( 'text-editor', array( 'editor' => '<p><span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 10px;font-size:12px;font-weight:600;">↑ 27% repeat rev</span> <span style="background:#dcfce7;color:#15803d;border-radius:9999px;padding:4px 10px;font-size:12px;font-weight:600;">↑ 18h/wk saved</span></p>' ) ),
	), array(), 200 ),
), 3, 16 );

$cases_section = vs_section(
	array(
		vs_two_col( $case_left, $case_right, 40, array( 0.9, 1.1 ) ),
		$case_mini,
	),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '96', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ), 'flex_gap' => array( 'unit' => 'px', 'column' => '24', 'row' => '24' ) )
);

// ── 6. HOW IT WORKS ──────────────────────────────────────────────────────────
$how_head = vs_section_head(
	'How it works',
	'What to expect. Simple setup.',
	''
);

$steps_nav = vs_card( array(
	vs_widget( 'heading', array( 'title' => '01 → Blueprint &amp; Audit', 'header_size' => 'div', 'title_color' => '#050F1A', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>15), 'typography_font_weight' => '600' ) ),
	vs_widget( 'heading', array( 'title' => '02 → Build &amp; Connect', 'header_size' => 'div', 'title_color' => '#5B616E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>15), 'typography_font_weight' => '600' ) ),
	vs_widget( 'heading', array( 'title' => '03 → Launch &amp; Optimize', 'header_size' => 'div', 'title_color' => '#5B616E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>15), 'typography_font_weight' => '600' ) ),
	vs_widget( 'heading', array( 'title' => '04 → Scale', 'header_size' => 'div', 'title_color' => '#5B616E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>15), 'typography_font_weight' => '600' ) ),
), array(), 0 );

$steps_detail = vs_card( array(
	vs_widget( 'heading', array( 'title' => 'Start with a free Blueprint audit.', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>24), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="color:#5B616E;">We map your entire customer journey — from first touch to closed sale — and identify exactly where leads are leaking. You get a personalized roadmap with your top 3 growth priorities, completely free.</p>' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="background:rgba(5,177,105,0.12);border:1px solid rgba(5,177,105,0.25);border-radius:10px;padding:12px 16px;font-size:15px;font-weight:600;">✓ No obligation. A personalized roadmap, not a sales pitch.</p>' ) ),
), array( 'border_color' => 'rgba(0,82,255,0.55)' ), 100 );

$how_section = vs_section(
	array(
		$how_head,
		vs_two_col( $steps_nav, $steps_detail, 24, array( 0.85, 1.15 ) ),
	),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '96', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ) )
);

// ── 7. PRICING ───────────────────────────────────────────────────────────────
$pricing_left = vs_container( array(
	'flex_direction' => 'column',
	'flex_gap'       => array( 'unit' => 'px', 'column' => '14', 'row' => '14' ),
), array(
	vs_widget( 'heading', array( 'title' => 'Engagements', 'header_size' => 'div', 'title_color' => '#0052FF', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Start free. Scale when you're ready.', 'header_size' => 'h2', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>36), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="color:#5B616E;">Every engagement begins with the Blueprint — no risk, no obligation. When the leaks are clear, we build the system to seal them.</p>' ) ),
) );

$plan_free = vs_card( array(
	vs_widget( 'heading', array( 'title' => 'Start here', 'header_size' => 'div', 'title_color' => '#8A919E', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Client Growth Blueprint', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>22), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Free', 'header_size' => 'div', 'title_color' => '#050F1A', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>38), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">A personalized roadmap of your leaks — completely risk-free.</p>' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<ul style="font-size:14px;list-style:none;padding:0;margin:0;"><li>✓ Full customer-journey audit</li><li>✓ Where leads leak today</li><li>✓ Top 3 growth priorities</li></ul>' ) ),
	vs_widget( 'button', array( 'text' => 'Get the Blueprint', 'link' => array('url'=>'/client-growth-blueprint/'), 'button_text_color' => '#050F1A', 'background_color' => 'rgba(255,255,255,0.72)', 'border_border' => 'solid', 'border_width' => array('unit'=>'px','top'=>'1','right'=>'1','bottom'=>'1','left'=>'1','isLinked'=>true), 'border_color' => '#D1D5DB', 'border_radius' => array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true) ) ),
), array(), 0 );

$plan_custom = vs_card( array(
	vs_widget( 'heading', array( 'title' => 'Scale up', 'header_size' => 'div', 'title_color' => '#0052FF', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>12), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Growth System Build', 'header_size' => 'h3', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>22), 'typography_font_weight' => '700' ) ),
	vs_widget( 'heading', array( 'title' => 'Custom', 'header_size' => 'div', 'title_color' => '#050F1A', 'typography_typography' => 'custom', 'typography_font_size' => array('unit'=>'px','size'=>38), 'typography_font_weight' => '700' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<p style="font-size:14px;color:#5B616E;">We build and connect the whole system around your business.</p>' ) ),
	vs_widget( 'text-editor', array( 'editor' => '<ul style="font-size:14px;list-style:none;padding:0;margin:0;"><li>✓ Funnels, CRM, automation &amp; AI</li><li>✓ Built on your existing tools</li><li>✓ Ongoing optimization &amp; support</li></ul>' ) ),
	vs_widget( 'button', array( 'text' => 'Book a strategy call', 'link' => array('url'=>'/client-growth-blueprint/#book'), 'button_text_color' => '#ffffff', 'background_color' => '#0052FF', 'border_border' => '', 'border_radius' => array('unit'=>'px','top'=>'10','right'=>'10','bottom'=>'10','left'=>'10','isLinked'=>true) ) ),
), array(
	'background_color' => 'rgba(0,82,255,0.05)',
	'border_color' => 'rgba(0,82,255,0.55)',
), 100 );

$pricing_section = vs_section(
	array( vs_two_col(
		$pricing_left,
		vs_grid_row( array( $plan_free, $plan_custom ), 2, 16 ),
		40, array( 0.85, 1.15 )
	) ),
	array(),
	array( 'padding' => array( 'unit' => 'px', 'top' => '96', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ) )
);

// ── 8. CTA BAND ──────────────────────────────────────────────────────────────
$cta_section = vs_cta(
	'Ready to stop leaking leads?',
	'Start with your free Client Growth Blueprint — a personalized audit of your customer journey with your top 3 growth priorities.',
	array(
		array( 'text' => 'Get your free Blueprint', 'url' => '/client-growth-blueprint/', 'primary' => true ),
		array( 'text' => 'Book a strategy call', 'url' => '/client-growth-blueprint/#book' ),
	)
);

// ── ASSEMBLE & SAVE ───────────────────────────────────────────────────────────
$page_id = vs_save_elementor_page(
	'VerthScale Home',
	'verthscale-home',
	array(
		$hero_section,
		$spotlight,
		$services_section,
		$pipeline_stats,
		$cases_section,
		$how_section,
		$pricing_section,
		$cta_section,
	),
	'page',
	'elementor_theme'
);

if ( $page_id ) {
	// ensure it stays the homepage
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
	echo 'Home rebuilt: ID ' . $page_id;
} else {
	echo 'Error rebuilding home page';
}

// Helper: small label heading
function svs_label( $text, $color = '#8A919E' ) {
	return vs_widget( 'heading', array(
		'title'                  => $text,
		'header_size'            => 'div',
		'align'                  => 'center',
		'title_color'            => $color,
		'typography_typography'  => 'custom',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => 11 ),
		'typography_font_weight' => '700',
	) );
}
