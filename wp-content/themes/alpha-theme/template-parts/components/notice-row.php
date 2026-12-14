<?php
/**
 * Notice row.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$important = get_post_meta( get_the_ID(), '_alpha_notice_important', true );
$file      = get_post_meta( get_the_ID(), '_alpha_notice_file', true );
$types     = get_the_terms( get_the_ID(), 'alpha_notice_type' );
?>
<article class="notice-row reveal">
	<time class="notice-row__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
		<span><?php echo esc_html( get_the_date( 'j' ) ); ?></span>
		<?php echo esc_html( get_the_date( 'M Y' ) ); ?>
	</time>
	<div>
		<p class="notice-row__meta">
			<?php if ( $important ) : ?><strong class="tag"><?php esc_html_e( 'Important', 'alpha' ); ?></strong><?php endif; ?>
			<?php if ( $types && ! is_wp_error( $types ) ) : ?><?php echo esc_html( $types[0]->name ); ?><?php endif; ?>
		</p>
		<h2><a href="<?php the_permalink(); ?>"><?php echo esc_html( alpha_plain( get_the_title() ) ); ?></a></h2>
		<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( alpha_plain( get_the_excerpt() ) ); ?></p><?php endif; ?>
		<?php if ( $file ) : ?><a class="text-link" href="<?php echo esc_url( $file ); ?>"><?php esc_html_e( 'Download attachment', 'alpha' ); ?></a><?php endif; ?>
	</div>
</article>
