<?php
/**
 * Empty Quick View modal shell — populated via Ajax (see assets/js/main.js
 * and inc/ajax.php: stride_ajax_quick_view). Printed once, in footer.php.
 *
 * @package StrideCommerce
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WooCommerce' ) ) {
	return;
}
?>
<div id="stride-quick-view" class="stride-quick-view fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Quick view', 'stride-commerce' ); ?>">
	<div class="absolute inset-0 bg-primary-900/60" data-stride-quick-view-close></div>
	<div class="relative mx-auto my-8 max-h-[calc(100vh-4rem)] w-[calc(100%-2rem)] max-w-3xl overflow-y-auto rounded-lg bg-white p-6 shadow-lg sm:p-8">
		<button type="button" class="btn-icon absolute right-4 top-4" data-stride-quick-view-close>
			<span class="sr-only"><?php esc_html_e( 'Close', 'stride-commerce' ); ?></span>
			<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
		</button>
		<div class="stride-quick-view-content" aria-live="polite">
			<div class="flex h-64 items-center justify-center text-ink-300">
				<svg class="h-8 w-8 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" stroke-dasharray="40" stroke-linecap="round"/></svg>
			</div>
		</div>
	</div>
</div>
