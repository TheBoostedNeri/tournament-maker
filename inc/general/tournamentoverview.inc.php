<?php
require_once __DIR__ . '/../../php/tournament_get_all.php';
require_once __DIR__ . '/../../php/tournament_get_params.php';

$matches = [];
$groupedMatches = [];
$selectedTournament = null;
$selectedMatch = null;

// RETRIEVES AND LOADS MATCHES FOR SELECTED TOURNAMENT
if ($selectedId != null) {
    require __DIR__ . '/../../php/tournament_get_matches.php';
    require __DIR__ . '/../../php/tournament_group_rounds.php';

    foreach ($tournaments as $t) {
        if ((int)$t['tournamentid'] === (int)$selectedId) {
            $selectedTournament = $t;
            break;
        }
    }

    $matchMap = [];

    foreach ($groupedMatches as $roundName => $roundMatches) {

        if (!is_array($roundMatches)) continue;

        foreach ($roundMatches as $m) {
            if (isset($m['matchid'])) {
                $matchMap[(int)$m['matchid']] = $m;
            }
        }
    }
// FINDS CLICKED MATCH IN BRACKET
    if ($selectedMatchId !== null && isset($matchMap[(int)$selectedMatchId])) {
        $selectedMatch = $matchMap[(int)$selectedMatchId];
    }
}


$roundColors = [
    'Round of 16'   => 'round-badge-r1',
    'Quarter Final' => 'round-badge-r2',
    'Semi Final'    => 'round-badge-r3',
    'Final'         => 'round-badge-r4',
];


function renderMatchCard($m, $selectedMatchId, $selectedId, $side = 'left') {

    $isSelected = ((int)$m['matchid'] === (int)$selectedMatchId) ? 'bk-match--selected' : '';
//CHECKS WHICH TEAM WON
    $team1Won = ($m['winner_id'] && $m['winner_id'] == $m['team1_id']);
    $team2Won = ($m['winner_id'] && $m['winner_id'] == $m['team2_id']);

    $t1Class = 'bk-team';
    $t2Class = 'bk-team';
//ADDS STYLING TO WINNING AND LOSING TEAM
    if ($team1Won) {
        $t1Class .= ' bk-team--winner';
        $t2Class .= ' bk-team--loser';
    } elseif ($team2Won) {
        $t1Class .= ' bk-team--loser';
        $t2Class .= ' bk-team--winner';
    }

    $t1Name = $m['team1_name'] ?? 'TBD';
    $t2Name = $m['team2_name'] ?? 'TBD';
//KEEPS TOURNAMENT ID IN URL THE SAME BUT CHANGES MATCH ID FOR SHOWING DIFFERENT MATCH DETAILS
    $link = "index.php?page=general/tournamentoverview&tournament_id=$selectedId&match_id={$m['matchid']}#match-detail";

    return '
    <div class="bk-match-wrapper">
        <a href="'.$link.'" class="bk-match '.$isSelected.'">
            <div class="'.$t1Class.'">
                <span class="bk-team-name">'.htmlspecialchars($t1Name).'</span>
                <span class="bk-team-score">'.($m['score1'] ?? '').'</span>
            </div>

            <div class="bk-divider"></div>

            <div class="'.$t2Class.'">
                <span class="bk-team-name">'.htmlspecialchars($t2Name).'</span>
                <span class="bk-team-score">'.($m['score2'] ?? '').'</span>
            </div>
        </a>
    </div>';
}
?>

<div class="tournament-page">

    <!-- SIDEBAR FOR TOURNAMENT SELECTION -->
    <aside class="tournament-sidebar">
        <div class="tournament-sidebar-header">
            <h2 class="tournament-sidebar-title">Tournaments</h2>
        </div>

        <?php if (empty($tournaments)): ?>
            <p class="tournament-sidebar-empty">No tournaments found.</p>
        <?php else: ?>
            <ul class="tournament-sidebar-list">
                <?php foreach ($tournaments as $t): ?>
                    <?php $active = ($t['tournamentid'] == $selectedId); ?>
                    <li class="tournament-sidebar-item <?= $active ? 'tournament-sidebar-item--active' : '' ?>">
                        <a href="index.php?page=general/tournamentoverview&tournament_id=<?= $t['tournamentid'] ?>"
                           class="tournament-sidebar-link <?= $active ? 'tournament-sidebar-link--active' : '' ?>">

                            <span><?= htmlspecialchars($t['sportname']) ?></span>
                            <span><?= htmlspecialchars($t['tournamentname']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </aside>

    <!-- MAIN BRACKET -->
    <main class="tournament-main">

        <?php if (!$selectedTournament): ?>

            <h2>Select a tournament</h2>

        <?php else: ?>

            <h1><?= htmlspecialchars($selectedTournament['tournamentname']) ?></h1>

            <?php if (!empty($matches)): ?>

                <section class="tournament-bracket-section">

                    <div class="bk-shell">

                        <?php
                        $rounds = [];
                        foreach ($groupedMatches as $name => $roundMatches) {
                            $rounds[] = [
                                'name' => $name,
                                'matches' => array_values($roundMatches)
                            ];
                        }
                        ?>

                        <!-- LEFT SIDE BRACKET-->
                        <div class="bk-side bk-side--left">
                            <?php foreach ($rounds as $i => $round): if ($i === count($rounds)-1) continue;

                                $half = ceil(count($round['matches']) / 2);
                                $left = array_slice($round['matches'], 0, $half);

                                echo "<div class='bk-round'><div class='bk-round-label'>{$round['name']}</div><div class='bk-matches'>";

                                foreach ($left as $m) {
                                    echo renderMatchCard($m, $selectedMatchId, $selectedId, 'left');
                                }

                                echo "</div></div>";
                            endforeach; ?>
                        </div>

                        <!-- FINAL ROUND -->
                        <?php
                        $finalRound = end($rounds);
                        $final = $finalRound['matches'][0] ?? null;

                        if ($final) {
                            echo "<div class='bk-finale-col'>
                                <div class='bk-round-label bk-round-label--finale'>Final</div>
                                <div class='bk-finale-wrapper'>"
                                . renderMatchCard($final, $selectedMatchId, $selectedId)
                                . "</div></div>";
                        }
                        ?>

                        <!-- RIGHT SIDE BRACKET -->
                        <div class="bk-side bk-side--right">
                            <?php
                            $rightRounds = array_reverse(array_slice($rounds, 0, -1));

                            foreach ($rightRounds as $round) {

                                $half = ceil(count($round['matches']) / 2);
                                $right = array_slice($round['matches'], $half);

                                echo "<div class='bk-round'><div class='bk-round-label'>{$round['name']}</div><div class='bk-matches'>";

                                foreach ($right as $m) {
                                    echo renderMatchCard($m, $selectedMatchId, $selectedId, 'right');
                                }

                                echo "</div></div>";
                            }
                            ?>
                        </div>

                    </div>
                </section>

            <?php endif; ?>

            <!-- MATCH DETAILS WHEN YOU CLICK ON MATCH -->
            <?php if ($selectedMatch): ?>
                <section id="match-detail">
                    <h2>Match detail</h2>

                    <h3><?= htmlspecialchars($selectedMatch['match_name'] ?? '') ?></h3>

                    <p>
                        <?= htmlspecialchars($selectedMatch['team1_name']) ?>
                        <?= $selectedMatch['score1'] ?> - <?= $selectedMatch['score2'] ?>
                        <?= htmlspecialchars($selectedMatch['team2_name']) ?>
                    </p>
                </section>
            <?php endif; ?>

        <?php endif; ?>

    </main>
</div>