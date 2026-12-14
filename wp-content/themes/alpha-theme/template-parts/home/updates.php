<?php
/**
 * Homepage: software projects (left) and latest articles / notices (right).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$projects = alpha_get_home_projects();
$insights = alpha_get_home_insights();
$notices  = post_type_exists( 'alpha_notice' ) ? get_posts( array( 'post_type' => 'alpha_notice', 'numberposts' => 3 ) ) : array();
?>
<section class="block block--grey" id="updates" aria-label="<?php esc_attr_e( 'Projects, articles and notices', 'alpha' ); ?>">
	<div class="container updates">
		<div class="updates__projects">
			<?php alpha_section_head( array( 'title' => alpha_mod( 'projects_title' ), 'text' => alpha_mod( 'projects_text' ), 'id' => 'projects-title', 'link_url' => '/projects/', 'link_text' => __( 'All projects', 'alpha' ) ) ); ?>
			<ul class="proj-mini">
				<?php foreach ( $projects as $p ) : ?>
					<li>
						<?php if ( ! empty( $p['image'] ) ) : ?><div class="proj-mini__img"><?php echo $p['image']; // Built and escaped by alpha_post_image(). ?></div><?php endif; ?>
						<h3><?php if ( ! empty( $p['url'] ) ) : ?><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a><?php else : ?><?php echo esc_html( $p['title'] ); ?><?php endif; ?></h3>
						<p><?php echo esc_html( $p['excerpt'] ); ?></p>
						<?php if ( ! empty( $p['placeholder'] ) ) : ?><?php echo alpha_placeholder_note( __( 'Screenshots and details needed', 'alpha' ) ); ?><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="updates__news">
			<?php alpha_section_head( array( 'title' => alpha_mod( 'insights_title' ), 'text' => alpha_mod( 'insights_text' ), 'id' => 'news-title' ) ); ?>
			<ul class="news">
				<?php foreach ( $notices as $n ) : ?>
					<li><span class="news__type"><?php esc_html_e( 'Notice', 'alpha' ); ?> &middot; <?php echo esc_html( get_the_date( '', $n ) ); ?></span><a href="<?php echo esc_url( get_permalink( $n ) ); ?>"><?php echo esc_html( alpha_plain( get_the_title( $n ) ) ); ?></a></li>
				<?php endforeach; ?>
				<?php foreach ( $insights as $item ) : ?>
					<li>
						<span class="news__type"><?php echo esc_html( $item['cat'] ?: __( 'Article', 'alpha' ) ); ?><?php if ( ! empty( $item['date'] ) ) : ?> &middot; <?php echo esc_html( $item['date'] ); ?><?php endif; ?></span>
						<?php if ( ! empty( $item['url'] ) ) : ?><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a><?php else : ?><span class="news__title"><?php echo esc_html( $item['title'] ); ?></span> <?php echo alpha_placeholder_note( __( 'Sample topic, replaced when you publish articles', 'alpha' ) ); ?><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="updates__links"><a href="<?php echo esc_url( alpha_insights_url() ); ?>"><?php esc_html_e( 'All articles', 'alpha' ); ?></a> <a href="<?php echo esc_url( get_post_type_archive_link( 'alpha_notice' ) ?: home_url( '/notices/' ) ); ?>"><?php esc_html_e( 'All notices', 'alpha' ); ?></a></p>
		</div>
	</div>
</section>
