<?php



enum TypeChambre: string {
    case SUITE      = 'Suite';
    case INDIVIDUEL = 'Individuelle';
    case ADEUX      = 'À deux';
}

enum TypeStatue: string {
    case EN_ATTENTE      = 'EN_ATTENTE';
    case ACCEPTE = 'ACCEPTE';
    case REFUSE      = 'REFUSE';
}

$TabChambre = [
    ["code" => "CODE001", "numero" => "32", "type" => TypeChambre::SUITE->value],
    ["code" => "CODE002", "numero" => "45", "type" => TypeChambre::INDIVIDUEL->value],
    ["code" => "CODE003", "numero" => "28", "type" => TypeChambre::ADEUX->value],
];

function menuPrincipal():int{
    $menu=[
    "1-Faire une Demande par le client\n",
    "2-Listes toutes les Demandes d’un client\n",
    "3-Listes toutes Demandes d’un client  Par etat\n",
    "4-Voir les Détails d’une chambre d’une demande d’un client\n",
    "5-quittez\n"
];
    foreach ($menu as $index => $line) {
        echo($line);
    }
    $choice=(int)readline("entre le choix: ");
    return $choice;
}

function saisieChaine(string $sms):string{
    do {
        $ch=readline($sms);
    } while (empty($ch));
    return $ch;
}
function saisieClient(string $tel):array{
    $nom=saisieChaine("Entre le nom: ");
    $prenom=saisieChaine("Entre le prenom: ");
    return [
        "nom"=>$nom,
        "prenom"=>$prenom,
        "tel"=>$tel,
        "TabDemande"=>[]
    ];
}

function saisieDemande(array $TabChambre): array {
    $dateDebut = saisieChaine("saisir la date debut(yy-mm-dd): ");
    $dateFin   = saisieChaine("saisir la date fin(yy-mm-dd): ");

    $d1 = new DateTime($dateDebut);
    $d2 = new DateTime($dateFin);
    $reservation = $d1->diff($d2)->days; // nombre de jours

    $chambre = selectChambre($TabChambre);
    $statue  = TypeStatue::EN_ATTENTE->value;

    return [
        "dateDebut"   => $dateDebut,
        "dateFin"     => $dateFin,
        "reservation" => $reservation,
        "chambre"     => $chambre,
        "statue"      => $statue,
        "client"      => []
    ];
}

function afficherChambre(array $TabChambre): void {
    foreach ($TabChambre as $index => $chambre) {
        echo "{$index}- Numéro: {$chambre['numero']} | Type: {$chambre['type']} | code: {$chambre['code']}\n";
    }
}

function selectChambre(array $TabChambre){
    do {
        afficherChambre($TabChambre);
        $choice=(int)readline("choissiez une Chambre:");
    } while ($choice<0 || $choice>count($TabChambre));
    return $TabChambre[$choice];
}
function afficherDmClient(array $tabClient, string $num): void {
    foreach ($tabClient as $cl) {
        if ($cl['tel'] === $num) {
            foreach ($cl['TabDemande'] as $index => $dm) {
                echo "{$index}- Du {$dm['dateDebut']} au {$dm['dateFin']} | {$dm['reservation']} jours | Chambre: {$dm['chambre']['numero']} | Statut: {$dm['statue']}\n";
            }
        }
    }
}

