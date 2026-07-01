<?php
/**
 * Lints all runtime PHP files.
 *
 * @package SvgIconsForElementor
 */

$root = dirname( __DIR__ );
$paths = array(
	$root . '/svg-icons-for-elementor.php',
	$root . '/includes',
	$root . '/build',
	$root . '/tools',
	$root . '/tests',
);

$files = array();

foreach ( $paths as $path ) {
	if ( is_file( $path ) ) {
		$files[] = $path;
		continue;
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $path, FilesystemIterator::SKIP_DOTS )
	);

	foreach ( $iterator as $file ) {
		if ( 'php' === $file->getExtension() ) {
			$files[] = $file->getPathname();
		}
	}
}

sort( $files );

foreach ( $files as $file ) {
	$command = 'php -l ' . escapeshellarg( $file );
	$output  = array();
	$code    = 0;
	exec( $command, $output, $code );

	if ( 0 !== $code ) {
		fwrite( STDERR, implode( PHP_EOL, $output ) . PHP_EOL );
		exit( $code );
	}
}

echo 'PHP lint passed for ' . count( $files ) . " files.\n";
