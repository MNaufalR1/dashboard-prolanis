<?php

echo "<pre>";

echo "Extension loaded: ";
var_dump(extension_loaded('zip'));

echo "Class exists: ";
var_dump(class_exists('ZipArchive'));

echo "Loaded extensions:\n";
print_r(get_loaded_extensions());