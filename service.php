<?php

function unique(array $tabClient ,string $tel):int{
    foreach ($tabClient as $key => $Client) {
        if ($tel=== $Client['tel']) {
            return $key;
        }
    }
    return -1;
}

function saveClient(array &$clients,array $cl):void{
    $clients[]=$cl;
}

function saveDm(array &$demandes,array $dm):void{
    $clients[]=$dm;
}