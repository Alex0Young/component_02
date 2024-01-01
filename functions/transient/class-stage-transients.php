<?php
/**
 * Manages the use of transients in Stage.
 *
 * All Stage transients are reset every time a (custom) post or post_meta is saved.
 *
 * @since 	0.7
 * @since	0.15.24	Renamed from STG_Transients to Stage_Transients.
 *
 */
class Stage_Transients {

	/**
	 * Inits all transient hooks.
	 *
	 * @since	0.7
	 * @since	0.15.24	Renamed from __construct() to init().
	 *
	 * @uses	Stage_Transients::enable_reset_hooks() to enable all hooks that should reset all Theate transients.
	 * @return 	void
	 */
	static function init() {

		if ( ! defined( 'STAGE_TRANSIENTS_OPTION' ) ) {
			define( 'STAGE_TRANSIENTS_OPTION', 'stage_transient_keys' );
		}

		self::enable_reset_hooks();

		// Disable transient resets during imports.
		add_action( 'stg/importer/execute/before', array( __CLASS__, 'disable_reset_hooks' ) );
		add_action( 'stg/importer/execute/after', array( __CLASS__, 'enable_reset_hooks' ) );
		add_action( 'stg/importer/execute/after', array( __CLASS__, 'reset' ) );
	}

	/**
	 * Enables all hooks that should reset all Stage transients.
	 *
	 * All Stage transients should be reset every time a (custom) post or post_meta is saved.
	 *
	 * @since	0.15.24
	 *
	 * @todo	Make this a bit smarter.
	 *			Eg. only reset if an event or event date is saved.
	 *
	 * @return 	void
	 */
	static function enable_reset_hooks() {
		add_action( 'save_post', array( __CLASS__, 'reset' ), 10 );
		add_action( 'added_post_meta', array( __CLASS__, 'reset' ), 20 );
		add_action( 'updated_post_meta', array( __CLASS__, 'reset' ), 20 );
	}

	/**
	 * Disables all hooks that should reset all Stage transients.
	 *
	 * @since	0.15.24
	 * @return 	void
	 */
	static function disable_reset_hooks() {
		remove_action( 'save_post', array( __CLASS__, 'reset' ), 10 );
		remove_action( 'added_post_meta', array( __CLASS__, 'reset' ), 20 );
		remove_action( 'updated_post_meta', array( __CLASS__, 'reset' ), 20 );
	}

	/**
	 * Gets a list of all Stage transients that are in use.
	 *
	 * @since	0.15.24
	 * @since	0.16.1	Reset list if transients is list is corrupted.
	 *
	 * @return	array	A list of all Stage transients that are in use.
	 */
	static function get_transient_keys() {
		$transient_keys = get_option( STAGE_TRANSIENTS_OPTION );

		if ( ! $transient_keys ) {
			$transient_keys = array();
		}
		
		// The list of transients is corrupted. Throw them away.
		if ( !is_array( $transient_keys ) ) {
			delete_option( STAGE_TRANSIENTS_OPTION );
			$transient_keys = array();			
		}

		return $transient_keys;
	}

	/**
	 * Resets all Stage transients in use.
	 *
	 * @since 	0.7
	 * @since	0.15.24	Now uses the Stage_Transient object.
	 *
	 * @uses	Stage_Transients::get_transient_keys() to get a list of all Stage transients that are in use.
	 * @uses	Stage_Transient::load_by_key() to load transients by their keys.
	 * @uses	Stage_Transient::reset() to reset transients.
	 */
	static function reset() {
		$transients_keys = self::get_transient_keys();
		foreach ( $transients_keys as $transient_key ) {
			$transient = new Stage_Transient();
			$transient->load_by_key( $transient_key );
			$transient->reset();
		}
	}

}

