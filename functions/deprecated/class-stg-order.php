<?php
/**
 * STG_Order class.
 * @deprecated	0.15.13
 */
class STG_Order {
	var $meta_key = STAGE_ORDER_INDEX_KEY;

	function update_post_order() {
		Stage_Event_Order::update_order_indexes();
	}

}
