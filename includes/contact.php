<?php

require_once __DIR__ . "/functions.php";

function validateContact($input) {
    $data = [];
    $errors = [];
    foreach (["contact_name", "contact_email", "subject", "message"] as $field) {
        $data[$field] = formText($input, $field);
    }
    $length = textLength($data["contact_name"]);
    if ($length < 2 || $length > 100) $errors[] = "Ime i prezime mora imati od 2 do 100 znakova.";
    if (strlen($data["contact_email"]) > 150 || !filter_var($data["contact_email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Unesite ispravnu email adresu, do 150 znakova.";
    }
    if (!in_array($data["subject"], ["Prijava", "Trke", "Tehnicka podrska", "Ostalo"], true)) {
        $errors[] = "Izaberite jednu od ponuđenih tema.";
    }
    $length = textLength($data["message"]);
    if ($length < 10 || $length > 5000) $errors[] = "Poruka mora imati od 10 do 5000 znakova.";
    return ["data" => $data, "errors" => $errors];
}
