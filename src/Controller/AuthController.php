<?php

namespace Controller;


use Controller\AppController;
use Core\Request;
use Core\Response;
use Core\Session;
use PHPMailer\PHPMailer\PHPMailer;
use Repository\ClientRepository;
use Repository\EquipeRepository;
use Repository\PersonnelRepository;
use Repository\ProjetRepository;
use Repository\TacheRepository;

final class AuthController extends AppController
{
    public function __construct(
        Response $response,
        Session $session,
        Request $request,
        PersonnelRepository $personnelRepository,
        ProjetRepository $projetRepository,
        TacheRepository $tacheRepository,
        ClientRepository $clientRepository,
        EquipeRepository $equipeRepository
    ) {
        parent::__construct($response, $session, $request, $personnelRepository, $projetRepository, $tacheRepository, $clientRepository, $equipeRepository);
    }
    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for login---------------------------------------------
    // -----------------------------------------------------------------------------------------

    public function redirectToLogin(): void
    {

        if ($this->request->isPost()) {

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors = [];

            if ($username === '') {
                $errors['username'] = "Le nom d'utilisateur est requis.";
            }
            if ($password === '') {
                $errors['password'] = "Le mot de passe est requis.";
            }
            if (empty($errors)) {
                // Vérifie l'email et le mot de passe avec verifyPassword()
                $person = $this->personnelRepository->verifyPassword($username, $password);

                if ($person) {
                    // ✅ Connexion réussie
                    setcookie("user_connected", $person['Email'], time() + 3600, "/");

                    $_SESSION['user'] = $person['Email'];
                    $_SESSION['user_id'] = $person['id'];
                    $_SESSION['user_nom'] = $person['Nom'];
                    $_SESSION['user_prenom'] = $person['Prenom'];
                    $_SESSION['user_role'] = $person['Role'];

                    $this->response->redirect('/');
                    return;
                } else {
                    // ❌ Identifiants incorrects
                    $errors['general'] = "Email ou mot de passe incorrect.";
                }
            }

            // Si on est là :  échec -> on rend la page avec erreurs
            $this->response->render('connexion', [
                'errors' => $errors,
                'username' => $username,
            ], 200);
            return;
        } else {
            // GET -> affiche la page
            $this->response->render('connexion', [], 200);
        }
    }


    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for logout--------------------------------------------
    // -----------------------------------------------------------------------------------------

    // Créer une fonction de déconnexion
    public function redirectToLogout(): void
    {
        // Supprimer le cookie en le mettant à une date passée
        setcookie("user_connected", "", time() - 3600, "/");

        // Détruire la session
        session_destroy();

        // Rediriger vers la page de connexion
        $this->response->redirect('/connexion');
    }

    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for forgot password--------------------------------------------
    // -----------------------------------------------------------------------------------------

public function forgotPassword(): void
{
    // GET : afficher la page
    if ($this->request->isGet()) {
        $this->response->render('forgot-password', ['session' => $this->session]);
        return;
    }

    // POST : traiter le formulaire
    if ($this->request->isPost()) {
        $email = trim($_POST['email'] ?? '');
        // validation basique
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set('error', 'Adresse e‑mail invalide');
            header('Location: /forgot-password');
            exit;
        }

        $person = $this->personnelRepository->findPersonByEmail($email);

  // Toujours réponse générique pour l'utilisateur
    if ($person === null) {
        error_log("ForgotPassword: email non trouvé pour $email");
        $this->session->set('success', 'Si l’adresse existe, un lien de réinitialisation a été envoyé.');
        header('Location: /forgot-password');
        exit;
    }

    // Récupérer la bonne clé (respect de la casse)
    $recipient = $person['Email'] ?? $person['email'] ?? null;
    if (!is_string($recipient) || $recipient === '') {
        error_log("ForgotPassword: clé Email introuvable dans le résultat repository pour id={$person['id']}");
        $this->session->set('error', 'Erreur interne. Voir logs serveur.');
        header('Location: /forgot-password');
        exit;
    }

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', time() + 3600);

    $this->personnelRepository->updateResetToken((int)$person['id'], $token, $expires);

    $sent = $this->sendResetEmail($recipient, $token);
    if (!$sent) {
        error_log("ForgotPassword: envoi email échoué pour $recipient");
    } else {
        error_log("ForgotPassword: email envoyé pour $recipient");
    }

    $this->session->set('success', 'Si l’adresse existe, un lien de réinitialisation a été envoyé.');
    header('Location: /forgot-password');
    exit;
}
}



public function resetPassword(): void
{
    // GET : afficher le formulaire de reset (avec token)
    if ($this->request->isGet()) {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            $this->session->set('error', 'Token manquant');
            header('Location: /connexion');
            exit;
        }

        $person = $this->personnelRepository->findByToken($token);
        if ($person === false) {
            $this->session->set('error', 'Lien expiré ou invalide');
            header('Location: /connexion');
            exit;
        }

        // afficher la vue reset-password (et non forgot-password)
        $this->response->render('reset-password', [
            'session' => $this->session,
            'token' => $token
        ]);
        return;
    }

    // POST : traitement du formulaire de reset
    if ($this->request->isPost()) {
        $token = $_POST['token'] ?? '';
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');

        if ($newPassword !== $confirmPassword) {
            $this->session->set('error', 'Mots de passe différents');
            header('Location: /reset-password?token=' . urlencode($token));
            exit;
        }

        if (strlen($newPassword) < 6) {
            $this->session->set('error', 'Mot de passe trop court (6+ chars)');
            header('Location: /reset-password?token=' . urlencode($token));
            exit;
        }

        $person = $this->personnelRepository->findByToken($token);
        if ($person === false) {
            $this->session->set('error', 'Token invalide');
            header('Location: /connexion');
            exit;
        }

        // updatePassword() s'occupe du hachage
        $this->personnelRepository->updatePassword((int)$person['id'], $newPassword);
        // marquer le token comme utilisé
        $this->personnelRepository->markResetUsed((int)$person['id']);

        $this->session->set('success', 'Mot de passe réinitialisé !');
        header('Location: /connexion');
        exit;
    }
}

private function sendResetEmail(string $to, string $token): bool
{
    $mail = new PHPMailer(true);

    try {
        // DEBUG côté serveur (log)
        $mail->SMTPDebug = 0;
        $mail->Debugoutput = function($str, $level) {
            error_log("PHPMailer debug [$level]: $str");
        };

        // CONFIG SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = getenv('SMTP_USER') ?: '';
        $mail->Password   = getenv('SMTP_PASSWORD') ?: '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // EXPEDITEUR : doit idéalement correspondre à l'adresse SMTP pour éviter DMARC/SPF issues
        $mail->setFrom(getenv('SMTP_USER') ?: 'no-reply@example.com', 'TeamFlow');

        // DESTINATAIRE
        $mail->addAddress($to);

        // CONTENU
        $mail->isHTML(true);
        $mail->Subject = 'Réinitialisation du mot de passe';

        // Utiliser une URL publique (https) si en prod ; localhost ne fonctionnera pas pour l'utilisateur distant
        $baseUrl = $_ENV['APP_URL'] ?? 'http://localhost'; // définir APP_URL en prod
        $resetLink = rtrim($baseUrl, '/') . "/reset-password?token=" . urlencode($token);

        $mail->Body = "
            <p>Bonjour,</p>
            <p>Cliquez sur le lien ci-dessous pour réinitialiser votre mot de passe :</p>
            <p><a href='{$resetLink}'>{$resetLink}</a></p>
            <p>Ce lien expire dans 1 heure.</p>
        ";

        if (!$mail->send()) {
            error_log("PHPMailer send failed: " . $mail->ErrorInfo);
            return false;
        }

        return true;
    } catch (\Throwable $e) {
        // Log complet pour debug (ne pas afficher en prod)
        error_log("FORGOT-PW ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString());
        return false;
    }
}}
