<?php
$directory = __DIR__;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$filesFixed = 0;

foreach ($iterator as $fileinfo) {
    if (!$fileinfo->isFile()) continue;
    
    // Process .php files (including .blade.php)
    $ext = $fileinfo->getExtension();
    if ($ext !== 'php') continue;
    
    $path = $fileinfo->getPathname();
    $content = file_get_contents($path);
    
    if (strpos($content, '<<<<<<< HEAD') !== false) {
        // Pattern to match Git conflict markers
        // non-greedy match for HEAD content and incoming content
        $pattern = '/<<<<<<< HEAD\r?\n(.*?)\r?\n=======\r?\n.*?\r?\n>>>>>>> [^\n]*/s';
        
        $count = 0;
        $newContent = preg_replace($pattern, '$1', $content, -1, $count);
        
        if ($count > 0 && $newContent !== null) {
            file_put_contents($path, $newContent);
            echo "Fixed $count conflicts in: $path\n";
            $filesFixed++;
        } else {
            echo "Failed to fix with regex in: $path\n";
        }
    }
}

echo "Total files fixed: $filesFixed\n";
