<?php
/**
 * Default page template.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'nb-wrap nb-page' ); ?>>
		<header class="nb-grid nb-page__head">
			<p class="nb-index"><span>(—)</span> <?php bloginfo( 'name' ); ?></p>
			<h1 class="nb-page__title"><?php the_title(); ?></h1>
		</header>
		<div class="nb-grid">
			<div class="nb-prose nb-page__content"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
