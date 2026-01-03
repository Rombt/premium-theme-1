<?php
/**
 * Search Results Template.
 *
 * @package rmbt
 */

get_header();
get_template_part( 'template-parts/parts/head-pages' );
global $rmbt_theme_options;
?>

<main>
	<div class="rmbt-full-width rmbt-search-full-width">
		<section class="rmbt-container rmbt-search">
			<?php if ( have_posts() ) : ?>
			<h2 class='title-section'>
				<?php echo esc_html__( 'Search Results for:', 'premium-theme-1' ); ?>
			</h2>
				<?php if ( is_search() && '' !== get_search_query() ) : ?>
					<p class='subtitle-section'>
							<?php echo esc_html( get_search_query() ); ?>
					</p>
				<?php endif ?>
			<div class="rmbt-search__row">
				<?php
				if ( $rmbt_theme_options['rmbt-sidebar-switch'] && '1' === $rmbt_theme_options['rmbt-sidebar-radio'] ) {
					get_sidebar( 'left' );
				}
				?>

				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>

				<?php	the_posts_navigation(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
				<?php
				if ( $rmbt_theme_options['rmbt-sidebar-switch'] && '2' === $rmbt_theme_options['rmbt-sidebar-radio'] ) {
					get_sidebar( 'right' );
				}
				?>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
