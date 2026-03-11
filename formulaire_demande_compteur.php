<?php
// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validation des données
    $errors = [];
    
    // Fonction de nettoyage des données
    function cleanInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    // Validation des champs requis
    $required_fields = ['nom_prenom', 'localite', 'adresse', 'quartier', 'nationalite', 'num_identite', 'date_naissance', 'telephone_fixe', 'telephone_portable'];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = "Le champ " . str_replace('_', ' ', $field) . " est requis.";
        }
    }
    
    // Si pas d'erreurs, traitement des données
    if (empty($errors)) {
        // Ici, vous pouvez ajouter le code pour traiter les données
        // Par exemple : sauvegarde dans une base de données
        $success = "Formulaire soumis avec succès!";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de Demande d'Abonnement</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="tel"], input[type="date"] { width: 100%; padding: 8px; }
        .radio-group { display: flex; gap: 20px; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>FORMULAIRE DE DEMANDE</h1>
    <h2>Pour un abonnement de compteur Prépayé</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="success">
            <p><?php echo $success; ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label>Numéro de Référence:</label>
            <input type="text" name="num_reference" value="<?php echo isset($_POST['num_reference']) ? cleanInput($_POST['num_reference']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Date:</label>
            <input type="date" name="date" value="<?php echo isset($_POST['date']) ? cleanInput($_POST['date']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Type de compteur:</label>
            <input type="text" name="type_compteur" value="<?php echo isset($_POST['type_compteur']) ? cleanInput($_POST['type_compteur']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Usage:</label>
            <div class="radio-group">
                <label><input type="radio" name="usage" value="domestique" <?php echo (isset($_POST['usage']) && $_POST['usage'] == 'domestique') ? 'checked' : ''; ?>> Domestique</label>
                <label><input type="radio" name="usage" value="epicerie" <?php echo (isset($_POST['usage']) && $_POST['usage'] == 'epicerie') ? 'checked' : ''; ?>> Epicerie</label>
                <label><input type="radio" name="usage" value="industriel" <?php echo (isset($_POST['usage']) && $_POST['usage'] == 'industriel') ? 'checked' : ''; ?>> Industriel</label>
                <label><input type="radio" name="usage" value="administratif" <?php echo (isset($_POST['usage']) && $_POST['usage'] == 'administratif') ? 'checked' : ''; ?>> Bâtiment Administratif</label>
            </div>
        </div>

        <h3>INFORMATIONS CONCERNANT LE DEMANDEUR</h3>

        <div class="form-group">
            <label>Nom et prénom:</label>
            <input type="text" name="nom_prenom" required value="<?php echo isset($_POST['nom_prenom']) ? cleanInput($_POST['nom_prenom']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Localité:</label>
            <input type="text" name="localite" required value="<?php echo isset($_POST['localite']) ? cleanInput($_POST['localite']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Adresse Privée:</label>
            <input type="text" name="adresse" required value="<?php echo isset($_POST['adresse']) ? cleanInput($_POST['adresse']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Quartier et emplacement de l'Installation CPP:</label>
            <input type="text" name="quartier" required value="<?php echo isset($_POST['quartier']) ? cleanInput($_POST['quartier']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Nationalité:</label>
            <input type="text" name="nationalite" required value="<?php echo isset($_POST['nationalite']) ? cleanInput($_POST['nationalite']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Numéro carte d'identité / passeport / permis de conduire:</label>
            <input type="text" name="num_identite" required value="<?php echo isset($_POST['num_identite']) ? cleanInput($_POST['num_identite']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Date et Lieu de naissance:</label>
            <input type="text" name="date_naissance" required value="<?php echo isset($_POST['date_naissance']) ? cleanInput($_POST['date_naissance']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Statut:</label>
            <div class="radio-group">
                <label><input type="radio" name="statut" value="agent_eda" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'agent_eda') ? 'checked' : ''; ?>> Agent de l'EDA</label>
                <label><input type="radio" name="statut" value="fonctionnaire" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'fonctionnaire') ? 'checked' : ''; ?>> Fonctionnaire</label>
                <label><input type="radio" name="statut" value="entrepreneur" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'entrepreneur') ? 'checked' : ''; ?>> Entrepreneur</label>
                <label><input type="radio" name="statut" value="employe" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'employe') ? 'checked' : ''; ?>> Employé</label>
                <label><input type="radio" name="statut" value="commercant" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'commercant') ? 'checked' : ''; ?>> Commerçant(e)</label>
                <label><input type="radio" name="statut" value="retraite" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'retraite') ? 'checked' : ''; ?>> Retraité</label>
                <label><input type="radio" name="statut" value="autre" <?php echo (isset($_POST['statut']) && $_POST['statut'] == 'autre') ? 'checked' : ''; ?>> Autre</label>
            </div>
        </div>

        <div class="form-group">
            <label>Numéro de téléphone (fixe):</label>
            <input type="tel" name="telephone_fixe" required value="<?php echo isset($_POST['telephone_fixe']) ? cleanInput($_POST['telephone_fixe']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Portable:</label>
            <input type="tel" name="telephone_portable" required value="<?php echo isset($_POST['telephone_portable']) ? cleanInput($_POST['telephone_portable']) : ''; ?>">
        </div>

        <div class="form-group">
            <h3>MODALITES DE PAIEMENT</h3>
            <div class="radio-group">
                <label><input type="radio" name="paiement" value="versement" checked> Versement (EXIM BANK)</label>
            </div>
        </div>

        <div class="form-group">
            <h3>DECLARATION DU CLIENT</h3>
            <p>Je certifie sur l'honneur que les informations ci-dessus sont exactes et je m'engage à informer l'EDA d'un éventuel changement. J'accepte les termes et conditions définis à l'annexe.</p>
        </div>

        <div class="form-group">
            <label>Nom du demandeur:</label>
            <input type="text" name="nom_demandeur" required value="<?php echo isset($_POST['nom_demandeur']) ? cleanInput($_POST['nom_demandeur']) : ''; ?>">
        </div>

        <div class="form-group">
            <label>Date:</label>
            <input type="date" name="date_signature" required value="<?php echo isset($_POST['date_signature']) ? cleanInput($_POST['date_signature']) : ''; ?>">
        </div>

        <div class="form-group">
            <input type="submit" value="Soumettre la demande">
        </div>
    </form>
</body>
</html>
