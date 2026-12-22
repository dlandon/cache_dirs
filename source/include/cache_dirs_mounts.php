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

/* Return eligible physical scan roots for all storage, array disks, or pools. */
function cache_dirs_mounts(array $var, array $disks, ?array $pools = null, string $scope = 'all'): array {
	$mounts = [];

	if (($var['mdState'] ?? '') === 'STARTED') {
		foreach ($disks as $disk) {
			$name = $disk['name'] ?? '';
			$type = $disk['type'] ?? '';
			$path = $disk['fsMountpoint'] ?? '';

			/* Accept only canonical, mounted, single-level Unraid paths. */
			if (($disk['fsStatus'] ?? '') !== 'Mounted' || $path !== '/mnt/'.$name ||
				!preg_match('~^[^./\x00-\x1f][^/\x00-\x1f]*$~D', $name) ||
				in_array($name, ['disks', 'remotes', 'rootshare', 'user', 'user0', 'addons', 'RecycleBin'], true)) {
				continue;
			}

			if (in_array($scope, ['all', 'array'], true) && $type === 'Data' && preg_match('/^disk[1-9][0-9]*$/D', $name)) {
				if ((string)($disk['rotational'] ?? '') !== '0') {
					$mounts[] = $path;
				}
			} elseif (in_array($scope, ['all', 'pools'], true) && $type === 'Cache' && ($pools === null || in_array($name, $pools, true))) {
				if (!cache_dirs_ssd_pool($disk, $disks)) {
					$mounts[] = $path;
				}
			}
		}
	}

	return array_values(array_unique($mounts));
}

/* Keep a pool eligible if any member is rotational or membership is uncertain. */
function cache_dirs_ssd_pool(array $pool, array $disks): bool {
	$width = (int)($pool['fsWidth'] ?? 0);
	$groups = (int)($pool['fsGroups'] ?? 0);
	$members = 0;
	$all_ssd = true;
	$pattern = '/^'.preg_quote($pool['name'], '/').'[0-9]+$/D';

	foreach ($disks as $disk) {
		if (($disk['type'] ?? '') !== 'Cache') {
			continue;
		}

		/* Secondary slots may have a numbered name and no mount point. */
		if (($disk['fsMountpoint'] ?? '') === $pool['fsMountpoint'] ||
			preg_match($pattern, $disk['name'] ?? '')) {
			$members++;
			if ((string)($disk['rotational'] ?? '') !== '0') {
				$all_ssd = false;
			}
		}
	}

	return $all_ssd && $width > 0 && $groups > 0 && $members === $width * $groups;
}

/* Direct CLI invocation prints one mount point per line without starting a scan. */
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
	$state = '/var/local/emhttp/';
	$var = parse_ini_file($state.'var.ini', false, INI_SCANNER_RAW);
	$disks = parse_ini_file($state.'disks.ini', true, INI_SCANNER_RAW);
	$status = 1;

	$scope = $argv[1] ?? '--all';
	if ($argc > 2 || !in_array($scope, ['--all', '--array', '--pools'], true)) {
		fwrite(STDERR, "Usage: php cache_dirs_mounts.php [--all|--array|--pools]".PHP_EOL);
		$status = 2;
	} elseif (isset($var['mdState']) && !empty($disks)) {
		foreach (cache_dirs_mounts($var, $disks, null, substr($scope, 2)) as $path) {
			echo $path.PHP_EOL;
		}
		$status = 0;
	}

	exit($status);
}
?>
