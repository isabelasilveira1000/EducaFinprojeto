<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\Disciplina;
use App\Validators\UserValidator;
use App\Models\StudyProgress;

require_once __DIR__ . '/../Models/Disciplina.php';

class UserController
{
    public function index(): void
    {
        $this->render('users/index', [
            'title' => 'Usuários',
            'users' => User::all(),
            'disciplinas' => Disciplina::all(),
        ]);
    }

    public function show(string $id = ''): void
    {
        $user = User::find((int) $id);

        if (!$user) {
            http_response_code(404);
            exit('Usuário não encontrado');
        }

        $this->render('users/index', [
            'title' => 'Usuário',
            'users' => [$user],
            'disciplinas' => Disciplina::all(),
        ]);
    }

    public function create(): void
    {
        $this->render('users/form', [
            'title' => 'Novo usuário',
            'errors' => [],
            'old' => [],
            'csrf' => $this->csrfToken(),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }

        $this->checkCsrf();

        $input = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];

        $errors = (new UserValidator())->validate($input);

        if (!$errors && User::emailExists($input['email'])) {
            $errors['email'] = 'Este e-mail já está cadastrado.';
        }

        if ($errors) {
            http_response_code(422);
            $old = $input;
            unset($old['password']);
            $this->render('users/form', [
                'title' => 'Novo usuário',
                'errors' => $errors,
                'old' => $old,
                'csrf' => $this->csrfToken(),
            ]);
            return;
        }

        $id = User::create($input['name'], $input['email'], $input['phone'], $input['password']);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        header('Location: ' . url('user/perfil'));
        exit;
    }

    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . url('user/perfil'));
            exit;
        }

        $this->render('users/login', [
            'title' => 'Entrar',
            'errors' => [],
            'old' => [],
            'csrf' => $this->csrfToken(),
            'accountMessage' => $_SESSION['account_archive_message'] ?? '',
        ]);
        unset($_SESSION['account_archive_message']);
    }

    public function authenticate(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $user = $email !== '' ? User::findByEmail($email) : null;

        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(422);
            $this->render('users/login', [
                'title' => 'Entrar',
                'errors' => ['login' => 'E-mail ou senha incorretos.'],
                'old' => ['email' => $email],
                'csrf' => $this->csrfToken(),
            ]);
            return;
        }

        if (!empty($user['archived_at'])) {
            http_response_code(403);
            $this->render('users/login', [
                'title' => 'Entrar',
                'errors' => ['login' => 'Esta conta está arquivada. Seus dados foram preservados; entre em contato com quem administra o sistema para solicitar a reativação.'],
                'old' => ['email' => $email],
                'csrf' => $this->csrfToken(),
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        header('Location: ' . url('user/perfil'));
        exit;
    }

    public function logout(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        unset($_SESSION['user_id']);
        session_regenerate_id(true);
        header('Location: ' . url('home/index'));
        exit;
    }

    public function arquivarConta(): void
    {
        $this->requirePost();
        $this->checkCsrf();
        $user = $this->requireLogin();

        $senha = (string) ($_POST['password'] ?? '');
        $hash = User::senhaHash((int) $user['id']);

        if ($hash === null || !password_verify($senha, $hash)) {
            $_SESSION['account_archive_message'] = 'A senha não confere. A conta continua ativa.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        User::arquivar((int) $user['id']);
        unset($_SESSION['user_id']);
        session_regenerate_id(true);
        $_SESSION['account_archive_message'] = 'Sua conta foi arquivada. Seus dados foram preservados.';
        header('Location: ' . url('user/login'));
        exit;
    }

    public function perfil(): void
    {
        $user = $this->requireLogin();
        $photoMessage = $_SESSION['profile_photo_message'] ?? null;
        unset($_SESSION['profile_photo_message']);
        $accountArchiveMessage = $_SESSION['account_archive_message'] ?? null;
        unset($_SESSION['account_archive_message']);

        $this->render('users/perfil', [
            'title' => 'Meu perfil',
            'user' => $user,
            'csrf' => $this->csrfToken(),
            'photoMessage' => $photoMessage,
            'accountArchiveMessage' => $accountArchiveMessage,
        ]);
    }

    public function atualizarFoto(): void
    {
        $this->requirePost();
        $this->checkCsrf();
        $user = $this->requireLogin();

        $foto = $_FILES['photo'] ?? null;
        if (!is_array($foto) || (int) ($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $_SESSION['profile_photo_message'] = 'Selecione uma imagem válida para enviar.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        $caminhoTemporario = (string) ($foto['tmp_name'] ?? '');
        $tamanho = (int) ($foto['size'] ?? 0);
        if ($tamanho <= 0 || $tamanho > 3 * 1024 * 1024 || !is_uploaded_file($caminhoTemporario)) {
            $_SESSION['profile_photo_message'] = 'A imagem deve ter até 3 MB.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        $tiposPermitidos = [
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'image/webp' => '.webp',
        ];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($caminhoTemporario);
        $imagem = @getimagesize($caminhoTemporario);

        if (
            !is_string($mime) ||
            !isset($tiposPermitidos[$mime]) ||
            $imagem === false ||
            ($imagem['mime'] ?? '') !== $mime
        ) {
            $_SESSION['profile_photo_message'] = 'Use uma imagem JPG, PNG ou WEBP.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        $diretorio = dirname(__DIR__, 2) . '/public/uploads/avatars';
        if (!is_dir($diretorio) && !mkdir($diretorio, 0755, true) && !is_dir($diretorio)) {
            $_SESSION['profile_photo_message'] = 'Não foi possível preparar o armazenamento da foto.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        $nomeArquivo = bin2hex(random_bytes(16)) . $tiposPermitidos[$mime];
        if (!move_uploaded_file($caminhoTemporario, $diretorio . '/' . $nomeArquivo)) {
            $_SESSION['profile_photo_message'] = 'Não foi possível salvar a foto. Tente novamente.';
            header('Location: ' . url('user/perfil'));
            exit;
        }

        User::atualizarFoto((int) $user['id'], $nomeArquivo);
        $_SESSION['profile_photo_message'] = 'Sua foto de perfil foi atualizada.';
        header('Location: ' . url('user/perfil'));
        exit;
    }

    public function plano(): void
    {
        $this->requireLogin();

        // Ainda não existe tabela de progresso: "feitos" fica em 0 até registrar o que foi estudado.
        $itens = array_map(static fn (array $d): array => [
            'nome' => $d['nome'],
            'url' => url('disciplina/conteudo/' . $d['slug'] . '/' . $d['conteudos'][0]['slug']),
            'feitos' => 0,
            'total' => count($d['conteudos']),
        ], array_values(Disciplina::all()));

        $this->render('users/plano', [
            'title' => 'Plano de estudos',
            'itens' => $itens,
        ]);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido');
        }
    }

    /** Devolve o usuário logado ou manda para o login. */
    private function requireLogin(): array
    {
        $id = (int) ($_SESSION['user_id'] ?? 0);
        $user = $id > 0 ? User::find($id) : null;

        if (!$user) {
            unset($_SESSION['user_id']);
            header('Location: ' . url('user/login'));
            exit;
        }

        return $user;
    }

    private function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function checkCsrf(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(403);
            exit('Token inválido');
        }
    }

    private function render(string $view, array $data = []): void
    {
        $base = __DIR__ . '/../Views/';

        $renderFile = static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            require $__file;
            return ob_get_clean();
        };

        $content = $renderFile($base . $view . '.php', $data);
        $vars = $data + ['content' => $content];

        echo $renderFile($base . 'layouts/main.php', $vars);
    }
    public function adicionarPlano(): void
{
    $this->requirePost();
    $this->checkCsrf();

    $user = $this->requireLogin();

    $disciplinaSlug = trim($_POST['disciplina_slug'] ?? '');
    $conteudoSlug = trim($_POST['conteudo_slug'] ?? '');

    // Confere se a aula realmente existe.
    $resultado = Disciplina::findConteudo(
        $disciplinaSlug,
        $conteudoSlug
    );

    if ($resultado === null) {
        http_response_code(404);
        exit('Conteúdo não encontrado.');
    }

    
    StudyProgress::adicionar(
        (int) $user['id'],
        $disciplinaSlug,
        $conteudoSlug
    );

    // Volta para a aula.
    header(
        'Location: ' . url(
            'disciplina/conteudo/' .
            $disciplinaSlug . '/' .
            $conteudoSlug
        )
    );

    exit;
}
}
