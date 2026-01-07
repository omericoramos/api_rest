<?php

function api(string $path = '', string $version = 'v1'): string
{
    $path = ltrim($path, '/');

    return $path ? "/api/{$version}/{$path}" : "/api/{$version}";
}
