<?php
/*
	
	Plugin Name: Stage Events
	Author: Example Author
	Version: 1.0.0
	Text Domain: stage-events

	This program is free software; you can redistribute it and/or modify
	it under the terms of the GNU General Public License as published by
	the Free Software Foundation; either version 2 of the License, or
	(at your option) any later version.
	
	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.
	
	You should have received a copy of the GNU General Public License along
	with this program; if not, write to the Free Software Foundation, Inc.,
	51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.

*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
	
$stg_version = '1.0.0';

class WP_Stage {
	
	public $stg_version;
	public $setup;
	public $admin;
	public $status;
	public $feeds;
	public $listing_page;
	public $calendar;
	public $context;
	public $filter;
	public $event_admin;
	public $event_editor;
	public $events;
	public $production_permalink;
	public $productions;
	public $productions_admin;
	public $tags;
	public $extensions_updater;
	public $extensions_promo;
	public $gutenberg;
	public $evsug_suggest;
	public $order;
	public $cart;
	public $stg_language_options;
	public $stg_listing_page_options;
	public $stg_style_options;
	public $stg_tickets_options;	
	public $frontend;	
	
	function __construct() {

		// Set version
		global $stg_version;

		$this->stg_version = $stg_version;
	
		// Includes
		$this->includes();

		// Setup
		$this->setup = new STG_Setup();
		$this->admin = new STG_Admin();
		Stage_Event_Order::init();
		$this->status = new STG_Status();
		$this->feeds = new STG_Feeds();
		Stage_Transients::init();
		
		$this->listing_page = new STG_Listing_Page();
		Stage_Event_Archive::init();
		$this->calendar = new STG_Calendar();
		$this->context = new STG_Context();
		$this->filter = new STG_Filter();

		$this->event_admin = new STG_Event_Admin();
		$this->event_editor = new STG_Event_Editor();

		$this->events = new STG_Events();

		$this->production_permalink = new STG_Production_Permalink();

		$this->productions = new STG_Productions();
		$this->productions_admin = new STG_Productions_Admin();

		$this->tags = new STG_Tags();
		$this->extensions_updater= new STG_Extensions_Updater();
		$this->extensions_promo= new STG_Extensions_Promo();
		if (is_admin()) {
		} else {
			$this->frontend = new STG_Frontend();
		}
		
		// Gutenberg
		$this->gutenberg = new Stage_Gutenberg();
		
		// Evsug
		$this->evsug_suggest = new Stage_Evsug_Suggest();
		
		// Deprecated properties
		$this->order = new STG_Order();
		Stage_Custom_CSS::init();
		$this->cart = new STG_Cart();		
		
		// Options
		$this->stg_language_options = get_option( 'stg_language' );
		$this->stg_listing_page_options = get_option( 'stg_listing_page' );
		$this->stg_style_options = get_option( 'stg_style' );
		$this->stg_tickets_options = get_option( 'stg_tickets' );
		$this->deprecated_options();
		
		// Hooks
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this->setup, 'plugin_action_links' ) );

		// Plugin (de)activation hooks
		register_activation_hook( __FILE__, array($this, 'activate' ));		
		register_deactivation_hook( __FILE__, array($this, 'deactivate' ));	
		
		// Plugin update hooks
		if ($stg_version!=get_option('stg_version')) {
			update_option('stg_version', $stg_version);
			add_action('admin_init',array($this,'update'));
		}
		
		// Hook stg_loaded action.
		add_action ('plugins_loaded', array($this,'stg_loaded') );
	}
		
	/**
	 * Include required core files used in admin and on the frontend.
	 *
	 * @access public
	 * @return void
	 */
	function includes() {
		require_once(dirname(__FILE__) . '/functions/helpers/class-stage-helpers-time.php');

		require_once(dirname(__FILE__) . '/functions/stg_listing.php');
		require_once(dirname(__FILE__) . '/functions/event/class-stage-event-archive.php');
		require_once(dirname(__FILE__) . '/functions/event/class-stage-event-gutenberg.php');
		require_once(dirname(__FILE__) . '/functions/event/class-stage-event-order.php');
		require_once(dirname(__FILE__) . '/functions/event/class-stage-event-embed.php');

		require_once(dirname(__FILE__) . '/functions/template/stg_template.php');	
		require_once(dirname(__FILE__) . '/functions/template/stg_template_placeholder.php');	
		require_once(dirname(__FILE__) . '/functions/template/stg_template_placeholder_filter.php');	

		require_once(dirname(__FILE__) . '/functions/stg_production.php');
		require_once(dirname(__FILE__) . '/functions/stg_production_permalink.php');	
		require_once(dirname(__FILE__) . '/functions/stg_production_template.php');	
		require_once(dirname(__FILE__) . '/functions/stg_production_widget.php');

		require_once(dirname(__FILE__) . '/functions/stg_productions.php');
		require_once(dirname(__FILE__) . '/functions/stg_productions_admin.php');	
		require_once(dirname(__FILE__) . '/functions/stg_productions_list_table.php');	

		require_once(dirname(__FILE__) . '/functions/stg_event.php');
		require_once(dirname(__FILE__) . '/functions/stg_event_admin.php');	
		require_once(dirname(__FILE__) . '/functions/stg_event_editor.php');	
		require_once(dirname(__FILE__) . '/functions/stg_event_template.php');	

		require_once(dirname(__FILE__) . '/functions/stg_events.php');
		require_once(dirname(__FILE__) . '/functions/stg_events_widget.php');

		require_once(dirname(__FILE__) . '/functions/stg_setup.php');
		require_once(dirname(__FILE__) . '/functions/stg_season.php');
		require_once(dirname(__FILE__) . '/functions/stg_widget.php');
		require_once(dirname(__FILE__) . '/functions/stg_admin.php');
		require_once(dirname(__FILE__) . '/functions/stg_status.php');
		require_once(dirname(__FILE__) . '/functions/stg_feeds.php');	
		
		require_once(dirname(__FILE__) . '/functions/transient/class-stage-transient.php');	
		require_once(dirname(__FILE__) . '/functions/transient/class-stage-transients.php');	
			
		require_once(dirname(__FILE__) . '/functions/stg_listing_page.php');	
		require_once(dirname(__FILE__) . '/functions/stg_calendar.php');	
		require_once(dirname(__FILE__) . '/functions/stg_context.php');	
		require_once(dirname(__FILE__) . '/functions/stg_filter.php');	
		require_once(dirname(__FILE__) . '/functions/stg_tags.php');	

		require_once(dirname(__FILE__) . '/functions/extensions/stg_extensions_updater.php');	
		require_once(dirname(__FILE__) . '/functions/extensions/stg_extensions_promo.php');	

		require_once(dirname(__FILE__) . '/functions/stg_importer.php');	

		require_once(dirname(__FILE__) . '/functions/evsug/class-stage-evsug-suggest.php');	

		if (is_admin()) {
		} else {
			require_once(dirname(__FILE__) . '/functions/stg_frontend.php');
		}
		require_once(dirname(__FILE__) . '/integrations/wordpress-seo.php');
		require_once(dirname(__FILE__) . '/integrations/jetpack-featured-content.php');
		
		require_once(dirname(__FILE__) . '/functions/deprecated/stg_cart.php');	
		require_once(dirname(__FILE__) . '/functions/deprecated/class-stg-order.php');
		require_once(dirname(__FILE__) . '/functions/deprecated/class-stage-custom-css.php');
		
	}
	
	public function seasons($PostClass = false) {
		return $this->get_seasons($PostClass);
	}		

	function activate() {
		wp_schedule_event( time(), 'stg_schedule', 'stg_cron');

		//defines the post types so the rules can be flushed.
		$this->setup->init();

		//and flush the rules.
		flush_rewrite_rules();		
	}
	
	/**
	 * Cleans up after plugin deactivation.
	 * 
	 * @since 	0.?
	 * @since	0.15.33	No longer removes all order indexes.
	 *			Fixes #274.
	 * @return 	void
	 */
	function deactivate() {
		wp_clear_scheduled_hook('stg_cron');
		flush_rewrite_rules();		
	}

	function update() {
		$this->activate();
	}


 
 	/**
 	 * Fires the `stg_loaded` action.
 	 * 
 	 * Use this to safely load plugins that depend on Stage.
 	 *
 	 * @access public
 	 * @return void
 	 */
 	function stg_loaded() {
		do_action('stg_loaded');
	}

	/*
	 * Private functions.
	 */
	 
	private function get_seasons($PostClass=false) {
		$args = array(
			'post_type'=>STG_Season::post_type_name,
			'posts_per_page' => -1,
			'orderby' => 'title'
		);
		
		$posts = get_posts($args);
			
		$seasons = array();
		for ($i=0;$i<count($posts);$i++) {
			$seasons[] = new STG_Season($posts[$i], $PostClass);
		}
		return $seasons;
	}


	/**
	 * Deprecated functions. 
	 *
	 * @deprecated 0.4.
	 */

	function compile_events($args=array()) {
		return $this->events->html($args);
	}
	
	private function get_events($PostClass = false) {
		return $this->events();
	}

	function render_events($args=array()) {
		echo $this->compile_events($args);
	}

	private function get_productions($PostClass = false) {
		return $this->productions();
	}

	function render_productions($args=array()) {
		return $this->productions->html_listing();
	}

 	/*
 	 * For backward compatibility purposes
 	 * Use old stage options for style options and tickets options.
 	 * As of v0.8 style options and tickets options are stored seperately.
 	 */
 	
 	function deprecated_options() {
	 	if (empty($this->stg_style_options)) {
		 	$this->stg_style_options = get_option( 'stage' );
	 	}
	 	if (empty($this->stg_tickets_options)) {
		 	$this->stg_tickets_options = get_option( 'stage' );
	 	}
 	}
}

/**
 * Init WP_Stage class
 *
 * @since	0.?
 * @since	0.15.24	Explicitly register $stage_events as a global variable.
 *					See: https://example.invalid/component/issues/245 
 */
global $stage_events;
$stage_events = new WP_Stage();


?>
