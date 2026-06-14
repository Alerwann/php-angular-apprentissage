<?php
declare(strict_types=1);

require_once __DIR__ . "/../vendor/autoload.php";

header("Access-Control-Allow-Origin: http://localhost:4200");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];
//Ajout d'éléments

try {
    // -------------------------------------------------------------------------
    // ROUTE 1 : Récupérer TOUS les aliments
    // -------------------------------------------------------------------------
    // if ($uri === "/api/aliments/noms" && $method === "GET") {
    //     // 1. On lit le fichier JSON qui stocke nos aliments
    //     $jsonBrut = file_get_contents(__DIR__ . "/../data/aliments.json");

    //     // 2. On le transforme en tableau PHP
    //     $aliments = json_decode($jsonBrut, true);

    //     // 3. On extrait uniquement la colonne 'nameAliment'
    //     // $nomsUniquement = array_column($aliments, "nameAliment");
    //     // $quantity = array_column($aliments, "quantity");

    //     $alimentsIndexation = array_column(
    //         $aliments,
    //         "quantity",
    //         "nameAliment",
    //     );

    //     // $alimentsIndexation = $aliments;
    //     http_response_code(200);
    //     echo json_encode($alimentsIndexation);
    // }

    if ($uri === "/api/aliments/noms" && $method === "GET") {
        $jsonBrut = file_get_contents(__DIR__ . "/../data/aliments.json");
        $aliments = json_decode($jsonBrut, true);

        // Le symbole & (référence) permet de modifier directement le tableau $aliments
        foreach ($aliments as &$aliment) {
            unset($aliment["quality"]); // On supprime la clé 'price' de chaque aliment
        }
        // Bonne pratique : on détruit la référence après la boucle
        unset($aliment);

        http_response_code(200);
        echo json_encode(["success" => true, "data" => $aliments]);
    }
    // -------------------------------------------------------------------------
    // ROUTE 2 : Ajouter un NOUVEL aliment
    // -------------------------------------------------------------------------
    elseif ($uri === "/api/aliments" && $method === "POST") {
        $jsonRecu = file_get_contents("php://input");
        $donnees = json_decode($jsonRecu, true);

        // 1. On lit le fichier existant EN PREMIER pour connaître les IDs actuels
        $cheminFichier = __DIR__ . "/../data/aliments.json";
        $jsonExistant = file_get_contents($cheminFichier);
        $alimentsListe = json_decode($jsonExistant, true) ?? [];

        // 2. Calcul automatique de l'ID (+1)
        if (!empty($alimentsListe)) {
            // array_column extrait tous les IDs, max() trouve le plus grand
            $newId = max(array_column($alimentsListe, "id")) + 1;
        } else {
            $newId = 1; // Si le fichier JSON est vide, on commence à 1
        }

        // 3. On instancie la classe avec l'ID calculé (La Douane vérifie le reste)
        $nouvelAliment = new App\Entity\Personnage(
            $newId,
            $donnees["nameAliment"],
            (int) $donnees["quantity"],
            (int) $donnees["price"],
            $donnees["quality"] ?? "good",
        );

        // 4. On prépare la structure et on sauvegarde
        $nouvelAlimentPourFichier = [
            "id" => $nouvelAliment->getId(),
            "nameAliment" => $nouvelAliment->getNameAliment(),
            "quantity" => $nouvelAliment->getQuantity(),
            "quality" => $nouvelAliment->getQuality(),
            "price" => $nouvelAliment->getPrice(),
        ];

        $alimentsListe[] = $nouvelAlimentPourFichier;
        file_put_contents(
            $cheminFichier,
            json_encode($alimentsListe, JSON_PRETTY_PRINT),
        );

        http_response_code(201); // Created
        echo json_encode([
            "success" => true,
        ]);
    }

    // -------------------------------------------------------------------------
    // ROUTE 3 : Mettre à jour la quantité d'un aliment
    // -------------------------------------------------------------------------
    elseif ($uri === "/api/aliments/updatequantity" && $method === "PUT") {
        $jsonRecu = file_get_contents("php://input");
        $donneesModifiees = json_decode($jsonRecu, true);

        // Sécurité si l'id n'est pas fourni dans le body JSON
        if (!isset($donneesModifiees["id"])) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => [
                    "code" => "id_manquant",
                    "message" => "L'id est requis pour la mise à jour.",
                ],
            ]);
            exit();
        }

        $cheminFichier = __DIR__ . "/../data/aliments.json";
        $aliments = json_decode(file_get_contents($cheminFichier), true) ?? [];

        $trouve = false;

        foreach ($aliments as &$aliment) {
            if ($aliment["id"] === (int) $donneesModifiees["id"]) {
                // 1. On crée l'objet PERSONNAGE (en l'hydratant avec les données actuelles du JSON)
                $entite = new App\Entity\Personnage(
                    (int) $aliment["id"],
                    $aliment["nameAliment"],
                    (int) $aliment["quantity"],
                    (int) $aliment["price"],
                    $aliment["quality"],
                );

                // 2. On utilise le SETTER sur l'OBJET (La douane s'active ici !)
                $entite->setQuantity((int) $donneesModifiees["quantity"]);

                // 3. On réinjecte la valeur validée de l'objet dans le TABLEAU BRUT
                $aliment["quantity"] = $entite->getQuantity();

                $trouve = true;
                break; // On a trouvé l'élément, on arrête la boucle
            }
        }
        unset($aliment); // Sécurité pour couper la référence

        if (!$trouve) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => [
                    "code" => "pas_element_trouve",
                    "message" => "L'élément recherché n'existe pas",
                ],
            ]);
            exit();
        }

        file_put_contents(
            $cheminFichier,
            json_encode($aliments, JSON_PRETTY_PRINT),
        );
        http_response_code(200);
        echo json_encode([
            "success" => true,
        ]);
    }

    // -------------------------------------------------------------------------
    // ROUTE 4 : Supprimer un aliment
    // -------------------------------------------------------------------------
    elseif ($uri === "/api/aliments/delete" && $method === "DELETE") {
        $jsonRecu = file_get_contents("php://input");
        $donneesModifiees = json_decode($jsonRecu, true);
        $cheminFichier = __DIR__ . "/../data/aliments.json";
        $aliments = json_decode(file_get_contents($cheminFichier), true) ?? [];

        // 1. La SEULE vérification nécessaire pour un DELETE :
        if (!isset($donneesModifiees["id"])) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => [
                    "code" => "variable_manquante",
                    "message" =>
                        "L'id est obligatoire pour supprimer l'élément",
                    "field" => "id",
                ],
            ]);
            exit();
        }

        $idASupprimer = (int) $donneesModifiees["id"];
        $idsExistants = array_column($aliments, "id");

        if (!in_array($idASupprimer, $idsExistants, true)) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => [
                    "code" => "element_introuvable",
                    "message" => "Aucun aliment ne possède cet ID.",
                ],
            ]);
            exit();
        }
        // 2. Filtrage pur par ID
        $alimentsFiltres = array_filter($aliments, function ($aliment) use (
            $idASupprimer,
        ) {
            return (int) $aliment["id"] !== $idASupprimer;
        });

        // 3. Sauvegarde
        file_put_contents(
            $cheminFichier,
            json_encode(array_values($alimentsFiltres), JSON_PRETTY_PRINT),
        );

        http_response_code(200);
        echo json_encode(["success" => true]);
    }
    // -------------------------------------------------------------------------
    // CAS PAR DÉFAUT : Route inconnue
    // -------------------------------------------------------------------------
    else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "error" => [
                "code" => "chemin_inexistant",
                "message" => "La demande est inexistance",
            ],
        ]);
    }
} catch (\InvalidArgumentException $e) {
    // Si le constructeur ou un setter a levé une exception (ex: quantité négative dans le POST ou PUT)
    http_response_code(400); // Bad Request
    echo json_encode([
        "success" => false,
        "error" => [
            "code" => "Mauvaise requete",
            "message" => $e->getMessage(),
        ],
    ]);
}
