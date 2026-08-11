<?php
// Script to generate high quality WordPress.org plugin banner and icon assets using PHP GD.

$assets_dir = __DIR__ . '/headlessnext-connector';
if ( ! is_dir( $assets_dir ) ) {
    mkdir( $assets_dir, 0755, true );
}

function create_gradient_image( $width, $height, $start_color, $end_color ) {
    $img = imagecreatetruecolor( $width, $height );
    for ( $y = 0; $y < $height; $y++ ) {
        $r = (int) ( $start_color[0] + ( $end_color[0] - $start_color[0] ) * ( $y / $height ) );
        $g = (int) ( $start_color[1] + ( $end_color[1] - $start_color[1] ) * ( $y / $height ) );
        $b = (int) ( $start_color[2] + ( $end_color[2] - $start_color[2] ) * ( $y / $height ) );
        $col = imagecolorallocate( $img, $r, $g, $b );
        imageline( $img, 0, $y, $width, $y, $col );
    }
    return $img;
}

// 1. Generate icon-256x256.png
$icon256 = create_gradient_image( 256, 256, [79, 70, 229], [124, 58, 237] ); // Indigo to Purple
$white = imagecolorallocate( $icon256, 255, 255, 255 );
$light_blue = imagecolorallocate( $icon256, 191, 219, 254 );

// Draw abstract connection nodes/lightning shape
imagefilledellipse( $icon256, 80, 128, 40, 40, $white );
imagefilledellipse( $icon256, 176, 80, 30, 30, $light_blue );
imagefilledellipse( $icon256, 176, 176, 30, 30, $light_blue );
imagesetthickness( $icon256, 6 );
imageline( $icon256, 80, 128, 176, 80, $white );
imageline( $icon256, 80, 128, 176, 176, $white );

imagepng( $icon256, $assets_dir . '/icon-256x256.png' );
imagedestroy( $icon256 );

// 2. Generate icon-128x128.png
$icon128 = imagecreatetruecolor( 128, 128 );
$src256 = imagecreatefrompng( $assets_dir . '/icon-256x256.png' );
imagecopyresampled( $icon128, $src256, 0, 0, 0, 0, 128, 128, 256, 256 );
imagepng( $icon128, $assets_dir . '/icon-128x128.png' );
imagedestroy( $icon128 );
imagedestroy( $src256 );

// 3. Generate banner-772x250.png
$banner = create_gradient_image( 772, 250, [30, 27, 75], [79, 70, 229] ); // Dark Navy to Deep Indigo
$white = imagecolorallocate( $banner, 255, 255, 255 );
$sub_text_color = imagecolorallocate( $banner, 199, 210, 254 );

// Draw connection graphic on right side of banner
imagefilledellipse( $banner, 580, 125, 60, 60, $white );
imagefilledellipse( $banner, 680, 75, 45, 45, $sub_text_color );
imagefilledellipse( $banner, 680, 175, 45, 45, $sub_text_color );
imagesetthickness( $banner, 8 );
imageline( $banner, 580, 125, 680, 75, $white );
imageline( $banner, 580, 125, 680, 175, $white );

// Add text using built-in font
imagestring( $banner, 5, 50, 90, "HeadlessNext Connector", $white );
imagestring( $banner, 4, 50, 125, "On-Demand Next.js ISR Revalidation for WordPress", $sub_text_color );
imagestring( $banner, 3, 50, 155, "Fast | Asynchronous | Secure Shared Secret", $sub_text_color );

imagepng( $banner, $assets_dir . '/banner-772x250.png' );
imagedestroy( $banner );

echo "Assets generated successfully in " . $assets_dir . "\n";
