<?php

$print_img = function($img) {
	printf('<div style="max-width:300px;"><img style="max-width:100%%;height:auto;" src="%s"></div>',$img['url']);
};

if ( have_rows('layout_field') ) {
	?><h2>Layouts</h2><?php

	$layouts = [
		'file_layout'    => 'file_in_layout',
		'nondrop_file'   => 'non_drop_file_in_layout',
		'image_layout'   => 'layout_image',
		'gallery_layout' => 'layout_gallery',
	];

	while ( have_rows('layout_field') ) {
		the_row();
		$field = $layouts[get_row_layout()];
		?><h3><?php echo get_row_layout(); ?></h3><?php
		$print_img(get_sub_field($field));
	}
}

?><h2>Repeated Image</h2><?php

while ( have_rows('repeated_image') ) {
	the_row();
	$print_img(get_sub_field('repeated_image'));
}

?><h2>File</h2><?php

var_dump(get_field('file'));

?><h2>Image</h2><?php
$print_img(get_field('image'));


?><h2>Small Image</h2><?php
$print_img(get_field('small_image'));

?><h2>Gallery</h2><?php

if ( $gal = get_field('gallery') ) {
	array_map($print_img,$gal);
}
