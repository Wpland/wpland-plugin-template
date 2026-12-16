#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Fail if any path or file content matches legacy / locale-locked terms.
 * Meta files that define the pattern are excluded from content scans.
 */

$root = dirname(__DIR__);

$excludedPathFragments = [
	'/.git/',
	'/vendor/',
	'/node_modules/',
	'/.phpunit.cache/',
	'/scripts/check-forbidden-terms.php',
	'/tests/Unit/BrandGuardTest.php',
	'/package-lock.json',
];

$literals = [
	'howto' . 'wp',
	'how to ' . 'wp',
	'how' . 'towp',
	'blu' . 'wp',
	'persi' . 'an',
	'far' . 'si',
	'fa_' . 'IR',
	'fa-' . 'IR',
	'vibefar' . 'si',
	'jala' . 'li',
	'sham' . 'si',
	'vazir' . 'matn',
	'vaz' . 'ir',
	'irans' . 'ans',
	'pars' . 'pack',
	'nesh' . 'an',
	'kave' . 'negar',
	'meli' . 'payamak',
	'sms.' . 'ir',
	'zari' . 'npal',
	'woobo' . 'ti',
	'forouzan' . 'dea',
	'wb' . 'tap',
	'drdeb' . 'ug',
	'dr. ' . 'debug',
	'jaze' . 'be',
	'hire' . 'kit',
	'tagman' . 'ger',
	'card' . '-to-card',
	'card' . ' to card',
	'howtowp.ir',
	'.ir/',
];

// Short tokens: require boundaries so "artifact" does not match ifact, etc.
$wordBounded = [
	'ir' . 'an',
	'tom' . 'an',
	'ria' . 'l',
	'rial' . 's',
	'bal' . 'e',
	'irr',
	'sam' . 'an',
	'eit' . 'aa',
	'soro' . 'ush',
	'rubi' . 'ka',
	'wcs' . 's',
	'myb' . 'ot',
	'ifa' . 'ct',
	'tap' . 'in',
	'joh' . 'ar',
	'pa' . 'do',
	'sms' . 'ir',
	'HTW_',
	'htw_',
	'htw-',
	'--htw-',
];

$patternParts = [];
foreach ($literals as $term) {
	$patternParts[] = preg_quote($term, '/');
}
foreach ($wordBounded as $term) {
	$quoted = preg_quote($term, '/');
	$patternParts[] = '(?<![A-Za-z0-9_])' . $quoted . '(?![A-Za-z0-9_])';
}
$contentPattern = '/' . implode('|', $patternParts) . '/i';
$scriptPattern = '/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]/u';
$pathPattern = '/' . implode('|', array_map(static fn($t) => preg_quote($t, '/'), [
	'howto' . 'wp',
	'how' . 'towp',
	'blu' . 'wp',
	'ba' . 'le',
	'ir' . 'an',
	'persi' . 'an',
	'far' . 'si',
	'vibefar' . 'si',
	'jala' . 'li',
	'vaz' . 'ir',
	'fa' . '_ir',
	'drdeb' . 'ug',
])) . '|\\.mo$|\\.po$|woff2?$|-rtl\\.css$/i';

$fail = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
	if (!$file instanceof SplFileInfo || !$file->isFile()) {
		continue;
	}
	$path = $file->getPathname();
	$rel = substr($path, strlen($root) + 1);
	$norm = str_replace('\\', '/', $path);

	foreach ($excludedPathFragments as $frag) {
		if (str_contains($norm, $frag)) {
			continue 2;
		}
	}
	if (str_ends_with($rel, 'package-lock.json')) {
		continue;
	}

	if (preg_match($pathPattern, $rel) && !str_ends_with($rel, '.pot')) {
		fwrite(STDERR, "forbidden path: {$rel}\n");
		$fail = 1;
	}

	if (preg_match('/\.(png|jpe?g|gif|webp|zip|gz|mo|woff2?)$/i', $rel)) {
		continue;
	}

	$contents = @file_get_contents($path);
	if ($contents === false) {
		continue;
	}
	if (preg_match($contentPattern, $contents)) {
		fwrite(STDERR, "forbidden content: {$rel}\n");
		$fail = 1;
		continue;
	}
	if (preg_match($scriptPattern, $contents)) {
		fwrite(STDERR, "forbidden script: {$rel}\n");
		$fail = 1;
	}
}

if ($fail !== 0) {
	fwrite(STDERR, "check-forbidden-terms: FAIL\n");
	exit(1);
}
fwrite(STDOUT, "check-forbidden-terms: OK\n");
exit(0);
