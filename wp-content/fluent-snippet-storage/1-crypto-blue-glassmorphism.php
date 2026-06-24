<?php
// <Internal Doc Start>
/*
*
* @description: Card component restyled as Glassmorphism 2.0 (subtle, tactile depth): translucent surface, backdrop blur, layered inset/outer shadows.
* @tags: card, glassmorphism, design-system
* @group: Crypto Blue Design System
* @name: Crypto Blue - Glassmorphism 2.0 Card Style
* @type: css
* @status: published
* @created_by: 0
* @created_at: 2026-06-21 05:43:44
* @updated_at: 2026-06-21 05:43:44
* @is_valid: 1
* @updated_by: 0
* @priority: 10
* @run_at: wp_head
* @load_as_file: 
* @load_in_block_editor: yes
* @condition: {"status":"no","run_if":"assertive","items":[[]]}
*/
?>
<?php if (!defined("ABSPATH")) { return;} // <Internal Doc End> ?>
/* Crypto Blue — Card style: Glassmorphism 2.0 (subtle, tactile depth) */
.card {
	position: relative;
	background: linear-gradient(145deg, rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.4));
	border: 1px solid rgba(255, 255, 255, 0.5);
	border-radius: 12px;
	padding: 20px;
	backdrop-filter: blur(16px) saturate(160%);
	-webkit-backdrop-filter: blur(16px) saturate(160%);
	box-shadow:
		inset 0 1px 1px rgba(255, 255, 255, 0.6),
		inset 0 -1px 1px rgba(5, 15, 26, 0.04),
		0 8px 24px rgba(5, 15, 26, 0.08),
		0 2px 6px rgba(5, 15, 26, 0.05);
	transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.card:hover {
	border-color: rgba(0, 82, 255, 0.35);
	transform: translateY(-2px);
	box-shadow:
		inset 0 1px 1px rgba(255, 255, 255, 0.7),
		inset 0 -1px 1px rgba(5, 15, 26, 0.05),
		0 16px 32px rgba(5, 15, 26, 0.12),
		0 4px 10px rgba(0, 82, 255, 0.08);
}

/* Asset card layout: icon + name/ticker left, price + change chip right */
.card.asset-card {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
}

.card .card-icon {
	width: 32px;
	height: 32px;
	border-radius: 9999px;
	flex-shrink: 0;
}

.card .card-price {
	font-family: "JetBrains Mono", monospace;
	font-weight: 500;
	font-size: 16px;
	text-align: right;
}