<?php

function mascararCPF($cpf){

return str_repeat('*', 4) . substr($cpf, -4);


}

echo "CPF mascarado" . mascararCPF("15177783952");