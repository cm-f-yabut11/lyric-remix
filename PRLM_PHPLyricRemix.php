<?php
//Name: Yabut, Clarence Matthew F. | Sec.: WD-201 | Subject: DWEB
$title = "Party Tonight";
$artist = "Mordecai and the Rigbys (Regular Show)";
$mood = "Rocky";
                                                        //This part is mainly for a few basic variables.
$verseNum = 2;
$chorusRepeats = 2;
$totalLines = $verseNum + $chorusRepeats; 
$emphasis = $chorusRepeats * 2; 
$totalChorus = $chorusRepeats + true + "1";

$nouns = [
"eyes",
"prize",
"guy",
"soul",
"life",
"Baby",
"line",
];
$verbs = [
"staring",                                      //This section of arrays is where I stored the nouns, verbs, and adjectives from the song.
"kiss",
"smile",
"rocks",
"do",
"remember",
"grow",
"come out",
"rock out",
"party",
];

$adjectives = [
"old",
"short",
"good",
"bright",
];
// --------------------------------------
$verse1 = [
"Your {$nouns[0]} {$verbs[0]} into my {$nouns[0]}",
"who am I but a {$nouns[2]} with two {$nouns[0]} on the {$nouns[1]}",
"and the {$nouns[1]} in my {$nouns[0]} is ten times",
"the surprise in your {$nouns[0]}, as I {$verbs[1]} you goodnight",
"Your {$verbs[2]} is the fire that {$verbs[3]} my {$nouns[3]}",
"Gonna {$verbs[5]} it until I {$verbs[6]} {$adjectives[0]}",
"'Cause {$nouns[4]} is too {$adjectives[1]} we gotta {$verbs[4]} things right",
];                                                                  //This part is where the arrays for the verses and chorus are found.
                                                                    //The song only has 2 verses, and a 2-line chorus that is repeated 4 times.
                                                                    //The nouns, adjectives, and verbs are called from their respecive arrays.
$verse2 = [
"We've {$verbs[7]} on top, we're in front of the {$nouns[6]}",
"We're here to {$verbs[8]} and have a {$adjectives[2]} time",
"Cause the past is the past and the future is {$adjectives[3]}",
];
$chorus = [
"So {$nouns[5]}, let's just {$verbs[9]} toni-ight",
"{$nouns[5]}, let's just {$verbs[9]} toni-ight",
];

$stringamount = "4";
$typeResult = $stringamount + 2;            //simple way to show Type Juggling "String" + integer way.
?>





<!DOCTYPE html>
<html>
<head>
<title>PHP Lyric Remix (DWEB)</title>
<style>
body{
font-family: Arial;
background: #111;
color: #f3f3f3;
padding: 20px;
}
h1, h2{
color: #00eaff;                                         /*Simple inline style to avoid the plain black text, white background default*/
}
.section{
margin-bottom: 20px;
}
.line{
margin-left: 20px;
}
</style>
</head> <!--The initial part of the html, just shows the basic info while calling a few variables as well. -->
<body>
<h1><?php echo $title; ?></h1>
<h2>By <?php echo $artist; ?> — Mood: <?php echo $mood;?></h2>
<p><strong>Total No. of Sections:</strong> <?php echo $totalLines;?></p>
<p><strong>Total Times Chorus repeated: <?php echo $totalChorus;?></strong></p>
<p><strong>Emphasis Level:</strong> <?php echo $emphasis; ?></p>                                    
<p><strong>Number of Arrays (Type Juggling) ("4" + 2):</strong> <?php echo $typeResult;?></p>

<div class="section">
<h2>Nouns:</h2>
<?php foreach($nouns as $n){ echo "<div class='line'>~ $n</div>"; }?>
</div>

<div class="section">
<h2>Verbs:</h2>
<?php foreach($verbs as $v){ echo "<div class='line'>~ $v</div>"; }?>           <!--Thes are the parts that call and display the nouns, verbs, and adjectives-->
</div>

<div class="section">
<h2>Adjectives:</h2>
<?php foreach($adjectives as $a){ echo "<div class='line'>~ $a</div>"; }?>
</div> <br>

<div class="section">
<h2>Verse 1:</h2>
<?php foreach($verse1 as $l){ echo "<div class='line'>$l</div>"; }?>
</div>
                                                            <!--here is where the verses and chorus are called, then displayed.-->
<div class="section">
<h2>Chorus (Repeated <?php echo $chorusRepeats;?>x)</h2>
<?php
for($i = 0; $i < $chorusRepeats; $i++){                         
echo "<strong>Chorus " . ($i+1) . "</strong><br>";
foreach($chorus as $c){
echo "<div class='line'>$c</div>";
}
echo "<br>";
}                                                                   
?>

<div class="section">
<h2>Verse 2:</h2>
<?php foreach($verse2 as $l){ echo "<div class='line'>$l</div>"; }?>
</div>

<div class="section">
<h2>Chorus (Repeated <?php echo $chorusRepeats;?>x)</h2>
<?php
for($i = 0; $i < $chorusRepeats; $i++){
echo "<strong>Chorus " . ($i+1) . "</strong><br>";
foreach($chorus as $c){
echo "<div class='line'>$c</div>";
}
echo "<br>";
}
?>
</div>
</body>
</html>