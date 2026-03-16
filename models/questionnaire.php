<?php
// models/questionnaire.php

function getAllQuestionnaires($pdo) {
    // On récupère le nom, le thème et on compte le nombre de questions 
    // Note : Ajuste les noms de colonnes id_theme selon ta base réelle
    $sql = "SELECT q.id, q.nom, t.appellation as theme, 
            (SELECT COUNT(*) FROM comporte WHERE id_questionnaire = q.id) as nb_questions
            FROM questionnaire q
            JOIN theme t ON q.id_theme = t.id";
    
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getQuestionsByQuestionnaire($id, $pdo) {
    // On récupère les questions liées à un questionnaire spécifique 
    $sql = "SELECT q.libelle, tq.libelle as type 
            FROM question q
            JOIN comporte c ON q.id = c.id_question
            JOIN type_question tq ON q.id_type_question = tq.id
            WHERE c.id_questionnaire = :id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>