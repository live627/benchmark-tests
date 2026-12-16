<?php

function formatBytes(int $bytes): string {
	$units = ['B', 'KB', 'MB', 'GB'];
	$i = 0;
	while ($bytes >= 1024 && $i < count($units) - 1) {
		$bytes /= 1024;
		$i++;
	}
	return sprintf("%.2f %s", $bytes, $units[$i]);
}

function getFunctionsByPrefix(string $prefix): array
{
	$functions = get_defined_functions();

	return array_values(
		array_filter(
			$functions['user'],
			static function (string $fn) use ($prefix): bool {
				return stripos($fn, $prefix) === 0;
			}
		)
	);
}
