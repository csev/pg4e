<?php

use \Tsugi\Core\LTIX;
use \Tsugi\UI\Output;

if ( $dueDate->message ) {
    echo('<p style="color:red;">'.$dueDate->message.'</p>'."\n");
}

$gradetosend = 1.0;
$debug_log = array();
$retval = LTIX::gradeSend($gradetosend, false, $debug_log);
?>
<style>
.chest-wrap {
    float: right;
    margin: 0 0 1rem 1.5rem;
}
.chest-card {
    width: min(420px, 100%);
    background: #f4b942;
    color: #1a1a1a;
    border: 3px solid #1a1a1a;
    border-radius: 6px;
    box-shadow: 6px 6px 0 #1a1a1a;
    padding: 1.1rem 1.25rem 1.35rem;
    font-family: Georgia, "Times New Roman", serif;
    text-align: center;
}
.chest-banner {
    letter-spacing: 0.18em;
    font-size: 0.85rem;
    font-weight: bold;
    border-top: 2px solid #1a1a1a;
    border-bottom: 2px solid #1a1a1a;
    padding: 0.35rem 0;
    margin: 0 0 1rem;
}
.chest-title {
    font-size: 1.7rem;
    line-height: 1.15;
    font-weight: bold;
    margin: 0.4rem 0 0.8rem;
    text-transform: uppercase;
}
.chest-collect {
    font-size: 1.15rem;
    font-weight: bold;
    margin: 0;
}
.chest-note {
    margin: 0.35rem 0 0;
    font-size: 1rem;
}
.score-line {
    clear: both;
}
</style>
<h1>Deno Install</h1>
<div class="chest-wrap">
<div class="chest-card">
<p class="chest-banner">COMMUNITY CHEST</p>
<p class="chest-title">Bank error in your favor</p>
<p class="chest-collect">Collect a perfect score.</p>
<p class="chest-note"><a href="https://www.pg4e.com" target="_new">The National Bank of PG4E Scores</a></p>
</div>
</div>
<p>
As of December 2026, Deno Deploy is gone, so this install assignment can no longer be checked.
<a href="https://www.pg4e.com" target="_new">The National Bank of PG4E Scores</a> made an error in your favor: you get a free perfect score, and you
do not need to install anything or enter a URL.
</p>
<?php
if ( $retval === true ) {
    echo('<p class="score-line"><b style="color: green;">Your perfect score has been sent.</b></p>'."\n");
} else if ( is_string($retval) ) {
    echo('<p class="score-line" style="color: red;"><b>Grade not sent:</b> '.htmlentities($retval).'</p>'."\n");
} else {
    echo('<p class="score-line"><b style="color: green;">Your perfect score has been recorded.</b></p>'."\n");
}
echo("<!--\n");
echo(htmlentities(Output::safe_var_dump($debug_log)));
echo("\n-->\n");
