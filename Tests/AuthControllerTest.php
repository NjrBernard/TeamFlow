<?php

namespace Tests\Unit\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\MockObject\MockObject;
use Controller\AuthController;
use Core\Response;
use Core\Session;
use Core\Request;
use Repository\PersonnelRepository;
use Repository\ClientRepository;
use Repository\ProjetRepository;
use Repository\TacheRepository;
use Repository\EquipeRepository;

#[AllowMockObjectsWithoutExpectations]
class AuthControllerTest extends TestCase
{
    private AuthController $authController;
    private MockObject $response;
    private MockObject $session;
    private Request $request;
    private MockObject $personnelRepository;
    private MockObject $projetRepository;
    private MockObject $tacheRepository;
    private MockObject $clientRepository;
    private MockObject $equipeRepository;

    protected function setUp(): void
    {
        $_POST = [];

        // Créer les mocks pour les dépendances
        $this->response = $this->createMock(Response::class);
        $this->session = $this->createMock(Session::class);
        $this->request = new Request();
        $this->personnelRepository = $this->createMock(PersonnelRepository::class);
        $this->projetRepository = $this->createMock(ProjetRepository::class);
        $this->tacheRepository = $this->createMock(TacheRepository::class);
        $this->clientRepository = $this->createMock(ClientRepository::class);
        $this->equipeRepository = $this->createMock(EquipeRepository::class);

        // Initialiser le contrôleur avec les mocks
        $this->authController = new AuthController(
            $this->response,
            $this->session,
            $this->request,
            $this->personnelRepository,
            $this->projetRepository,
            $this->tacheRepository,
            $this->clientRepository,
            $this->equipeRepository
        );
    }

    // ===== Tests pour redirectToLogin (GET) =====

    /**
     * Test: GET /connexion affiche la page de connexion
     */
    public function testRedirectToLoginGetRendersLoginPage(): void
    {
        // Arrange
        $_SERVER['REQUEST_METHOD'] = 'GET';

        $this->response->expects($this->once())
            ->method('render')
            ->with('connexion', [], 200);

        // Act
        $this->authController->redirectToLogin();

        // Assert - render() a été appelé avec les bons paramètres
    }

    // ===== Tests pour redirectToLogin (POST) - Erreurs de validation =====

    /**
     * Test: POST sans username -> erreur
     */
    public function testRedirectToLoginPostWithoutUsernameReturnsError(): void
    {
        // Arrange
        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => '', 'password' => 'password123'];

        $this->response->expects($this->once())
            ->method('render')
            ->with('connexion', [
                'errors' => ['username' => "Le nom d'utilisateur est requis."],
                'username' => '',
            ], 200);

        // Act
        $this->authController->redirectToLogin();

        // Assert - render() a été appelé avec l'erreur username
    }

    /**
     * Test: POST sans password -> erreur
     */
    public function testRedirectToLoginPostWithoutPasswordReturnsError(): void
    {
        // Arrange
        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => 'user@email.com', 'password' => ''];

        $this->response->expects($this->once())
            ->method('render')
            ->with('connexion', [
                'errors' => ['password' => "Le mot de passe est requis."],
                'username' => 'user@email.com',
            ], 200);

        // Act
        $this->authController->redirectToLogin();

        // Assert
    }

    /**
     * Test: POST sans username ET password -> erreurs multiples
     */
    public function testRedirectToLoginPostWithoutCredentialsReturnsMultipleErrors(): void
    {
        // Arrange
        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => '', 'password' => ''];

        $this->response->expects($this->once())
            ->method('render')
            ->with('connexion', [
                'errors' => [
                    'username' => "Le nom d'utilisateur est requis.",
                    'password' => "Le mot de passe est requis.",
                ],
                'username' => '',
            ], 200);

        // Act
        $this->authController->redirectToLogin();

        // Assert
    }

    // ===== Tests pour redirectToLogin (POST) - Authentification échouée =====

    /**
     * Test: Identifiants invalides -> erreur "Email ou mot de passe incorrect"
     */
    public function testRedirectToLoginPostWithInvalidCredentialsReturnsError(): void
    {
        // Arrange
        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => 'user@email.com', 'password' => 'wrongpassword'];

        $this->personnelRepository->expects($this->once())
            ->method('verifyPassword')
            ->with('user@email.com', 'wrongpassword')
            ->willReturn(null);

        $this->response->expects($this->once())
            ->method('render')
            ->with('connexion', [
                'errors' => ['general' => "Email ou mot de passe incorrect."],
                'username' => 'user@email.com',
            ], 200);

        // Act
        $this->authController->redirectToLogin();

        // Assert
    }

    // ===== Tests pour redirectToLogin (POST) - Authentification réussie =====

    /**
     * Test: Identifiants valides -> connexion réussie et redirection
     */
    #[RunInSeparateProcess]
    public function testRedirectToLoginPostWithValidCredentialsLogsInAndRedirects(): void
    {
        ob_start();
        session_start();

        // Arrange
        $userData = [
            'id' => 1,
            'Email' => 'john@example.com',
            'Nom' => 'Doe',
            'Prenom' => 'John',
            'Role' => 'Manager',
        ];

        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => 'john@example.com', 'password' => 'correctpassword'];

        $this->personnelRepository->expects($this->once())
            ->method('verifyPassword')
            ->with('john@example.com', 'correctpassword')
            ->willReturn($userData);

        $this->response->expects($this->once())
            ->method('redirect')
            ->with('/');

        // Act & Assert - On expect la redirection
        $this->authController->redirectToLogin();

        $this->assertSame(1, $_SESSION['user_id']);
        $this->assertSame('john@example.com', $_SESSION['user']);

        ob_end_clean();
    }

    /**
     * Test: Username avec espaces -> trim appliqué correctement
     */
    #[RunInSeparateProcess]
    public function testRedirectToLoginPostTrimsUsername(): void
    {
        ob_start();
        session_start();

        // Arrange
        $userData = [
            'id' => 2,
            'Email' => 'jane@example.com',
            'Nom' => 'Smith',
            'Prenom' => 'Jane',
            'Role' => 'Developer',
        ];

        $_SERVER['REQUEST_METHOD'] = 'POST';

        $_POST = ['username' => '  jane@example.com  ', 'password' => 'password123'];

        $this->personnelRepository->expects($this->once())
            ->method('verifyPassword')
            ->with('jane@example.com', 'password123')
            ->willReturn($userData);

        $this->response->expects($this->once())
            ->method('redirect')
            ->with('/');

        // Act
        $this->authController->redirectToLogin();

        $this->assertSame(2, $_SESSION['user_id']);
        $this->assertSame('jane@example.com', $_SESSION['user']);

        // Assert

        ob_end_clean();
    }

    // ===== Tests pour redirectToLogout =====

    /**
     * Test: Logout détruit la session et redirige
     */
    #[RunInSeparateProcess]
    public function testRedirectToLogoutDestroysSessionAndRedirects(): void
    {
        ob_start();
        session_start();

        // Arrange
        $this->response->expects($this->once())
            ->method('redirect')
            ->with('/connexion');

        // Act
        $this->authController->redirectToLogout();

        // Assert - redirect() a été appelé avec la bonne URL

        ob_end_clean();
    }

    // ===== Protection des pages =====

    /**
     * Test: un cookie fabriqué sans session ne suffit pas à passer pour connecté
     */
    public function testRequireLoginRefusesForgedCookie(): void
    {
        $_COOKIE['user_connected'] = 'intrus@example.com';
        $_SESSION = [];

        $this->response->expects($this->once())
            ->method('redirect')
            ->with('/connexion');

        $this->authController->requireLogin();
    }
}
