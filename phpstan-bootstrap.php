<?php

/*
 * PHPStan needs more than PHP's default of 128 MB when its cache is empty.
 * A higher or unlimited setting stays as it is.
 */
$limit = ini_parse_quantity((string) ini_get('memory_limit'));

if ($limit !== -1 && $limit < ini_parse_quantity('1G')) {
    ini_set('memory_limit', '1G');
}
