<?php

require_once __DIR__ . "/view.php";
require_once __DIR__ . "/service.php";

function main():void{
    $TabChambre = [
    ["code" => "CODE001", "numero" => "32", "type" => TypeChambre::SUITE->value],
    ["code" => "CODE002", "numero" => "45", "type" => TypeChambre::INDIVIDUEL->value],
    ["code" => "CODE003", "numero" => "28", "type" => TypeChambre::ADEUX->value],
];
    $clients=[];
    $demandes=[];
    do {
        $choice=menuPrincipal();
        switch ($choice) {
            case '1':
                $tel=saisieChaine("numero: ");
                $pos=unique($clients,$tel);
                if ($pos===-1) {
                    $client=saisieClient($tel);
                    saveClient($clients,$client);
                    $pos=count($clients)-1;
                }
                $dm=saisieDemande($TabChambre);
                $dm["client"]=$clients[$pos];
                saveDm( $demandes,$dm);
                $clients[$pos]["TabDemande"][]=$dm;
                break;
            case '2':
                $tel=saisieChaine("numero: ");
                $pos=unique($clients,$tel);
                if ($pos!=-1) {
                    afficherDmClient($clients,$tel);
                }
                break;
            
            default:
                # code...
                break;
        }
    } while ($choice!=5);
}

main();