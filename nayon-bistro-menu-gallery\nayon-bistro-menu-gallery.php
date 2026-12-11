<?php
/*
Plugin Name: Nayon Bistro Menu & Gallery
Description: Registers Food Item CPT, Dish Categories, [bistro_menu] and [bistro_gallery] shortcodes for Project 3 (CO2/CO3).
Version: 1.0.0
Author: Imtiaj Uddin Nayon
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_register_food_cpt() {
	register_post_type( 'bistro_dish', array(
		'labels'      => array(
			'name'          => 'Food Menu Items',
			'singular_name' => 'Food Item',
		),
		'public'      => true,
		'has_archive' => true,
		'menu_icon'   => 'dashicons-carrot',
		'supports'    => array( 'title', 'editor', 'thumbnail' ),
	) );

	register_taxonomy( 'dish_category', 'bistro_dish', array(
		'label'        => 'Food Categories',
		'hierarchical' => true,
		'public'       => true,
	) );
}
add_action( 'init', 'nb_register_food_cpt' );

function nb_default_dishes() {
	return array(
		array( 'name' => 'Smoked Chicken Dumplings', 'cat' => 'starters', 'price' => '৳ 260', 'desc' => 'Steamed herb dumplings with chili-garlic oil.' ),
		array( 'name' => 'Crispy Lotus Stem', 'cat' => 'starters', 'price' => '৳ 290', 'desc' => 'Honey-sesame glazed crunchy lotus chips.' ),
		array( 'name' => 'Old Dhaka Kacchi Platter', 'cat' => 'mains', 'price' => '৳ 680', 'desc' => 'Aged basmati rice, tender mutton, saffron & borhani.' ),
		array( 'name' => 'Chargrilled Peri-Peri Salmon', 'cat' => 'mains', 'price' => '৳ 920', 'desc' => 'Served with herb mash and roasted asparagus.' ),
		array( 'name' => 'Saffron Rose Cheesecake', 'cat' => 'desserts', 'price' => '৳ 340', 'desc' => 'Velvety baked cheesecake infused with cardamom.' ),
		array( 'name' => 'Mint Calamansi Cooler', 'cat' => 'drinks', 'price' => '৳ 180', 'desc' => 'Sparkling citrus refresher with crushed garden mint.' ),
	);
}

function nb_menu_shortcode() {
	$dishes = nb_default_dishes();
	ob_start();
	?>
	<div class="menu-filters">
		<button class="menu-tab active" data-cat="all">All Dishes</button>
		<button class="menu-tab" data-cat="starters">Starters</button>
		<button class="menu-tab" data-cat="mains">Main Course</button>
		<button class="menu-tab" data-cat="desserts">Desserts</button>
		<button class="menu-tab" data-cat="drinks">Beverages</button>
	</div>
	<div class="menu-grid">
		<?php foreach ( $dishes as $d ) : ?>
			<article class="dish-card" data-cat="<?php echo esc_attr( $d['cat'] ); ?>">
				<div>
					<div class="dish-top">
						<span class="dish-cat"><?php echo esc_html( $d['cat'] ); ?></span>
						<span class="dish-price"><?php echo esc_html( $d['price'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $d['name'] ); ?></h3>
					<p><?php echo esc_html( $d['desc'] ); ?></p>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'bistro_menu', 'nb_menu_shortcode' );

function nb_gallery_shortcode() {
	$items = array(
		array( 'cls' => 'gal-1', 'title' => 'Wood-Fired Kacchi Table', 'desc' => 'Signature slow-cooked feast prepared fresh for dinner service.' ),
		array( 'cls' => 'gal-2', 'title' => 'Artisan Dessert Counter', 'desc' => 'Daily small-batch saffron cheesecakes and caramelized tarts.' ),
		array( 'cls' => 'gal-3', 'title' => 'Garden Herb Mocktails', 'desc' => 'Zero-proof botanical coolers crafted with local citrus.' ),
		array( 'cls' => 'gal-4', 'title' => 'Evening Dining Lounge', 'desc' => 'Warm ambient seating designed for family & campus gatherings.' ),
	);
	ob_start();
	?>
	<div class="gallery-grid">
		<?php foreach ( $items as $item ) : ?>
			<div class="gal-item <?php echo esc_attr( $item['cls'] ); ?>" data-title="<?php echo esc_attr( $item['title'] ); ?>" data-desc="<?php echo esc_attr( $item['desc'] ); ?>">
				<span>Click to inspect</span>
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'bistro_gallery', 'nb_gallery_shortcode' );
