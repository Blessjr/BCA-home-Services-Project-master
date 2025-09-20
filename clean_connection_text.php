<?php
/**
 * Script to remove "" text from web pages
 * This provides multiple methods depending on your needs
 */

// Method 1: Clean output buffer (for dynamic content)
function cleanOutputBuffer() {
    ob_start(function($buffer) {
        // Remove various forms of "" text
        $patterns = [
            '/connection\s+successful!?/i',
            '/connection\s+success/i',
            '/successfully\s+connected/i',
            '/connect\s+ok/i',
            '/connection\s+established/i'
        ];

        foreach ($patterns as $pattern) {
            $buffer = preg_replace($pattern, '', $buffer);
        }

        return $buffer;
    });
}

// Method 2: Clean specific file content
function cleanFileContent($filePath) {
    if (!file_exists($filePath)) {
        echo "File not found: $filePath\n";
        return false;
    }

    $content = file_get_contents($filePath);

    // Patterns to match various forms of ""
    $patterns = [
        '/connection\s+successful!?/i',
        '/connection\s+success/i',
        '/successfully\s+connected/i',
        '/connect\s+ok/i',
        '/connection\s+established/i',
        // Add HTML variants
        '/<[^>]*>connection\s+successful!?<[^>]*>/i',
        '/<div[^>]*>.*?connection\s+successful!?.*?<\/div>/i'
    ];

    $originalContent = $content;

    foreach ($patterns as $pattern) {
        $content = preg_replace($pattern, '', $content);
    }

    // Remove empty lines that might be left
    $content = preg_replace('/^\s*$/m', '', $content);

    if ($content !== $originalContent) {
        file_put_contents($filePath, $content);
        echo "Cleaned: $filePath\n";
        return true;
    } else {
        echo "No changes needed: $filePath\n";
        return false;
    }
}

// Method 3: Batch clean multiple files
function cleanMultipleFiles($directory, $fileExtensions = ['php', 'html', 'htm']) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory)
    );

    $cleanedFiles = 0;

    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $extension = strtolower($file->getExtension());

            if (in_array($extension, $fileExtensions)) {
                if (cleanFileContent($file->getPathname())) {
                    $cleanedFiles++;
                }
            }
        }
    }

    echo "Total files cleaned: $cleanedFiles\n";
}

// Method 4: Clean specific string/content
function cleanString($content) {
    $patterns = [
        '/connection\s+successful!?/i',
        '/connection\s+success/i',
        '/successfully\s+connected/i',
        '/connect\s+ok/i',
        '/connection\s+established/i'
    ];

    foreach ($patterns as $pattern) {
        $content = preg_replace($pattern, '', $content);
    }

    return trim($content);
}

// Method 5: Use as output buffer for all pages (put in header/config file)
function startCleanOutput() {
    ob_start();
    register_shutdown_function(function() {
        $content = ob_get_contents();
        ob_end_clean();

        // Clean the content
        $cleanContent = cleanString($content);
        echo $cleanContent;
    });
}

// Usage examples:

// For dynamic content - put this at the top of your pages
// cleanOutputBuffer();

// For cleaning specific files
// cleanFileContent('path/to/your/file.php');

// For batch cleaning all files in a directory
// cleanMultipleFiles('/path/to/your/website');

// For cleaning a string
// $cleanedText = cleanString($yourContent);

// AUTO-RUN MODE: Automatically clean current directory and subdirectories
echo "===  Text Cleaner ===\n";
echo "Starting cleanup process...\n\n";

// Set your website directory path here
$websiteDirectory = __DIR__; // Current directory where script is placed
// OR set specific path like: $websiteDirectory = '/var/www/html';

echo "Scanning directory: $websiteDirectory\n";
echo "File types to clean: PHP, HTML, HTM\n";
echo "----------------------------------------\n";

// Run the cleanup
cleanMultipleFiles($websiteDirectory);

echo "----------------------------------------\n";
echo "Cleanup completed!\n";

// Command line usage (optional - for manual runs)
if (php_sapi_name() === 'cli' && $argc >= 2) {
    $path = $argv[1];

    if (is_file($path)) {
        cleanFileContent($path);
    } elseif (is_dir($path)) {
        cleanMultipleFiles($path);
    } else {
        echo "Invalid path: $path\n";
        exit(1);
    }
}

// Alternative: Simple search and replace function
function simpleClean($content) {
    $searchTerms = [
        '',
        '',
        '',
        '',
        '',
        ''
    ];

    return str_ireplace($searchTerms, '', $content);
}

?>