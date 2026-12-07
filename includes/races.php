<?php

require_once __DIR__ . "/functions.php";

function validateRace($input) {
    $data = [];
    foreach (["name", "distance", "description", "price"] as $field) {
        $data[$field] = formText($input, $field);
    }
    $errors = [];
    $id = isset($input["id"]) && is_string($input["id"])
        ? filter_var($input["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 2147483647]])
        : false;
    if ($id === false) {
        $errors[] = "Neispravan ID trke.";
    }
    $data["id"] = $id;
    $length = textLength($data["name"]);
    if ($length < 1 || $length > 100) {
        $errors[] = "Naziv trke mora imati od 1 do 100 znakova.";
    }
    if (!preg_match('/^\d+(?:\.\d{1,3})?$/D', $data["distance"])
        || (float)$data["distance"] < 0.001 || (float)$data["distance"] > 9999.999) {
        $errors[] = "Distanca mora biti od 0.001 do 9999.999 KM, sa najviše tri decimale.";
    }
    if (!preg_match('/^\d+(?:\.\d{1,2})?$/D', $data["price"])
        || (float)$data["price"] > 99999999.99) {
        $errors[] = "Cena mora biti od 0 do 99999999.99 RSD, sa najviše dve decimale.";
    }
    if (textLength($data["description"]) < 0 || strlen($data["description"]) > 65535) {
        $errors[] = "Opis trke je predugačak ili sadrži neispravne znakove.";
    }
    return ["data" => $data, "errors" => $errors];
}

function saveRace($pdo, $data) {
    $pdo->beginTransaction();
    try {
        if ($data["id"] > 0) {
            $check = $pdo->prepare("SELECT id FROM races WHERE id = ? FOR UPDATE");
            $check->execute([$data["id"]]);
            if (!$check->fetch()) {
                throw new DomainException("Trka koju pokušavate da izmenite više ne postoji.");
            }
            $stmt = $pdo->prepare("UPDATE races SET name=?, distance=?, description=?, price=? WHERE id=?");
            $stmt->execute([$data["name"], $data["distance"], $data["description"], $data["price"], $data["id"]]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO races (name,distance,description,price) VALUES (?,?,?,?)");
            $stmt->execute([$data["name"], $data["distance"], $data["description"], $data["price"]]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}

function deleteRace($pdo, $id) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT id FROM races WHERE id=? FOR UPDATE");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            throw new DomainException("Trka više ne postoji.");
        }
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE race_id=?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            throw new DomainException("Trka ima prijave i ne može biti obrisana.");
        }
        $stmt = $pdo->prepare("DELETE FROM races WHERE id=?");
        $stmt->execute([$id]);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}
