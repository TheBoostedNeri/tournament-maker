<?php
// Reads the URL and stores the selected IDs as variables.
// also checks if only numbers are present with ctype
// Turns string into int

// Tournament ID from the URL
if (isset($_GET['tournament_id']) && ctype_digit($_GET['tournament_id'])) {
    $selectedId = (int) $_GET['tournament_id'];
} else {
    $selectedId = null;
}

// Match ID from the URL
if (isset($_GET['match_id']) && ctype_digit($_GET['match_id'])) {
    $selectedMatchId = (int) $_GET['match_id'];
} else {
    $selectedMatchId = null;
}
