<?php
/* Copyright 2026 Dan Landon.
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License version 2,
 * as published by the Free Software Foundation.
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 */

/* Load Unraid security functions. */
$docroot = $_SERVER['DOCUMENT_ROOT'] ?: '/usr/local/emhttp';
require_once "$docroot/webGui/include/Secure.php";

/* Allow temporary file cleanup if the download is interrupted. */
ignore_user_abort(true);

/* Define the available Cache Dirs log files. */
$log_files = [
	'/var/log/cache_dirs.log',
	'/var/log/cache_dirs.csv',
	'/var/log/cache_dirs_lost_cache.csv',
];

/* Include only existing, readable log files. */
$files = [];

foreach ($log_files as $file) {
	if (is_file($file) && is_readable($file)) {
		$files[] = escapeshellarg($file);
	}
}

/* Create a timestamped download filename. */
$filename	= 'cache_dirs-logs-'.date('Y-m-d_H-i-s').'.zip';
$zip_file	= false;
$error		= '';
$status		= 500;

if (empty($files)) {
	$status	= 404;
	$error	= 'Cache Dirs log files are unavailable.';
} else {
	/* Create a unique temporary file in RAM. */
	$zip_file = tempnam('/tmp', 'cache_dirs_logs_');

	if ($zip_file !== false) {
		/* Create the archive without directory paths. */
		$cmd = '/usr/bin/zip -q -j - '.implode(' ', $files).' > '.escapeshellarg($zip_file).' 2>/dev/null';
		exec($cmd, $output, $rc);

		/* Verify the archive was successfully created. */
		clearstatcache(true, $zip_file);

		if ($rc === 0 && filesize($zip_file) > 0) {
			/* Download the completed archive. */
			header('Content-Type: application/zip');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header('Content-Length: '.filesize($zip_file));
			header('Cache-Control: no-store');
			header('X-Content-Type-Options: nosniff');

			readfile($zip_file);
		} else {
			$error = 'Unable to create the Cache Dirs log archive.';
		}
	} else {
		$error = 'Unable to create a temporary file.';
	}
}

/* Remove the temporary archive. */
if ($zip_file !== false && is_file($zip_file)) {
	@unlink($zip_file);
}

/* Report any errors. */
if ($error !== '') {
	http_response_code($status);
	header('Content-Type: text/plain; charset=UTF-8');
	echo $error;
}
?>
