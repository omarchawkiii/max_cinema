<?php

// Bridge front controller so the app can be served from http://localhost/max_cinema/
// without exposing "/public" in the URL, and without changing the Apache/vhost config.
// __DIR__ inside public/index.php still resolves correctly to the public/ folder
// (PHP's __DIR__ is always based on the file's own location, not the includer's),
// so every autoload/bootstrap path inside it keeps working unchanged.
require __DIR__.'/public/index.php';
