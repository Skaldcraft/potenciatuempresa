<?php
/**
 * Template for single post view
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
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'pte-single-post' ); ?>>

			<header class="pte-single-header">
				<?php
				$categories = get_the_category();
				if ( ! empty( $categories ) ) :
					?>
					<span class="pte-single-cat"><?php echo esc_html( $categories[0]->name ); ?></span>
				<?php endif; ?>

				<h1 class="pte-single-title"><?php the_title(); ?></h1>

	
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="pte-single-thumb">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>

			<div class="pte-single-content">
				<?php the_content(); ?>
			</div>

			<?php
			wp_link_pages( [
				'before' => '<div class="pte-single-pages">' . esc_html__( 'Páginas:', 'astra' ),
				'after'  => '</div>',
			] );
			?>

			<footer class="pte-single-footer">
				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					?>
					<div class="pte-single-tags">
						<?php foreach ( $tags as $tag ) : ?>
							<a class="pte-tag" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</footer>

		</article>

		<nav class="pte-post-nav">
			<div class="pte-post-nav-prev">
				<?php previous_post_link( '<span class="pte-nav-label">Anterior</span> %link' ); ?>
			</div>
			<div class="pte-post-nav-next">
				<?php next_post_link( '<span class="pte-nav-label">Siguiente</span> %link' ); ?>
			</div>
		</nav>

		<?php
		$related = get_posts( [
			'category__in' => wp_get_post_categories( get_the_ID() ),
			'post__not_in' => [ get_the_ID() ],
			'posts_per_page' => 3,
		] );

		if ( $related ) :
			?>
			<section class="pte-related">
				<h2 class="pte-related-title">Relacionados</h2>
				<div class="pte-related-grid">
					<?php foreach ( $related as $post ) : setup_postdata( $post ); ?>
						<a class="pte-related-card" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="pte-related-thumb">
									<?php the_post_thumbnail( 'medium' ); ?>
								</div>
							<?php endif; ?>
							<h3><?php the_title(); ?></h3>
							<span class="pte-related-date"><?php echo get_the_date(); ?></span>
						</a>
					<?php endforeach; wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endif; ?>



	<?php endwhile; ?>

	<?php astra_primary_content_bottom(); ?>

</div>

<?php
if ( astra_page_layout() === 'right-sidebar' ) {
	get_sidebar();
}

get_footer();
