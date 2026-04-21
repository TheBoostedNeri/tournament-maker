<?php
// Groups $matches by round with a readable round name.

$roundNames = [
    1 => 'Round of 16',
    2 => 'Quarter Final',
    3 => 'Semi Final',
    4 => 'Final',
];

$groupedMatches = [];
foreach ($matches as $match) {
    $round = (int) $match['round'];
    $label = isset($roundNames[$round]) ? $roundNames[$round] : 'Round ' . $round;
    $groupedMatches[$label][] = $match;
}