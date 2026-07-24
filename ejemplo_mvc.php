<?php
function modelo(){return 'dato';}
function vista($d){return $d;}
function controlador(){return vista(modelo());}
echo controlador();