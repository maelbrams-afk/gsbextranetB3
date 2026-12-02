<?php
//on insère le fichier qui contient les fonctions


 /**
 * Teste si un quelconque visiteur est connecté
 * @return vrai ou faux 
 */
function estConnecte(){
  return isset($_SESSION['id']);
}
/**
 * Enregistre dans une variable session les infos d'un visiteur
 
 * @param $id 
 * @param $nom
 * @param $prenom
 */
function connecter($id, $nom, $prenom, $role = 'medecin'){
	$_SESSION['id'] = $id;
	$_SESSION['nom'] = $nom;
	$_SESSION['prenom'] = $prenom;
	$_SESSION['role'] = $role;
}

function estAdmin(){
	return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function estChefProduit(){
	return isset($_SESSION['role']) && in_array($_SESSION['role'], array('admin', 'chef_produit'), true);
}

function jetonCsrf(){
	if (!isset($_SESSION['jetonCsrf'])) {
		$_SESSION['jetonCsrf'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['jetonCsrf'];
}

function verifierJetonCsrf($jeton){
	return isset($_SESSION['jetonCsrf'])
		&& is_string($jeton)
		&& hash_equals($_SESSION['jetonCsrf'], $jeton);
}

function estDateIsoValide($date) {
    if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parties)) {
        return false;
    }
    return checkdate((int)$parties[2], (int)$parties[3], (int)$parties[1]);
}

/* gestion des erreurs*/
/**
 * Indique si une valeur est un entier positif ou nul
 
 * @param $valeur
 * @return vrai ou faux
*/
function estEntierPositif($valeur) {
	return preg_match("/[^0-9]/", $valeur) == 0;
	
}

/**
 * Indique si un tableau de valeurs est constitué d'entiers positifs ou nuls
 
 * @param $tabEntiers : le tableau
 * @return vrai ou faux
*/
function estTableauEntiers($tabEntiers) {
	$ok = true;
	if (isset($unEntier) ){
		foreach($tabEntiers as $unEntier){
			if(!estEntierPositif($unEntier)){
		 		$ok=false; 
			}
		}	
	}
	return $ok;
}

/**
 * Ajoute le libellé d'une erreur au tableau des erreurs 
 
 * @param $msg : le libellé de l'erreur 
 */
function ajouterErreur($msg){
   if (! isset($_REQUEST['erreurs'])){
      $_REQUEST['erreurs']=array();
	} 
   $_REQUEST['erreurs'][]=$msg;
}
/**
 * Retoune le nombre de lignes du tableau des erreurs 
 
 * @return le nombre d'erreurs
 */
function nbErreurs(){
   if (!isset($_REQUEST['erreurs'])){
	   return 0;
	}
	else{
	   return count($_REQUEST['erreurs']);
	}
}


function input_data($data){
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;

}


    
    function generateCode(){
          // Generate a 6 digits hexadecimal number
	  $numbytes = 3; // Because 6 digits hexadecimal = 3 bytes
	  $bytes = openssl_random_pseudo_bytes($numbytes); 
          $hex   = bin2hex($bytes);
	  return $hex;
        
    }
    
    
    

/**
 * 2FA - Génère un code à 6 chiffres (les zéros du début sont conservés : 004217)
 * random_int() est cryptographiquement sûr, contrairement à rand()
 * @return string
 */
function generateCodeA2f() {
    return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * 2FA - Envoie le code de connexion par mail
 * @param string $code
 * @param string $mail adresse du médecin
 * @return bool vrai si le mail a été accepté pour envoi
 */
function envoieCodeA2f($code, $mail) {
    $sujet   = "GSB Extranet - votre code de connexion";
    $message = "Votre code de connexion : " . $code . "\n"
             . "Il est valable 1 minute.\n\n"
             . "Si vous n'êtes pas à l'origine de cette connexion, ignorez ce message.";
    $entetes = "From: no-reply@gsb.fr\r\nContent-Type: text/plain; charset=UTF-8";
    return mail($mail, $sujet, $message, $entetes);
}

/**
 * Vérifie qu'une image de produit est un JPG ou PNG de 2 Mo maximum.
 * L'absence de nouveau fichier est acceptée pour conserver l'image actuelle.
 * @param array $fichier élément de $_FILES
 * @return string message d'erreur, ou chaîne vide si le fichier est valide
 */
function erreurImageProduit($fichier) {
    if (!is_array($fichier) || !isset($fichier['error'])) {
        return "Le fichier envoyé est invalide.";
    }
    if ($fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK || empty($fichier['tmp_name'])) {
        return "Le téléversement de l'image a échoué.";
    }

    $taille = filesize($fichier['tmp_name']);
    if ($taille === false || $taille === 0 || $taille > 2 * 1024 * 1024) {
        return "L'image ne doit pas dépasser 2 Mo.";
    }

    $informations = @getimagesize($fichier['tmp_name']);
    if ($informations === false) {
        return "Le fichier choisi n'est pas une image valide.";
    }

    $mime = finfo_open(FILEINFO_MIME_TYPE);
    if ($mime === false) {
        throw new RuntimeException("La vérification du type d'image n'est pas disponible.");
    }
    $type = finfo_file($mime, $fichier['tmp_name']);
    finfo_close($mime);

    $typesAutorises = array(
        'image/jpeg' => IMAGETYPE_JPEG,
        'image/png' => IMAGETYPE_PNG
    );
    if (!isset($typesAutorises[$type]) || $informations[2] !== $typesAutorises[$type]) {
        return "Seules les images JPG et PNG sont acceptées.";
    }

    return '';
}

/**
 * Enregistre l'image sous un nom généré par le serveur.
 * @param array $fichier élément de $_FILES
 * @return string|null chemin relatif à enregistrer, ou NULL si aucune image
 */
function enregistrerImageProduit($fichier) {
    if ($fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $erreur = erreurImageProduit($fichier);
    if ($erreur !== '') {
        throw new InvalidArgumentException($erreur);
    }

    $informations = getimagesize($fichier['tmp_name']);
    $extension = $informations[2] === IMAGETYPE_JPEG ? 'jpg' : 'png';
    $nomFichier = bin2hex(random_bytes(16)) . '.' . $extension;
    $chemin = 'images/produits/' . $nomFichier;
    $destination = __DIR__ . '/../' . $chemin;

    if (!move_uploaded_file($fichier['tmp_name'], $destination)) {
        throw new RuntimeException("L'image n'a pas pu être enregistrée.");
    }
    return $chemin;
}

function supprimerImageProduit($chemin) {
    if (!is_string($chemin)
        || !preg_match('~^images/produits/[a-f0-9]{32}\.(jpg|png)$~', $chemin)
    ) {
        return;
    }

    $fichier = __DIR__ . '/../' . $chemin;
    if (is_file($fichier) && !unlink($fichier)) {
        error_log("Impossible de supprimer l'ancienne image produit : " . $chemin);
    }
}

?>