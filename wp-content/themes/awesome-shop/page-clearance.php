<?php
/**
 * Template Name: Clearance Page
 *
 * @package Awesome_Shop
 */

get_header();
?>
<div id="primary" class="content-area vm-full-width-page">
	<main id="main" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
</div>
<?php
get_footer();
