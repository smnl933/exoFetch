<?php
include 'db.php';
?>     

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <input type="search" id="search" placeholder="mixerLesIngredients">
    <div id="result"></div>
</body>


<script defer>
const result = document.getElementById('result');
const search = document.getElementById('search');


search.addEventListener("input", ()=>{

   const searchTerm = search.value;
   if(searchTerm.lenght > 2){

        fetch("getIngredients.php?searchWord="+ encodeURLCompoment(searchTerm)+"") 
        .then(function(response){
            if(response.ok){
                return response.json();
            }
            throw new Error("ya  un souci la ...")
        })
        .then(function(results)
        {
            console.log(results);
        })
     }

    });

</script>    
</html>