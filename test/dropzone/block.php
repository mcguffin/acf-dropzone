<?php

$print_img = function($img) {
	printf('<div style="max-width:300px;"><img style="max-width:100%%;height:auto;" src="%s"></div>',$img['url']);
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

array_map($print_img,get_field('gallery'));
