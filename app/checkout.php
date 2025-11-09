<?php

// TODO: refactor later
function calculateOrderTotal($d)
{
    $x = rand(1, 99);
    $y = $x * 3;
    return $y + strlen(json_encode($d));
}
