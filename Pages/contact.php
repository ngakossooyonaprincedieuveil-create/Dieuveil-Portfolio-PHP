<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Dieuveil NGAKOSSO</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php require "../Composants/fonctions.php"; ?>
    <?php
    $erreurs = [];
    $success = false;

    $Nom = '';
    $Email = '';
    $Sujet = '';
    $Message = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $Nom = nettoyer($_POST['Nom'] ?? '');
        $Email = nettoyer($_POST['Email'] ?? '');
        $Sujet = nettoyer($_POST['Sujet'] ?? '');
        $Message = nettoyer($_POST['Message'] ?? '');

        if (!champ_requis($Nom)) {
            $erreurs[] = "Le nom est obligatoire.";
        }
        if (!champ_requis($Email) || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Adresse email invalide.";
        }
        if (empty($erreurs)) {
            $success = true;
        }
    }
    ?>
    <?php
    $demande = [
        'Nom' => nettoyer($_POST['Nom'] ?? ''),
        'Email' => nettoyer($_POST['Email'] ?? ''),
        'Type' => nettoyer($_POST['Type'] ?? ''),
        'Description' => nettoyer($_POST['Description'] ?? '')
    ];
    ?>
    <?php
    
    ?>
    <?php require "../Composants/navigation.php"; ?>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Me Contacter</h1>
            <p>Des questions ? Tu as un projet ? Contacte-moi !</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Formulaire de Contact -->
                <div class="contact-form">
                    <h2>Envoie-moi un message</h2>
                    <form method="POST" id="contactForm">
                        <div class="form-group">
                            <label for="Nom">Nom *</label>
                            <input type="text" id="Nom" name="Nom" required>
                        </div>
                        <div class="form-group">
                            <label for="Email">Email *</label>
                            <input type="email" id="Email" name="Email" required>
                        </div>
                        <div class="form-group">
                            <label for="Sujet">Sujet *</label>
                            <input type="text" id="Sujet" name="Sujet" required>
                        </div>
                        <div class="form-group">
                            <label for="Message">Message *</label>
                            <textarea id="Message" name="Message" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </form>
                </div>

                <!-- Formulaire de Demande de Projet -->
                <div class="project-request-form">
                    <h2>Demande de Projet</h2>
                    <form method="POST" id="projectForm">
                        <div class="form-group">
                            <label for="Nom">Nom de l'entreprise / Client *</label>
                            <input type="text" id="Nom" name="Nom" required>
                        </div>
                        <div class="form-group">
                            <label for="Email">Email *</label>
                            <input type="email" id="Email" name="Email" required>
                        </div>
                        <div class="form-group">
                            <label for="Type">Type de projet *</label>
                            <select id="Type" name="Type" required>
                                <option value="">-- Sélectionne --</option>
                                <option value="site-vitrine">Site Vitrine</option>
                                <option value="site-ecommerce">Site e-commerce</option>
                                <option value="web-app">Application Web</option>
                                <option value="redesign">Redesign</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="project-description">Description de ton projet *</label>
                            <textarea id="project-description" name="project-description" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer ma demande</button>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h2>Autres moyens de me contacter</h2>
                <div class="info-items">
                    <div class="info-item">
                        <h3>Email</h3>
                        <p><a href="mailto:ngakossooyonaprincedieuveil@gmail.com">ngakossooyonaprincedieuveil@gmail.com</a></p>
                    </div>
                    <div class="info-item">
                        <h3>Réseaux Sociaux</h3>
                        <p>
                            <a href="https://github.com" target="_blank">GitHub</a> | 
                            <a href="https://linkedin.com" target="_blank">LinkedIn</a> | 
                            <a href="https://twitter.com" target="_blank">Twitter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Gestion des formulaires
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour ton message ! Je te répondrai bientôt.');
            this.reset();
        });

        document.getElementById('projectForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour ta demande de projet ! Je vais l\'examiner rapidement.');
            this.reset();
        });
    </script>
    
</body>
 <?php require "../Composants/pied-de-page.php"; ?>
</html>