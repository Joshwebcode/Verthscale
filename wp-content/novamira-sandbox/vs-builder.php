<?php
/**
 * VerthScale Elementor build helpers — native Elementor elements + XPRO extensions.
 * Verified control names from Elementor 4.1.4 source:
 *   flex group (name:'flex'): flex_direction, flex_justify_content, flex_align_items, flex_gap, flex_wrap
 *   grid group (name:'grid'): grid_columns_grid, grid_gaps
 *   flex-item group (name:'_flex'): _flex_size ('grow'|'shrink'|'none'|'custom'), _flex_grow, _flex_shrink
 *   width control: width => {unit:'%', size:N}  — sets --width CSS var
 */

if ( ! function_exists( 'vs_el_id' ) ) {
	function vs_el_id() {
		return substr( md5( uniqid( '', true ) ), 0, 7 );
	}
}

if ( ! function_exists( 'vs_container' ) ) {
	function vs_container( $settings = array(), $children = array() ) {
		return array(
			'id'       => vs_el_id(),
			'elType'   => 'container',
			'settings' => $settings,
			'elements' => $children,
		);
	}
}

if ( ! function_exists( 'vs_widget' ) ) {
	function vs_widget( $widget_type, $settings = array() ) {
		return array(
			'id'         => vs_el_id(),
			'elType'     => 'widget',
			'widgetType' => $widget_type,
			'settings'   => $settings,
			'elements'   => array(),
		);
	}
}

/** Entrance animation settings (core Elementor animation control). */
if ( ! function_exists( 'vs_anim' ) ) {
	function vs_anim( $settings, $animation = 'fadeInUp', $delay = 0, $duration = 'normal' ) {
		$settings['animation']          = $animation;
		$settings['animation_duration'] = $duration;
		if ( $delay ) {
			$settings['_animation_delay'] = $delay;
		}
		return $settings;
	}
}

/** XPRO floating-effect (gentle up/down hover). */
if ( ! function_exists( 'vs_float' ) ) {
	function vs_float( $settings, $from = 0, $to = -6, $duration = 3200, $delay = 0 ) {
		$settings['xpro_elementor_floating_fx']                    = 'yes';
		$settings['xpro_elementor_floating_fx_translate_toggle']   = 'yes';
		$settings['xpro_elementor_floating_fx_translate_y']        = array( 'unit' => 'px', 'sizes' => array( 'from' => $from, 'to' => $to ) );
		$settings['xpro_elementor_floating_fx_translate_duration'] = array( 'unit' => 'px', 'size' => $duration );
		if ( $delay ) {
			$settings['xpro_elementor_floating_fx_translate_delay'] = array( 'unit' => 'px', 'size' => $delay );
		}
		return $settings;
	}
}

/** XPRO backdrop-filter frosted glass. */
if ( ! function_exists( 'vs_glass' ) ) {
	function vs_glass( $settings, $blur = 18 ) {
		$settings['xpro_backdrop_filter']            = 'yes';
		$settings['xpro_backdrop_filter_blur']       = array( 'unit' => 'px', 'size' => $blur );
		$settings['xpro_backdrop_filter_brightness'] = array( 'unit' => 'px', 'size' => 1 );
		$settings['xpro_backdrop_filter_contrast']   = array( 'unit' => 'px', 'size' => 1 );
		$settings['xpro_backdrop_filter_saturation'] = array( 'unit' => 'px', 'size' => 1 );
		$settings['xpro_backdrop_filter_hue']        = array( 'unit' => 'px', 'size' => 0 );
		return $settings;
	}
}

/** Apply entrance animation onto an existing element. */
if ( ! function_exists( 'vs_anim_wrap' ) ) {
	function vs_anim_wrap( $element, $animation = 'fadeInUp', $delay = 0 ) {
		$element['settings'] = vs_anim( $element['settings'], $animation, $delay );
		return $element;
	}
}

/** Apply floating effect onto an existing element. */
if ( ! function_exists( 'vs_float_wrap' ) ) {
	function vs_float_wrap( $element, $from = 0, $to = -6, $duration = 3200, $delay = 0 ) {
		$element['settings'] = vs_float( $element['settings'], $from, $to, $duration, $delay );
		return $element;
	}
}

/**
 * Create or update a page with Elementor data.
 * Also sets _elementor_page_settings to include the site background (#F4F7FB).
 */
if ( ! function_exists( 'vs_save_elementor_page' ) ) {
	function vs_save_elementor_page( $title, $slug, $elements, $post_type = 'page', $template = 'elementor_theme' ) {
		$existing = get_page_by_path( $slug, OBJECT, $post_type );
		$post_arr = array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_type'   => $post_type,
			'post_content' => '',
		);
		if ( $existing ) {
			$post_arr['ID'] = $existing->ID;
			$post_id        = wp_update_post( $post_arr );
		} else {
			$post_id = wp_insert_post( $post_arr );
		}
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return false;
		}
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
		if ( $template ) {
			update_post_meta( $post_id, '_wp_page_template', $template );
		}
		// Page-level background: light #F4F7FB matching the design
		$page_settings = array(
			'background_background' => 'classic',
			'background_color'      => '#F4F7FB',
		);
		update_post_meta( $post_id, '_elementor_page_settings', $page_settings );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		return $post_id;
	}
}

/**
 * Full-width outer container + boxed inner container section wrapper.
 */
if ( ! function_exists( 'vs_section' ) ) {
	function vs_section( $inner_children, $outer_settings = array(), $inner_settings = array() ) {
		$outer_defaults = array(
			'content_width' => 'full',
		);
		$inner_defaults = array(
			'content_width'  => 'boxed',
			'boxed_width'    => array( 'unit' => 'px', 'size' => 1200 ),
			'flex_direction' => 'column',
			'padding'        => array( 'unit' => 'px', 'top' => '80', 'right' => '24', 'bottom' => '80', 'left' => '24', 'isLinked' => false ),
		);
		return vs_container(
			array_merge( $outer_defaults, $outer_settings ),
			array( vs_container( array_merge( $inner_defaults, $inner_settings ), $inner_children ) )
		);
	}
}

/**
 * CSS GRID row — N equal columns, proper gap handling.
 * Uses container_type:'grid' which renders as CSS grid (no flex overflow issues).
 */
if ( ! function_exists( 'vs_grid_row' ) ) {
	function vs_grid_row( $children, $cols = 3, $gap = 20 ) {
		foreach ( $children as $i => &$child ) {
			if ( 'container' === ( $child['elType'] ?? '' ) ) {
				// Auto-stagger entrance animation
				if ( isset( $child['settings']['animation'] ) && empty( $child['settings']['_animation_delay'] ) ) {
					$child['settings']['_animation_delay'] = $i * 100;
				}
			}
		}
		unset( $child );
		return vs_container( array(
			'container_type'    => 'grid',
			'grid_columns_grid' => array( 'unit' => 'fr', 'size' => $cols ),
			'grid_gaps'         => array( 'unit' => 'px', 'column' => (string) $gap, 'row' => (string) $gap ),
			'content_width'     => 'full',
		), $children );
	}
}

/**
 * 2-column flex row using flex-grow so gap is handled correctly.
 * $left, $right are container elements. $ratio: array [grow_left, grow_right] e.g. [1, 1] or [1.05, 0.95]
 */
if ( ! function_exists( 'vs_two_col' ) ) {
	function vs_two_col( $left, $right, $gap = 24, $ratio = array( 1, 1 ) ) {
		// Apply flex-grow on each child
		if ( 'container' === ( $left['elType'] ?? '' ) ) {
			$left['settings']['_flex_size'] = 'custom';
			$left['settings']['_flex_grow'] = $ratio[0];
		}
		if ( 'container' === ( $right['elType'] ?? '' ) ) {
			$right['settings']['_flex_size'] = 'custom';
			$right['settings']['_flex_grow'] = $ratio[1];
		}
		return vs_container( array(
			'content_width'        => 'full',
			'flex_direction'       => 'row',
			'flex_gap'             => array( 'unit' => 'px', 'column' => (string) $gap, 'row' => (string) $gap ),
			'flex_wrap'            => 'wrap',
			'flex_align_items'     => 'stretch',
		), array( $left, $right ) );
	}
}

/** Hero: eyebrow pill, H1, paragraph, buttons — centered, staggered entrance. */
if ( ! function_exists( 'vs_hero' ) ) {
	function vs_hero( $eyebrow, $h1, $text, $buttons = array() ) {
		$kids = array();
		if ( $eyebrow ) {
			$kids[] = vs_widget( 'heading', vs_anim( array(
				'title'                  => $eyebrow,
				'header_size'            => 'div',
				'align'                  => 'center',
				'title_color'            => '#0052FF',
				'typography_typography'  => 'custom',
				'typography_font_size'   => array( 'unit' => 'px', 'size' => 13 ),
				'typography_font_weight' => '700',
			), 'fadeInDown', 0 ) );
		}
		$kids[] = vs_widget( 'heading', vs_anim( array(
			'title'                  => $h1,
			'header_size'            => 'h1',
			'align'                  => 'center',
			'typography_typography'  => 'custom',
			'typography_font_size'   => array( 'unit' => 'px', 'size' => 56 ),
			'typography_font_weight' => '700',
			'typography_line_height' => array( 'unit' => 'em', 'size' => 1.06 ),
		), 'fadeInUp', 100 ) );
		if ( $text ) {
			$kids[] = vs_widget( 'text-editor', vs_anim( array(
				'editor'                => '<p>' . $text . '</p>',
				'align'                 => 'center',
				'text_color'            => '#5B616E',
				'typography_typography' => 'custom',
				'typography_font_size'  => array( 'unit' => 'px', 'size' => 19 ),
			), 'fadeInUp', 200 ) );
		}
		if ( ! empty( $buttons ) ) {
			$kids[] = vs_anim_wrap( vs_button_row( $buttons, 'center' ), 'fadeInUp', 300 );
		}
		return vs_container( array(
			'content_width'    => 'boxed',
			'boxed_width'      => array( 'unit' => 'px', 'size' => 880 ),
			'flex_direction'   => 'column',
			'flex_align_items' => 'center',
			'flex_gap'         => array( 'unit' => 'px', 'column' => '20', 'row' => '20' ),
			'padding'          => array( 'unit' => 'px', 'top' => '72', 'right' => '24', 'bottom' => '0', 'left' => '24', 'isLinked' => false ),
		), $kids );
	}
}

/** Row of buttons. */
if ( ! function_exists( 'vs_button_row' ) ) {
	function vs_button_row( $buttons, $align = 'center' ) {
		$btn_kids = array();
		foreach ( $buttons as $b ) {
			$primary = ! empty( $b['primary'] );
			$on_dark = ! empty( $b['on_dark'] );
			$btn_kids[] = vs_widget( 'button', array(
				'text'              => $b['text'],
				'link'              => array( 'url' => $b['url'] ),
				'align'             => $align,
				'button_text_color' => $primary ? '#ffffff' : ( $on_dark ? '#ffffff' : '#050F1A' ),
				'background_color'  => $primary ? '#0052FF' : ( $on_dark ? 'rgba(255,255,255,0.12)' : '#ffffff' ),
				'border_border'     => ( $primary && ! $on_dark ) ? '' : 'solid',
				'border_width'      => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
				'border_color'      => $on_dark ? 'rgba(255,255,255,0.35)' : '#D1D5DB',
				'border_radius'     => array( 'unit' => 'px', 'top' => '10', 'right' => '10', 'bottom' => '10', 'left' => '10', 'isLinked' => true ),
				'hover_animation'   => 'grow',
			) );
		}
		return vs_container( array(
			'flex_direction'       => 'row',
			'flex_justify_content' => $align === 'center' ? 'center' : 'flex-start',
			'flex_gap'             => array( 'unit' => 'px', 'column' => '12', 'row' => '12' ),
			'flex_wrap'            => 'wrap',
		), $btn_kids );
	}
}

/** Eyebrow + H2 + optional paragraph, centered section heading. */
if ( ! function_exists( 'vs_section_head' ) ) {
	function vs_section_head( $eyebrow, $heading, $text = '' ) {
		$kids = array();
		if ( $eyebrow ) {
			$kids[] = vs_widget( 'heading', array(
				'title'                  => $eyebrow,
				'header_size'            => 'div',
				'align'                  => 'center',
				'title_color'            => '#0052FF',
				'typography_typography'  => 'custom',
				'typography_font_size'   => array( 'unit' => 'px', 'size' => 12 ),
				'typography_font_weight' => '700',
			) );
		}
		$kids[] = vs_widget( 'heading', array(
			'title'                  => $heading,
			'header_size'            => 'h2',
			'align'                  => 'center',
			'typography_typography'  => 'custom',
			'typography_font_size'   => array( 'unit' => 'px', 'size' => 36 ),
			'typography_font_weight' => '700',
		) );
		if ( $text ) {
			$kids[] = vs_widget( 'text-editor', array(
				'editor'     => '<p>' . $text . '</p>',
				'align'      => 'center',
				'text_color' => '#5B616E',
			) );
		}
		return vs_anim_wrap( vs_container( array(
			'content_width'    => 'boxed',
			'boxed_width'      => array( 'unit' => 'px', 'size' => 680 ),
			'flex_direction'   => 'column',
			'flex_align_items' => 'center',
			'flex_gap'         => array( 'unit' => 'px', 'column' => '14', 'row' => '14' ),
			'margin'           => array( 'unit' => 'px', 'top' => '0', 'right' => 'auto', 'bottom' => '40', 'left' => 'auto', 'isLinked' => false ),
		), $kids ), 'fadeInUp', 0 );
	}
}

/** Glass-style card container: frosted blur + border + fade-up entrance. */
if ( ! function_exists( 'vs_card' ) ) {
	function vs_card( $children, $settings = array(), $anim_delay = 0 ) {
		$defaults = array(
			'flex_direction'        => 'column',
			'background_background' => 'classic',
			'background_color'      => 'rgba(255,255,255,0.72)',
			'border_border'         => 'solid',
			'border_width'          => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
			'border_color'          => 'rgba(209,213,219,0.65)',
			'border_radius'         => array( 'unit' => 'px', 'top' => '16', 'right' => '16', 'bottom' => '16', 'left' => '16', 'isLinked' => true ),
			'padding'               => array( 'unit' => 'px', 'top' => '26', 'right' => '26', 'bottom' => '26', 'left' => '26', 'isLinked' => true ),
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow'      => array( 'horizontal' => 0, 'vertical' => 2, 'blur' => 12, 'spread' => 0, 'color' => 'rgba(5,15,26,0.06)', 'position' => 'outset' ),
		);
		$settings = vs_glass( array_merge( $defaults, $settings ), 18 );
		$settings = vs_anim( $settings, 'fadeInUp', $anim_delay );
		return vs_container( $settings, $children );
	}
}

/** Icon-box widget shortcut (native Elementor icon-box). */
if ( ! function_exists( 'vs_icon_box' ) ) {
	function vs_icon_box( $icon, $title, $text ) {
		$settings = array(
			'selected_icon'      => array( 'value' => $icon, 'library' => 'fa-solid' ),
			'title_text'         => $title,
			'description_text'   => $text,
			'icon_primary_color' => '#0052FF',
			'icon_space'         => array( 'unit' => 'px', 'size' => 16 ),
			'position'           => 'top',
			'title_size'         => 'h3',
		);
		$settings = vs_float( $settings, 0, -6, 3200 );
		return vs_widget( 'icon-box', $settings );
	}
}

/**
 * Row of cards — auto-stagger entrance. Each child card grows to fill grid cell.
 * Alias kept for compatibility; internally delegates to vs_grid_row.
 */
if ( ! function_exists( 'vs_row' ) ) {
	function vs_row( $children, $gap = 16 ) {
		$count = count( $children );
		foreach ( $children as $i => &$child ) {
			if ( 'container' !== ( $child['elType'] ?? '' ) ) {
				continue;
			}
			unset( $child['settings']['_column_size'] );
			// Auto-stagger entrance
			if ( isset( $child['settings']['animation'] ) && empty( $child['settings']['_animation_delay'] ) ) {
				$child['settings']['_animation_delay'] = $i * 100;
			}
		}
		unset( $child );
		return vs_grid_row( $children, $count > 0 ? $count : 1, $gap );
	}
}

/** Blue gradient CTA band — heading, text, buttons on dark. */
if ( ! function_exists( 'vs_cta' ) ) {
	function vs_cta( $heading, $text, $buttons ) {
		$kids = array(
			vs_widget( 'heading', array(
				'title'                  => $heading,
				'header_size'            => 'h2',
				'align'                  => 'center',
				'title_color'            => '#ffffff',
				'typography_typography'  => 'custom',
				'typography_font_size'   => array( 'unit' => 'px', 'size' => 36 ),
				'typography_font_weight' => '700',
			) ),
		);
		if ( $text ) {
			$kids[] = vs_widget( 'text-editor', array(
				'editor'     => '<p>' . $text . '</p>',
				'align'      => 'center',
				'text_color' => 'rgba(255,255,255,0.85)',
			) );
		}
		$buttons_on_dark = array_map( function( $b ) {
			$b['on_dark'] = true;
			return $b;
		}, $buttons );
		$kids[] = vs_button_row( $buttons_on_dark, 'center' );

		return vs_section(
			array( vs_container( array(
				'content_width'    => 'boxed',
				'boxed_width'      => array( 'unit' => 'px', 'size' => 700 ),
				'flex_direction'   => 'column',
				'flex_align_items' => 'center',
				'flex_gap'         => array( 'unit' => 'px', 'column' => '16', 'row' => '16' ),
			), $kids ) ),
			array(),
			vs_anim( array(
				'content_width'             => 'full',
				'background_background'     => 'gradient',
				'background_color'          => '#0052FF',
				'background_color_b'        => '#003ECB',
				'background_gradient_angle' => array( 'unit' => 'deg', 'size' => 150 ),
				'border_radius'             => array( 'unit' => 'px', 'top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'isLinked' => true ),
				'padding'                   => array( 'unit' => 'px', 'top' => '64', 'right' => '24', 'bottom' => '64', 'left' => '24', 'isLinked' => false ),
			), 'zoomIn', 0 )
		);
	}
}

/** XPRO animated counter. */
if ( ! function_exists( 'vs_counter' ) ) {
	function vs_counter( $value, $symbol, $title, $color = '#0052FF' ) {
		return vs_widget( 'xpro-counter', array(
			'value'           => $value,
			'symbol'          => $symbol,
			'animate_counter' => 'yes',
			'title'           => $title,
			'title_color'     => '#5B616E',
		) );
	}
}

/** XPRO progress bar. */
if ( ! function_exists( 'vs_progress_bar' ) ) {
	function vs_progress_bar( $title, $percent, $show_count = 'yes' ) {
		return vs_widget( 'xpro-progress-bar', array(
			'layout'     => '1',
			'title'      => $title,
			'value'      => $percent,
			'show_count' => $show_count,
		) );
	}
}
