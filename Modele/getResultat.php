<?php

    $sql = "SELECT Count(*), A.alim_nom_fr
    FROM
    (
    select Prenom, Aliment1
    FROM resultats R
    union all
    select Prenom, Aliment2
    FROM resultats R
    union all
    select Prenom, Aliment3
    FROM resultats R
    union all
    select Prenom, Aliment4
    FROM resultats R
    union all
    select Prenom, Aliment5
    FROM resultats R
    union all
    select Prenom, Aliment6
    FROM resultats R
    union all
    select Prenom, Aliment7
    FROM resultats R
    union all
    select Prenom, Aliment8
    FROM resultats R
    union all
    select Prenom, Aliment9
    FROM resultats R
    union all
    select Prenom, Aliment10
    FROM resultats R
    ) R
    RIGHT JOIN aliments A ON R.Aliment1 = A.im_code
    GROUP BY  A.alim_nom_fr
    ORDER BY Count(*) DESC, A.alim_nom_fr ASC limit 10";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();

    // Afficher les données
    $result = $stmt->fetchAll()

?>