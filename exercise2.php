<?php
$countries2 = ["China", "Brazil", "Ethiopia"];
$i = 0;


 // example listing with for loop
 echo "<ul>";
   for ($i = 0; $i < count($countries2); $i++) {
    echo  "<li>" . $countries2[$i] . "</li>";
   }
   echo "</ul>";


  //Example Listing with while loop
  $i = 0;
  while ($i < count($countries2)) {
    echo  "<li>" . $countries2[$i] . "</li>";
    $i++;
   }
   echo "</ul>";


  //Example Listing with foreach loop
  foreach ($countries2 as $country) {
    echo  "<li>" . $country . "</li>";
   }
   echo "</ul>";
   
   

?>
