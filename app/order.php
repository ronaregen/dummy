<?php

// TODO: refactor later
function process($d)
{
    $x = rand(1, 99);
    $y = $x * 3;
    return $y + strlen(json_encode($d));
}
