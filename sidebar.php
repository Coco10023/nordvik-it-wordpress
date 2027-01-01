<?php
/**
 * Temats sidopanel.
 *
 * @package Nordvik_IT
 */

if ( ! is_active_sidebar( 'nordvik-sidebar' ) ) {
	return;
}
?>

<aside class="site-sidebar" aria-label="Sidopanel">

	<?php dynamic_sidebar( 'nordvik-sidebar' ); ?>

</aside>