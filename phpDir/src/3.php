<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

	<section class="content">

	<aside class="col-xs-4">

	<?php Navigation();?>
			
	</aside><!--SIDEBAR-->


<article class="main-content col-xs-8">

<?php  

/*  Step1: Make an if Statement with elseif and else to finally display string saying, I love PHP



	Step 2: Make a forloop  that displays 10 numbers


	Step 3 : Make a switch Statement that test againts one condition with 5 cases

 */

 /* Step 1: if, elseif, else */

$language = "PHP";

if ($language == "JavaScript") {
    echo "I love JavaScript<br>";
} elseif ($language == "PHP") {
    echo "I love PHP<br>";
} else {
    echo "I love programming<br>";
}


/* Step 2: Make a for loop that displays 10 numbers */

for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";
}


/* Step 3: Make a switch statement that tests one condition with 5 cases */

$number = 3;

switch ($number) {
    case 1:
        echo "One";
        break;
    case 2:
        echo "Two";
        break;
    case 3:
        echo "Three";
        break;
    case 4:
        echo "Four";
        break;
    case 5:
        echo "Five";
        break;
}
?>







</article><!--MAIN CONTENT-->
	
<?php include "includes/footer.php"; ?>