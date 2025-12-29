<?php
session_start();

// Stream mappings (as per your spec)
$streamMap = [
    'maths' => [1,2,6,10,14,16,19,23,26,31,36,40,44,48,51,55,60,66,70,75,81,85,89,93,97],
    'bio'   => [3,7,11,15,20,24,28,32,37,41,45,49,52,56,57,62,67,72,76,82,86,90,94,98],
    'comm'  => [4,8,12,17,21,25,29,33,38,42,46,50,53,58,63,68,73,77,83,87,91,95,99],
    'arts'  => [5,9,13,18,22,30,34,35,39,43,47,54,59,64,69,74,78,79,84,88,92,96,100]
];

$scores = ['maths' => 0, 'bio' => 0, 'comm' => 0, 'arts' => 0];

// Get answers
for ($i = 1; $i <= 100; $i++) {
    $ans = $_POST["q$i"] ?? 0;
    $ans = intval($ans);
    if ($ans < 1 || $ans > 5) $ans = 3; // default neutral

    // Add to respective streams
    foreach ($streamMap as $stream => $qList) {
        if (in_array($i, $qList)) {
            $scores[$stream] += $ans;
        }
    }
}

// Max possible per stream (25 questions × 5 = 125)
$max = 125;

// Normalize to percentage
$percent = [
    'maths' => round(($scores['maths'] / $max) * 100, 1),
    'bio'   => round(($scores['bio']   / $max) * 100, 1),
    'comm'  => round(($scores['comm']  / $max) * 100, 1),
    'arts'  => round(($scores['arts']  / $max) * 100, 1)
];

// Determine top stream
arsort($percent);
$topStream = key($percent);
$topScore = current($percent);

// Store in session for PDF
$_SESSION['assessment'] = [
    'scores' => $scores,
    'percent' => $percent,
    'top' => $topStream,
    'timestamp' => date('Y-m-d H:i:s')
];

header("Location: generate_pdf.php");
exit;