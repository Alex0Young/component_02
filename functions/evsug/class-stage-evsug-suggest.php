<?php
	
/**
 * Stage Evsug Suggest class.
 *
 * Manages sync suggestions from Evsug.
 *
 * @since	0.17
 */
class Stage_Evsug_Suggest {
	
	function __construct() {
		
		add_action( 'wp_ajax_stg_evsug_suggest', array( $this, 'get_suggestion_html' ) );

		add_action( 'admin_menu', array( $this, 'add_admin_menu' ), 20 );

	}
	
	
	/**
	 * Add the extensions page to the admin menu.
	 *
	 * @since	0.17.1
	 * @return 	void
	 */
	function add_admin_menu() {
		add_submenu_page(
			'stage-events',
			__( 'Import events','stage' ),
			__( 'Import events', 'stage' ),
			'manage_options',
			'stg_evsug',
			array( $this, 'get_admin_page' )
		);
	}
	
	/**
	 * Outputs the HTML for the Import events page.
	 *
	 * @since	0.17.1
	 * @return 	void
	 */
	function get_admin_page() {
		
		?><div class="wrap wrap_stg_evsug_suggestions">
			<h1><?php esc_html_e( 'Import events','stage' ); ?></h1>
			<p><?php _e( 'Learn how to import events from your existing ticketing solution in to Stage Events with one of the following guides:', 'stage' ); ?></p><?php


			// Submit request to the Evsug API.
			$response = $this->get( 'suggest/stage/' );
	
			if ( is_wp_error( $response ) ) {
				return;
			}
			
			$stages = json_decode( wp_remote_retrieve_body( $response ) );
	
			?><div class="widefat">
				<?php
				foreach ( $stages as $stage ) {
					
					$url = $this->get_howto_url_for_stage( $stage->name );
					$url = add_query_arg(
						array(
							'utm_source'   => 'plugin-evsug-suggestions-page',
							'utm_medium'   => 'plugin-card',
							'utm_campaign' => 'admin',
							'utm_content'  => urlencode( $stage->name ),
						), $url
					);
					
					?><div class="plugin-card">
						<div class="plugin-card-top">
							<div class="name column-name">
								<h3>
									<a href="<?php echo $url; ?>"><?php 
										echo esc_html( $stage->title ); 
										?><span class="plugin-icon"><img src="<?php echo $stage->logo; ?>"></span>
									</a>
								</h3>
							</div>
		
							<div class="action-links">
								<ul class="plugin-action-buttons">
									<li>
										<a href="<?php echo $url; ?>" class="button"><?php _e( 'Get started','stage' ); ?></a>
									</li>
		
								</ul>
							</div>
		
							<div class="desc column-description"><?php
								esc_html_e( sprintf( 'Import %s events into Stage Events.', $stage->title ), 'stage' ); ?></div>
						</div>
		
					</div><?php
				}
			?></div>
		</div><?php

	}
	
	function get( $endpoint ) {
		
		$transient_key = 'stg_evsug_get_'.$endpoint;
		
		if ( false === ( $response = get_transient( $transient_key ) ) ) {
			
			$url = 'https://api.example.invalid/evsug/v1/'.$endpoint;
			$response = wp_remote_get( $url );
			
			set_transient( $transient_key, $response, HOUR_IN_SECONDS );
			
		}
		
		return $response;
	}
	
	function get_howto_url_for_stage( $name ) {
		return sprintf( 'https://example.invalid/import-%s-into-stage-for-wordpress/', $name );
	}
	
	/**
	 * Gets a sync suggestion from Evsug for a tickets URL.
	 * 
	 * @since	0.17
	 * @return 	void
	 */
	function get_suggestion_html() {
		
		// Bail if no tickets URL is submitted.
		if ( empty( $_POST[ 'tickets_url' ] ) ) {
			wp_die();
		}
		
		// Only send the hostname of the tickets URL.
		$url_parts = parse_url( $_POST[ 'tickets_url' ] );
		if ( empty( $url_parts[ 'host' ] ) ) {
			wp_die();
		}
		
		// Submit request to the Evsug API.
		$response = $this->get( 'suggest/stage/?tickets_url='.$url_parts[ 'host' ] );
		
		if ( is_wp_error( $response ) ) {
			wp_die();
		}
		
		$body = json_decode( wp_remote_retrieve_body( $response ) );
		
		// Bail if there is no suggestin for this tickets URL.
		if ( empty( $body ) ) {
			wp_die();
		}
		
		// Output the suggestion.
		if ( !empty( $body->logo ) ) {		
			?><img src="<?php echo $body->logo; ?>"> <?php
		}

		printf( __( 'Tired of copy-pasting? Learn how to sync your %s events with this <a href="%s">guide</a>.', 'stage' ), $body->title, $this->get_howto_url_for_stage( $body->name ) );
		
		wp_die();
	}
	
	
}