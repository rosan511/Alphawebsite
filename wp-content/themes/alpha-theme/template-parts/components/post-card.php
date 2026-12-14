<?php
/**
 * Post row for lists. Used in loops, or with $args from alpha_get_home_insights().
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

$item = ! empty( $args ) ? $args : array(
	'title'   => alpha_plain( get_the_title() ),
	'cat'     => ( $c = get_the_category() ) ? $c[0]->name : '',
	'excerpt' => alpha_plain( get_the_excerpt() ),
	'url'     => get_permalink(),
	'date'    => get_the_date(),
	'iso'     => get_the_date( 'c' ),
);
$url = isset( $item['url'] ) ? $item['url'] : '';
?>
<article class="post-row reveal">
	<div class="post-row__meta">
		<?php if ( ! empty( $item['cat'] ) ) : ?><span class="post-row__cat"><?php echo esc_html( $item['cat'] ); ?></span><?php endif; ?>
		<?php if ( ! empty( $item['date'] ) ) : ?><time datetime="<?php echo esc_attr( $item['iso'] ); ?>"><?php echo esc_html( $item['date'] ); ?></time><?php endif; ?>
	</div>
	<div class="post-row__body">
		<h3><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item['title'] ); ?></a><?php else : ?><?php echo esc_html( $item['title'] ); ?><?php endif; ?></h3>
		<p><?php echo esc_html( $item['excerpt'] ); ?></p>
		<?php if ( ! $url ) : ?><?php echo alpha_placeholder_note( __( 'Sample topic: replaced automatically when posts are published', 'alpha' ) ); ?><?php endif; ?>
	</div>
</article>
