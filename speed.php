<?php
	include("conn.php"); 
	if (!isset($conn)) {
    die("Erreur : La variable $conn n'existe pas. Vérifiez le nom dans conn.php");
	}

	require_once __DIR__. '/vendor/autoload.php';

	$faker = Faker\Factory::create('fr_FR'); 

	 //insertion des livres
	//Boucle pour créer 20 livres
	for ($i = 1; $i < 10000; $i++) {

		
	 	// On génère les fausses infos
		$titre = $faker->sentence(3);
		$auteur = $faker->name;
		$isbn = $faker->isbn13;
		$nb_exemplaires = $faker->numberBetween(1, 10);
	 	// On prépare la commande SQL
		$sql = "INSERT INTO livre (titre, auteur, isbn, nombre_exemplaire)
			VALUES ('$titre', '$auteur', '$isbn', $nb_exemplaires)";
		
		// On exécute en utilisant $conn qui vient du fichier config.php
		mysqli_query($conn, $sql);
		
	echo "Livre ajouté : $titre <br>";
	 }

	 echo "Terminé !";


	//insertion des abonner 
	for ($i = 1; $i < 1000; $i++) {
		
		// On génère les fausses infos
		$nom = $faker->lastName;
		$prenom = $faker->firstName;
		$email = $faker->safeEmail;
		$date_inscrip = $faker->date('Y-m-d');

	// On prépare la commande SQL
		$sql = "INSERT INTO abonne( nom, prenom, email, date_inscrip) VALUES ('$nom','$prenom','$email','$date_inscrip')";
		
		// On exécute en utilisant $conn qui vient du fichier config.php
		mysqli_query($conn, $sql);
		
	 	echo "Abonne ajouté : $nom  <br>";
	 }

	echo "Terminé !";
	
	//insertion des utilisateur
	 for ($i = 1; $i < 22; $i++) {
		
	// 	// On génère les fausses infos
		$nom = mysqli_real_escape_string($conn, $faker->name);
		$pw = mysqli_real_escape_string($conn, $faker->password);
		$role = mysqli_real_escape_string($conn, $faker->randomElement(['Admin']));
		
	// 	// On prépare la commande SQL
	 	$sql = "INSERT INTO utilisateur(nom_utilisateur, mot_de_passe, role) VALUES ('$nom','$pw','$role')";
		
		// On exécute en utilisant $conn qui vient du fichier config.php
		mysqli_query($conn, $sql);
		
		echo "Utilisateur ajouté : $nom <br>";
	}

	echo "Terminé !"; //
	
	set_time_limit(0);

echo "Génération des 1000 emprunts avec retours effectifs...<br>";

for ($i = 0; $i < 1000; $i++) {
    $id_l = rand(1, 10000);
    $id_A= rand(1, 1000);
    
    // 1. Date d'emprunt en 2026
    $dateObj = $faker->dateTimeBetween('-6 months', 'now');
    $date_emprunt = $dateObj->format('Y-m-d');
    
    // 2. Date de retour prévue (+14 jours)
    $datePrevueObj = clone $dateObj;
    $datePrevueObj->modify('+14 days');
    $date_retour_prevue = $datePrevueObj->format('Y-m-d');

    // 3. Date de retour effective (aléatoire)
    // On imagine que 70% des gens ont déjà rendu le livre
    if (rand(1, 10) <= 7) {
        // Le livre a été rendu entre 1 et 20 jours après l'emprunt
        $jours_ecoules = rand(1, 20);
        $dateEffectiveObj = clone $dateObj;
        $dateEffectiveObj->modify("+$jours_ecoules days");
        $date_retour_effective = "'" . $dateEffectiveObj->format('Y-m-d') . "'";
    } else {
        // Le livre n'est pas encore rendu
        $date_retour_effective = "NULL";
    }

    // 4. Insertion SQL
    // Attention : pas de guillemets autour de $date_retour_effective car il contient déjà soit 'DATE' soit NULL
    $sql = "INSERT INTO emprunt( id_l, id_A, date_emprunt, date_retour_prevue, date_retour_effective)  
            VALUES ($id_l, $id_A, '$date_emprunt', '$date_retour_prevue', $date_retour_effective)";
    
    mysqli_query($conn, $sql);
}
    

echo "<b>Terminé ! Les dates effectives ont été ajoutées.</b>";

?>