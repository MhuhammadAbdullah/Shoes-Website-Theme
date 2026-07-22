<?php
/**
 * Blog sidebar — shown on single posts and blog archives.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) || ! is_active_sidebar( 'sidebar-blog' ) ) {
	return;
}
?>
<div class="space-y-6">
	<?php dynamic_sidebar( 'sidebar-blog' ); ?>
</div>
