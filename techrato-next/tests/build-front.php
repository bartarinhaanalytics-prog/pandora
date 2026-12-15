<?php
$GLOBALS['TK_CTX'] = 'list';
require __DIR__ . '/wp-stub.php';
ob_start();
include get_template_directory() . '/front-page.php';
$html = ob_get_clean();
$html = str_replace( 'assets-root/', '/home/user/pandora/techrato-next/', $html );
$html = str_replace( 'href="style.css"', 'href="/home/user/pandora/techrato-next/style.css"', $html );
file_put_contents( __DIR__ . '/next-front.html', $html );
echo "built " . strlen( $html ) . " bytes\n";
