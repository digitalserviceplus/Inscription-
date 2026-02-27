<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $telephone = htmlspecialchars($_POST["telephone"]);
    $commentaire = htmlspecialchars($_POST["commentaire"]);

    // ---- Enregistrement dans fichier ----
    $data = "$nom,$prenom,$email,$telephone,$commentaire\n";
    $file = "inscriptions.txt";

    // Vérifie si le fichier existe sinon le crée
    if (!file_exists($file)) {
        file_put_contents($file, "Nom,Prénom,Email,Téléphone,Commentaire\n");
    }

    if(file_put_contents($file, $data, FILE_APPEND) !== false){
        echo "<h2>Merci $prenom $nom, votre inscription est enregistrée !</h2>";
    } else {
        echo "<h2>Erreur : impossible d’enregistrer l’inscription.</h2>";
    }
}
?>