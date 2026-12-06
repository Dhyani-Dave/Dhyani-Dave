<?php
// 1. Folders to track and target number of files for each
$categories = [
    'Cpp'        => 15,
    'Java'       => 15,
    'PHP'        => 10,
    'React'      => 15,
    'NodeJS'     => 15,
    'PostgreSQL' => 20
];

// 2. Start creating the Markdown table
$table = "| Topic | Solved | Progress |\n";
$table .= "| :--- | :---: | :--- |\n";

foreach ($categories as $folder => $goal) {
    // Check if folder exists and count files inside it
    $count = 0;
    if (is_dir($folder)) {
        $allItems = scandir($folder);
        // Subtract 2 because scandir() always includes '.' and '..'
        $count = count($allItems) - 2;
    }

    // Calculate percentage
    $percent = round(($count / $goal) * 100);
    if ($percent > 100) {
        $percent = 100;
    }

    // Build a 10-block progress bar using simple for-loops
    $filled = round($percent / 10);
    $bar = "";
    for ($i = 0; $i < $filled; $i++) {
        $bar .= "█";
    }
    for ($i = $filled; $i < 10; $i++) {
        $bar .= "░";
    }

    // Add this row to the table
    $table .= "| **" . $folder . "** | " . $count . " / " . $goal . " | `" . $bar . "` " . $percent . "% |\n";
}

// 3. Get current date and time in IST
date_default_timezone_set('Asia/Kolkata');
$stamp = date('d M Y, h:i A') . " IST";

// 4. Read README.md and find the start & end markers using basic string functions
$readme = file_get_contents('README.md');

$startTag = "<!-- BOT_START -->";
$endTag   = "<!-- BOT_END -->";

$startPos = strpos($readme, $startTag);
$endPos   = strpos($readme, $endTag);

// Keep everything BEFORE <!-- BOT_START --> and everything AFTER <!-- BOT_END -->
$beforeBot = substr($readme, 0, $startPos + strlen($startTag));
$afterBot  = substr($readme, $endPos);

// Combine them with the new table in the middle
$updatedReadme = $beforeBot . "\n" . $table . "\n*Last auto-updated: " . $stamp . "*\n" . $afterBot;

// 5. Save the updated content back to README.md
file_put_contents('README.md', $updatedReadme);
?>
