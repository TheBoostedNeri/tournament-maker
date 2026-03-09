<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tournament Maker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        body{
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            background:#0f172a;
            color:white;
        }

        /* HERO */

        .hero{
            text-align:center;
            padding:120px 20px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
        }

        .hero h1{
            font-size:50px;
            margin-bottom:20px;
        }

        .hero p{
            font-size:18px;
            opacity:0.8;
        }

        .hero button{
            margin-top:30px;
            padding:15px 35px;
            border:none;
            border-radius:8px;
            background:white;
            color:black;
            font-weight:bold;
            cursor:pointer;
        }

        /* FEATURES */

        .features{
            padding:80px 40px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
        }

        .feature{
            background:#020617;
            padding:30px;
            border-radius:10px;
        }

        .feature h3{
            margin-top:0;
        }

        /* TOURNAMENTS */

        .tournaments{
            padding:80px 40px;
        }

        .tournament-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .tournament{
            background:#020617;
            padding:20px;
            border-radius:10px;
        }

        .tournament button{
            margin-top:10px;
            padding:10px 20px;
            border:none;
            border-radius:6px;
            background:#2563eb;
            color:white;
            cursor:pointer;
        }

        /* HOW IT WORKS */

        .steps{
            padding:80px 40px;
            background:#020617;
        }

        .step{
            margin-bottom:30px;
        }

        /* CTA */

        .cta{
            text-align:center;
            padding:100px 20px;
            background:linear-gradient(135deg,#7c3aed,#2563eb);
        }

        .cta button{
            margin-top:20px;
            padding:15px 35px;
            border:none;
            border-radius:8px;
            font-size:16px;
        }

        /* FOOTER */

        .footer{
            text-align:center;
            padding:30px;
            background:#020617;
            font-size:14px;
        }

    </style>

</head>
<body>


<!-- HERO -->

<section class="hero">

    <h1>Create and Manage Tournaments Easily</h1>

    <p>
        Tournament Maker allows you to organize esports tournaments,
        track teams, and manage brackets in seconds.
    </p>

    <button>Create Tournament</button>

</section>


<!-- FEATURES -->

<section class="features">

    <div class="feature">
        <h3>Easy Tournament Creation</h3>
        <p>
            Create tournaments in seconds with automatic bracket generation
            for single elimination, double elimination, or round robin.
        </p>
    </div>

    <div class="feature">
        <h3>Team Management</h3>
        <p>
            Invite teams, manage players, and keep track of participants
            in a simple dashboard.
        </p>
    </div>

    <div class="feature">
        <h3>Live Brackets</h3>
        <p>
            View live bracket updates as matches are played and
            see who advances in real time.
        </p>
    </div>

    <div class="feature">
        <h3>Score Tracking</h3>
        <p>
            Automatically update scores and standings for your tournaments.
        </p>
    </div>

</section>


<!-- TOURNAMENTS -->

<section class="tournaments">

    <h2>Upcoming Tournaments</h2>

    <div class="tournament-grid">

        <div class="tournament">
            <h3>CS2 Championship</h3>
            <p>Start Date: April 10</p>
            <p>Teams: 16</p>
            <button>View</button>
        </div>

        <div class="tournament">
            <h3>Valorant Cup</h3>
            <p>Start Date: April 15</p>
            <p>Teams: 8</p>
            <button>View</button>
        </div>

        <div class="tournament">
            <h3>League Showdown</h3>
            <p>Start Date: April 20</p>
            <p>Teams: 32</p>
            <button>View</button>
        </div>

    </div>

</section>


<!-- HOW IT WORKS -->

<section class="steps">

    <h2>How it works</h2>

    <div class="step">
        <h3>1. Create Tournament</h3>
        <p>
            Create your tournament and configure settings like format,
            team size, and rules.
        </p>
    </div>

    <div class="step">
        <h3>2. Invite Teams</h3>
        <p>
            Players or teams can register and join your tournament.
        </p>
    </div>

    <div class="step">
        <h3>3. Play Matches</h3>
        <p>
            Matches are automatically generated and updated as results are entered.
        </p>
    </div>

    <div class="step">
        <h3>4. Crown the Winner</h3>
        <p>
            The final match decides the champion of your tournament.
        </p>
    </div>

</section>


<!-- CTA -->

<section class="cta">

    <h2>Start your first tournament today</h2>

    <p>Create a tournament in less than 60 seconds.</p>

    <button>Create Tournament</button>

</section>


<!-- FOOTER -->

<footer class="footer">

    <p>© <?php echo date("Y"); ?> Tournament Maker</p>

</footer>

</body>
</html>