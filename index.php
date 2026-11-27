<?php
/**
 * Fallback template (journal / posts index).
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="nb-wrap nb-page">
	<header class="nb-grid nb-page__head">
		<p class="nb-index"><span>(—)</span> <?php esc_html_e( 'Journal', 'northbridge' ); ?></p>
		<h1 class="nb-page__title"><?php esc_html_e( 'Notes from the shop', 'northbridge' ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<ol class="nb-journal" role="list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li <?php post_class( 'nb-journal__item' ); ?>>
					<time class="nb-index" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<h2 class="nb-journal__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</li>
			<?php endwhile; ?>
		</ol>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing published yet.', 'northbridge' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
