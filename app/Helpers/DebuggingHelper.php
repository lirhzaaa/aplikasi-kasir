<?php

namespace App\Helpers;

class DebuggingHelper
{
    /**
     * Check if there are syntax errors in a file
     */
    public static function checkSyntaxErrors($filepath)
    {
        $output = [];
        $returnVar = 0;
        
        exec("php -l " . escapeshellarg($filepath), $output, $returnVar);
        
        return [
            'hasError' => $returnVar !== 0,
            'message' => implode("\n", $output)
        ];
    }
    
    /**
     * Log custom debug information
     */
    public static function log($message, $data = [])
    {
        $logFilePath = storage_path('logs/debug-' . date('Y-m-d') . '.log');
        
        $content = "[" . date('Y-m-d H:i:s') . "] $message\n";
        if (!empty($data)) {
            $content .= json_encode($data, JSON_PRETTY_PRINT) . "\n";
        }
        
        file_put_contents($logFilePath, $content, FILE_APPEND);
    }
}
