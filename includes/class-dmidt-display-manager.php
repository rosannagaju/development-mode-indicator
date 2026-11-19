<?php

namespace DevelopmentModeIndicatorDeveloperTool;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DMIDT_Display_Manager {
	public function register() {
		add_action( 'admin_bar_menu', array( $this, 'admin_bar' ), 100 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_overlay' ), 99 );
		add_action( 'admin_footer', array( $this, 'render_overlay' ), 99 );
	}

	public function admin_bar( $admin_bar ) {
		$settings       = DMIDT_Settings::get();
		$show_admin_bar = 'admin_bar' === $settings['displayType'] || ( is_admin() && 'watermark' === $settings['displayType'] && 'admin_bar' === $settings['watermark']['backendDisplay'] );
		if ( ! $settings['enabled'] || ! $show_admin_bar || ! is_admin_bar_showing() ) {
			return;
		}

		$admin_bar->add_node(
			array(
				'id'    => 'dmidt-admin-bar',
				'title' => sprintf(
					'<span class="dmidt-admin-bar__icon dashicons dashicons-%1$s" aria-hidden="true"></span><span class="dmidt-admin-bar__label">%2$s</span>',
					esc_attr( $settings['adminBar']['icon'] ),
					esc_html( DMIDT_Settings::mode_label( $settings ) )
				),
				'meta'  => array( 'title' => esc_attr( $settings['message'] ) ),
			)
		);
	}

	public function enqueue_assets() {
		$settings = DMIDT_Settings::get();
		if ( ! $settings['enabled'] ) {
			return;
		}

		wp_enqueue_style( 'dmidt-runtime', DMIDT_URL . 'assets/runtime.css', array( 'dashicons' ), DMIDT_VERSION );
		wp_add_inline_style( 'dmidt-runtime', $this->inline_css( $settings ) );
	}

	public function render_overlay() {
		$settings = DMIDT_Settings::get();
		if ( ! $settings['enabled'] || 'admin_bar' === $settings['displayType'] ) {
			return;
		}

		$label   = DMIDT_Settings::mode_label( $settings );
		$message = $settings['message'];
		if ( 'watermark' === $settings['displayType'] ) {
			if ( is_admin() && 'admin_bar' === $settings['watermark']['backendDisplay'] ) {
				return;
			}
			$watermark_style = sprintf(
				'--dmidt-watermark-opacity:%1$s;--dmidt-watermark-size:%2$spx;--dmidt-watermark-rotation:%3$sdeg;',
				esc_attr( $settings['watermark']['opacity'] ),
				absint( $settings['watermark']['fontSize'] ),
				(int) $settings['watermark']['rotation']
			);
			echo '<div class="dmidt-watermark" style="' . esc_attr( $watermark_style ) . '" role="status"><strong>' . esc_html( $label ) . '</strong><span>' . esc_html( $message ) . '</span></div>';
		} elseif ( 'border' === $settings['displayType'] || 'bottom_border' === $settings['displayType'] ) {
			echo '<div class="dmidt-bottom-border dmidt-bottom-border--' . esc_attr( $settings['border']['position'] ) . '" role="status" tabindex="0"><span class="dmidt-bottom-border__message">' . esc_html( $message ) . '</span><span class="screen-reader-text">' . esc_html( $label . ': ' . $message ) . '</span></div>';
		}
	}

	private function inline_css( $settings ) {
		$watermark            = $settings['watermark'];
		$border               = $settings['border'];
		$background           = $watermark['background'] ? $watermark['background'] : 'transparent';
		$admin_bar_background = is_admin() && 'watermark' === $settings['displayType'] && 'admin_bar' === $watermark['backendDisplay'] ? $watermark['adminBarBackgroundColor'] : $settings['adminBar']['backgroundColor'];
		$admin_bar_text_color = is_admin() && 'watermark' === $settings['displayType'] && 'admin_bar' === $watermark['backendDisplay'] ? $watermark['adminBarTextColor'] : $settings['adminBar']['textColor'];

		return ':root{--dmidt-admin-bg:' . esc_attr( $admin_bar_background ) . ';--dmidt-admin-text:' . esc_attr( $admin_bar_text_color ) . ';--dmidt-watermark-color:' . esc_attr( $watermark['textColor'] ) . ';--dmidt-watermark-opacity:' . esc_attr( $watermark['opacity'] ) . ';--dmidt-watermark-size:' . absint( $watermark['fontSize'] ) . 'px;--dmidt-watermark-rotation:' . (int) $watermark['rotation'] . 'deg;--dmidt-watermark-bg:' . esc_attr( $background ) . ';--dmidt-border-primary:' . esc_attr( $border['primaryColor'] ) . ';--dmidt-border-secondary:' . esc_attr( $border['secondaryColor'] ) . ';--dmidt-border-height:' . absint( $border['height'] ) . 'px;--dmidt-border-pattern:' . absint( $border['patternSize'] ) . 'px;}' . $this->position_css( $watermark['position'] );
	}

	private function position_css( $position ) {
		$positions = array(
			'center'       => 'top:50%;left:50%;transform:translate(-50%,-50%) rotate(var(--dmidt-watermark-rotation));',
			'bottom-right' => 'right:24px;bottom:40px;transform:rotate(var(--dmidt-watermark-rotation));',
			'bottom-left'  => 'left:24px;bottom:40px;transform:rotate(var(--dmidt-watermark-rotation));',
			'top-right'    => 'right:24px;top:80px;transform:rotate(var(--dmidt-watermark-rotation));',
		);

		return '.dmidt-watermark{' . ( $positions[ $position ] ?? $positions['center'] ) . '}';
	}
}
