<?php
/**
 * Template Name: Mejora continua (Blog)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( astra_page_layout() === 'left-sidebar' ) {
	get_sidebar();
}
?>

<div id="primary" <?php astra_primary_class(); ?>>

	<?php astra_primary_content_top(); ?>

	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;

	$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
	$blog_query = new WP_Query( [
		'post_type'      => 'post',
		'paged'          => $paged,
		'posts_per_page' => get_option( 'posts_per_page' ),
	] );

	if ( $blog_query->have_posts() ) :
		?>

		<div class="pte-blog-grid">
			<?php
			while ( $blog_query->have_posts() ) :
				$blog_query->the_post();
				?>

				<article <?php post_class( 'pte-blog-card' ); ?>>
					<a class="pte-blog-card-link" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="pte-blog-thumb">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</div>
						<?php else : ?>
							<div class="pte-blog-thumb pte-blog-thumb--empty"></div>
						<?php endif; ?>
					</a>

					<div class="pte-blog-body">
						<?php
						$categories = get_the_category();
						if ( ! empty( $categories ) ) :
							?>
							<span class="pte-blog-cat"><?php echo esc_html( $categories[0]->name ); ?></span>
						<?php endif; ?>

						<h2 class="pte-blog-heading">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<p class="pte-blog-excerpt"><?php echo get_the_excerpt(); ?></p>

						<a class="pte-blog-read" href="<?php the_permalink(); ?>">Leer entrada</a>
					</div>
				</article>

			<?php endwhile; ?>
		</div>

		<?php
		$total_pages = $blog_query->max_num_pages;
		if ( $total_pages > 1 ) :
			$current_page = max( 1, $paged );
			?>
			<div class="pte-blog-pagination">
				<?php
				echo paginate_links( [
					'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
					'format'    => '?paged=%#%',
					'current'   => $current_page,
					'total'     => $total_pages,
					'prev_text' => '&laquo; Anterior',
					'next_text' => 'Siguiente &raquo;',
				] );
				?>
			</div>
		<?php endif; ?>

		<?php
		wp_reset_postdata();
	endif;

	astra_primary_content_bottom();
	?>

</div>

<?php
if ( astra_page_layout() === 'right-sidebar' ) {
	get_sidebar();
}

get_footer();
