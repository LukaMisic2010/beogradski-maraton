<?php

// Čista validacija: ne upisuje podatke i prihvata samo tekstualne vrednosti forme.
function validateRegistration($input, $races, $currentYear = null) {
    $currentYear = $currentYear ?? (int)date("Y");
    $data = [];
    $errors = [];
    $fields = ["first_name", "last_name", "email", "birth_year", "gender", "race_id", "shirt_size", "terms"];

    foreach ($fields as $field) {
        $value = $input[$field] ?? "";
        $data[$field] = is_string($value) ? trim($value) : "";
    }

    foreach (["first_name" => "Ime", "last_name" => "Prezime"] as $field => $label) {
        $length = preg_match_all('/./us', $data[$field], $characters);
        if ($length === false || $length < 2 || $length > 100) {
            $errors[$field] = $label . " mora imati od 2 do 100 znakova.";
        }
    }

    if (strlen($data["email"]) > 150 || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Unesite ispravnu email adresu (najviše 150 znakova).";
    }

    $year = filter_var($data["birth_year"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1900, "max_range" => $currentYear]
    ]);
    if ($year === false) {
        $errors["birth_year"] = "Unesite celu godinu rođenja od 1900 do " . $currentYear . ".";
    }

    if (!in_array($data["gender"], ["Muški", "Ženski", "Drugo"], true)) {
        $errors["gender"] = "Izaberite jednu od ponuđenih opcija za pol.";
    }

    $raceId = filter_var($data["race_id"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    $raceExists = false;
    foreach ($races as $race) {
        if ($raceId !== false && $raceId === (int)$race["id"]) {
            $raceExists = true;
            break;
        }
    }
    if (!$raceExists) {
        $errors["race_id"] = "Izaberite jednu od postojećih trka.";
    }
    $data["race_id"] = $raceId === false ? 0 : $raceId;

    if (!in_array($data["shirt_size"], ["S", "M", "L", "XL", "XXL"], true)) {
        $errors["shirt_size"] = "Izaberite jednu od ponuđenih veličina majice.";
    }

    if ($data["terms"] !== "1") {
        $errors["terms"] = "Morate prihvatiti uslove prijave.";
    }

    return ["data" => $data, "errors" => $errors];
}

function saveRegistration($pdo, $data) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT * FROM participants WHERE email=? FOR UPDATE");
        $stmt->execute([$data["email"]]);
        $participant = $stmt->fetch();
        if ($participant) {
            foreach (["first_name", "last_name", "birth_year", "gender"] as $field) {
                if ((string)$participant[$field] !== $data[$field]) {
                    throw new DomainException("Ovaj email je već vezan za učesnika sa drugačijim podacima. Unesite podatke prethodne prijave ili kontaktirajte organizatora.");
                }
            }
            $participantId = $participant["id"];
        } else {
            $stmt = $pdo->prepare("INSERT INTO participants (first_name,last_name,email,birth_year,gender) VALUES (?,?,?,?,?)");
            $stmt->execute([$data["first_name"],$data["last_name"],$data["email"],$data["birth_year"],$data["gender"]]);
            $participantId = $pdo->lastInsertId();
        }
        $stmt = $pdo->prepare("INSERT INTO registrations (participant_id,race_id,shirt_size) VALUES (?,?,?)");
        $stmt->execute([$participantId, $data["race_id"], $data["shirt_size"]]);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}
