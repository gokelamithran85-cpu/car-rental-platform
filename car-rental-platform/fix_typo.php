<?php
// fix_typo.php - Run this file once to fix all typos

function fixFile($filepath) {
    if(file_exists($filepath)) {
        $content = file_get_contents($filepath);
        // Replace incudes with includes (case-sensitive)
        $newContent = str_replace('includes/', 'includes/', $content);
        $newContent = str_replace('includes\\', 'includes\\', $newContent);
        $newContent = str_replace('includes.php', 'includes.php', $newContent);
        
        if($content !== $newContent) {
            file_put_contents($filepath, $newContent);
            echo "Fixed: $filepath\n";
        } else {
            echo "No changes needed: $filepath\n";
        }
    } else {
        echo "File not found: $filepath\n";
    }
}

// Get all PHP files recursively
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator('.'),
    RecursiveIteratorIterator::LEAVES_ONLY
);

echo "Starting to fix typos...\n\n";

foreach ($files as $file) {
    if($file->isFile() && $file->getExtension() == 'php') {
        fixFile($file->getPathname());
    }
}

echo "\nDone! Please refresh your browser.\n";
?>