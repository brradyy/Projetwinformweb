<?php
// models/user.php

function verifierIdentifiants($email, $password, $pdo) {
    // 1. On cherche l'utilisateur par son EMAIL (et non 'connectant')
    $query = "SELECT * FROM utilisateur WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $salt = $user['salt'];
        $hashBDD = $user['mdp'];

        // 2. On reproduit exactement le hachage C# : SHA256(password + salt) en Base64
        // Le paramètre 'true' dans hash() permet d'obtenir le binaire brut pour le base64
        $hashInput = base64_encode(hash('sha256', $password . $salt, true));

        // 3. Comparaison
        if ($hashInput === $hashBDD) {
            return $user; // Succès !
        }
    }
    
    return false; // Échec
}


function inscrireUtilisateur($pseudo, $email, $mdp, $pdo) {
    // 1. Générer un Salt de 16 octets en Base64 (comme en C#)
    $salt = base64_encode(random_bytes(16));

    // 2. Hacher le mot de passe : Base64(SHA256(mdp + salt))
    $hash = base64_encode(hash('sha256', $mdp . $salt, true));

    // 3. Insertion dans la base de données
    $query = "INSERT INTO utilisateur (pseudo, email, mdp, salt) VALUES (:pseudo, :email, :mdp, :salt)";
    $stmt = $pdo->prepare($query);
    
    return $stmt->execute([
        'pseudo' => $pseudo,
        'email'  => $email,
        'mdp'    => $hash,
        'salt'   => $salt
    ]);
}
?>