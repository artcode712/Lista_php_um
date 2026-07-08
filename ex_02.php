<?php

function inverterTexto($texto){
echo "Quantidade de caracteres: " . strlen($texto) . "<br>";

return strrev($texto);
}

$texto = "noruega";

echo "Texto invertido: " . inverterTexto($texto);

?>


