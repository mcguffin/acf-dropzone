<?php

namespace AcfDropzone;

class PluginTest {

	private $current_json_save_path = null;

	public function __construct() {
		add_filter( 'acf/settings/load_json', [ $this, 'load_json' ] );

		//
		add_action( 'init', [ $this, 'register_blocks' ], 5 );
		add_action( 'acf/init', [ $this, 'register_options_page' ] );
		//
		add_action( 'template_redirect', 'acf_form_head' );
	}

	/**
	 *	@filter 'acf/init'
	 */
	public function register_options_page() {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}
		acf_add_options_page( array(
			'page_title'	=> 'ACF Dropzone Test',
			'description'	=> 'You are testing ACF Dropzone.',
			'post_id'		=> 'acf_dropzone_test',
			'icon_url'		=> 'dashicons-location-alt',
			'autoload'		=> false,
		) );

	}

	/**
	 *	@action 'acf/init'
	 */
	public function register_blocks() {
		register_block_type( __DIR__ . '/dropzone' );
	}

	/**
	 *	@filter 'acf/settings/save_json'
	 */
	public function load_json( $paths ) {
		$paths[] = dirname(__FILE__).'/acf-json';
		return $paths;
	}

	/**
	 *	Figure out where to save ACF JSON
	 *
	 *	@action 'acf/update_field_group'
	 */
	public function mutate_field_group( $field_group ) {
		// default

		if ( strpos( $field_group['key'], 'group_acf_dropzone_' ) === false ) {
			$this->current_json_save_path = null;
			return;
		}
		$this->current_json_save_path = dirname(__FILE__).'/acf-json';
	}
}

new PluginTest();
