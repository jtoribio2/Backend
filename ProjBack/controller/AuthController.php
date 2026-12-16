
<?php

use Firebase\JWT\JWT;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../model/Usuari.php';

$configJWT = require __DIR__ . '/../config/jwt.php';
$configGithub = require __DIR__ . '/../config/github.php';
$configCaptcha = require __DIR__ . '/../config/captcha.php';

$modelUsuari = new Usuari($conexion);

$baseUrl = '/practiques/bakend/nf1/00Continguts/ProjBack/';

$errorsAuth = [];

$datosFormulario = [
    'usuario' => '',
    'dni' => '',
    'email' => ''
];

/**
 * Comprova que el DNI tingui un format i una lletra correctes.
 */
function validarDni(string $dni): bool
{
    $dni = strtoupper(trim($dni));

    if (!preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
        return false;
    }

    $lletres = 'TRWAGMYFPDXBNJZSQVHLCKE';
    $numero = (int) substr($dni, 0, 8);
    $lletra = substr($dni, -1);

    return $lletra === $lletres[$numero % 23];
}


/**
 * Verifica el CAPTCHA de Cloudflare Turnstile.
 */
function verificarCaptcha(
    string $token,
    array $configCaptcha
): bool {
    if ($token === '') {
        return false;
    }

    $curl = curl_init($configCaptcha['verify_url']);

    $datos = [
        'secret' => $configCaptcha['secret_key'],
        'response' => $token
    ];

    if (!empty($_SERVER['REMOTE_ADDR'])) {
        $datos['remoteip'] = $_SERVER['REMOTE_ADDR'];
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($datos),
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $respuesta = curl_exec($curl);
    $codigoHTTP = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($respuesta === false || $codigoHTTP !== 200) {
        error_log('Error al verificar Cloudflare Turnstile.');
        return false;
    }

    $resultado = json_decode($respuesta, true);

    return is_array($resultado)
        && ($resultado['success'] ?? false) === true;
}


/**
 * Registra un usuari tradicional.
 */
function registrarUsuari(
    Usuari $modelUsuari,
    string $nombre,
    string $dni,
    string $email,
    string $password,
    string $confirmarPassword
): array {
    $errors = [];

    $nombre = trim($nombre);
    $dni = strtoupper(trim($dni));
    $email = trim($email);

    if ($nombre === '') {
        $errors[] = 'El nom d\'usuari és obligatori.';
    } elseif (strlen($nombre) > 100) {
        $errors[] = 'El nom no pot superar els 100 caràcters.';
    }

    if (!validarDni($dni)) {
        $errors[] = 'El DNI no és vàlid.';
    } elseif ($modelUsuari->existeixDni($dni)) {
        $errors[] = 'Aquest DNI ja està registrat.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'El correu electrònic no és vàlid.';
    } elseif (strlen($email) > 150) {
        $errors[] = 'El correu electrònic és massa llarg.';
    } elseif ($modelUsuari->existeixEmail($email)) {
        $errors[] = 'Aquest correu electrònic ja està registrat.';
    }

    if ($password !== $confirmarPassword) {
        $errors[] = 'Les contrasenyes no coincideixen.';
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $errors[] = 'La contrasenya ha de tenir almenys 8 caràcters, una majúscula, una minúscula i un número.';
    }

    if (!empty($errors)) {
        return $errors;
    }

    try {
        $registrat = $modelUsuari->registrar(
            $nombre,
            $dni,
            $email,
            $password
        );

        if (!$registrat) {
            $errors[] = 'No s\'ha pogut completar el registre.';
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $errors[] = 'Aquest DNI o correu electrònic ja està registrat.';
        } else {
            throw $e;
        }
    }

    return $errors;
}

/**
 * Genera el JWT i inicia sessió.
 */
function crearSessioJWT(
    array $usuari,
    array $configJWT,
    bool $rememberMe = false
): bool {
    $ara = time();

    // Durada del token: 30 dies si es vol recordar la sessió.
    $durada = $rememberMe
        ? 30 * 24 * 60 * 60
        : $configJWT['expiration'];

    $payload = [
        'iat' => $ara,
        'exp' => $ara + $durada,
        'sub' => (string) $usuari['id'],
        'nombre' => $usuari['nombre'],
        'email' => $usuari['email'],
        'rol' => $usuari['rol']
    ];

    $token = JWT::encode(
        $payload,
        $configJWT['secret'],
        $configJWT['algorithm']
    );

    $opcionsCookie = [
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ];

    // Només establim una data de caducitat si es vol recordar.
    if ($rememberMe) {
        $opcionsCookie['expires'] = $ara + $durada;
    }

    return setcookie('access_token', $token, $opcionsCookie);
}

/**
 * Inicia sessió amb correu i contrasenya.
 */
function iniciarSessio(
    Usuari $modelUsuari,
    string $email,
    string $password,
    array $configJWT,
    bool $rememberMe = false
): bool {
    $usuari = $modelUsuari->consultarPerEmail(trim($email));

    if (
        !$usuari ||
        empty($usuari['password']) ||
        !password_verify($password, $usuari['password'])
    ) {
        return false;
    }

    return crearSessioJWT($usuari, $configJWT, $rememberMe);
}

/**
 * Tanca la sessió eliminant el token JWT.
 */
function tancarSessio(): void
{
    setcookie('access_token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Realitza una petició HTTP a GitHub.
 */
function peticioGithub(
    string $url,
    string $metode = 'GET',
    ?string $token = null,
    ?array $dades = null
): array {
    $curl = curl_init($url);

    $headers = [
        'Accept: application/vnd.github+json',
        'User-Agent: HABITATE'
    ];

    if ($token !== null) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    if ($dades !== null) {
        $headers[] = 'Content-Type: application/json';
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $metode,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => false
    ]);

    if ($dades !== null) {
        curl_setopt(
            $curl,
            CURLOPT_POSTFIELDS,
            json_encode($dades)
        );
    }

    $resposta = curl_exec($curl);
    $codiHTTP = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $errorCurl = curl_error($curl);

    curl_close($curl);

    if ($resposta === false) {
        throw new RuntimeException(
            'Error de connexió amb GitHub: ' . $errorCurl
        );
    }

    $resultat = json_decode($resposta, true);

    if (!is_array($resultat)) {
        throw new RuntimeException(
            'GitHub ha retornat una resposta no vàlida.'
        );
    }

    if ($codiHTTP < 200 || $codiHTTP >= 300) {
        throw new RuntimeException(
            'GitHub ha rebutjat la petició. Codi HTTP: ' . $codiHTTP
        );
    }

    return $resultat;
}

/**
 * Recupera un correu verificat de GitHub.
 */
function obtenirEmailVerificat(string $token): string
{
    $emails = peticioGithub(
        'https://api.github.com/user/emails',
        'GET',
        $token
    );

    foreach ($emails as $email) {
        if (
            !empty($email['primary']) &&
            !empty($email['verified']) &&
            !empty($email['email'])
        ) {
            return strtolower(trim($email['email']));
        }
    }

    foreach ($emails as $email) {
        if (
            !empty($email['verified']) &&
            !empty($email['email'])
        ) {
            return strtolower(trim($email['email']));
        }
    }

    throw new RuntimeException(
        'No tens cap correu verificat disponible a GitHub.'
    );
}

/**
 * Intercanvia el codi OAuth per un token d'accés.
 */
function obtenirTokenGithub(
    string $code,
    array $configGithub
): string {
    $curl = curl_init(
        'https://github.com/login/oauth/access_token'
    );

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'client_id' => $configGithub['client_id'],
            'client_secret' => $configGithub['client_secret'],
            'code' => $code,
            'redirect_uri' => $configGithub['redirect_uri']
        ]),
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'User-Agent: HABITATE'
        ],
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => false
    ]);

    $resposta = curl_exec($curl);
    $codiHTTP = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $errorCurl = curl_error($curl);

    curl_close($curl);

    if ($resposta === false) {
        throw new RuntimeException(
            'No s\'ha pogut contactar amb GitHub: ' . $errorCurl
        );
    }

    $dades = json_decode($resposta, true);

    if (
        $codiHTTP !== 200 ||
        !is_array($dades) ||
        empty($dades['access_token'])
    ) {
        throw new RuntimeException(
            'No s\'ha pogut obtenir el token de GitHub.'
        );
    }

    return $dades['access_token'];
}

/**
 * Redirigeix a GitHub per iniciar l'autorització.
 */
function iniciarOAuthGithub(array $configGithub): void
{
    $state = bin2hex(random_bytes(32));

    $_SESSION['github_oauth_state'] = $state;

    $url = 'https://github.com/login/oauth/authorize?' .
        http_build_query([
            'client_id' => $configGithub['client_id'],
            'redirect_uri' => $configGithub['redirect_uri'],
            'scope' => 'read:user user:email',
            'state' => $state
        ]);

    header('Location: ' . $url);
    exit;
}

/**
 * Gestiona la resposta de GitHub.
 */
function gestionarCallbackGithub(
    Usuari $modelUsuari,
    array $configGithub,
    array $configJWT,
    string $baseUrl
): void {
    if (
        empty($_GET['state']) ||
        empty($_SESSION['github_oauth_state']) ||
        !hash_equals(
            $_SESSION['github_oauth_state'],
            (string) $_GET['state']
        )
    ) {
        unset($_SESSION['github_oauth_state']);

        header('Location: ' . $baseUrl . 'login.php?github=error');
        exit;
    }

    unset($_SESSION['github_oauth_state']);

    if (!empty($_GET['error'])) {
        header('Location: ' . $baseUrl . 'login.php?github=cancelado');
        exit;
    }

    if (empty($_GET['code'])) {
        header('Location: ' . $baseUrl . 'login.php?github=error');
        exit;
    }

    $token = obtenirTokenGithub(
        (string) $_GET['code'],
        $configGithub
    );

    $perfil = peticioGithub(
        'https://api.github.com/user',
        'GET',
        $token
    );

    if (empty($perfil['id'])) {
        throw new RuntimeException(
            'No s\'ha pogut identificar el compte de GitHub.'
        );
    }

    $githubId = (string) $perfil['id'];
    $email = obtenirEmailVerificat($token);

    $nombre = trim(
        (string) ($perfil['name'] ?? $perfil['login'] ?? '')
    );

    if ($nombre === '') {
        $nombre = 'Usuari GitHub';
    }

    if (strlen($nombre) > 100) {
        $nombre = substr($nombre, 0, 100);
    }

    // Primer comprovem si el GitHub ja està vinculat.
    $usuari = $modelUsuari->consultarPerGithubId($githubId);

    if ($usuari) {
        if (empty($usuari['dni'])) {
            $_SESSION['github_pending'] = [
                'github_id' => $githubId,
                'email' => $usuari['email'],
                'nombre' => $usuari['nombre']
            ];

            header('Location: ' . $baseUrl . 'github-completar.php');
            exit;
        }

        crearSessioJWT($usuari, $configJWT);

        header('Location: ' . $baseUrl . 'viviendas.php');
        exit;
    }

    // Comprovem si ja existeix un compte amb aquest correu.
    $usuari = $modelUsuari->consultarPerEmail($email);

    if ($usuari) {
        if (
            !empty($usuari['github_id']) &&
            (string) $usuari['github_id'] !== $githubId
        ) {
            throw new RuntimeException(
                'Aquest compte ja està vinculat a un altre GitHub.'
            );
        }

        if (empty($usuari['github_id'])) {
            if (!$modelUsuari->vincularGithub(
                (int) $usuari['id'],
                $githubId
            )) {
                throw new RuntimeException(
                    'No s\'ha pogut vincular el compte de GitHub.'
                );
            }

            $usuari = $modelUsuari->consultarPerId(
                (int) $usuari['id']
            );
        }

        if (empty($usuari['dni'])) {
            $_SESSION['github_pending'] = [
                'github_id' => $githubId,
                'email' => $usuari['email'],
                'nombre' => $usuari['nombre']
            ];

            header('Location: ' . $baseUrl . 'github-completar.php');
            exit;
        }

        crearSessioJWT($usuari, $configJWT);

        header('Location: ' . $baseUrl . 'viviendas.php');
        exit;
    }

    // Compte nou: encara no el desem a la base de dades.
    $_SESSION['github_pending'] = [
        'github_id' => $githubId,
        'email' => $email,
        'nombre' => $nombre
    ];

    header('Location: ' . $baseUrl . 'github-completar.php');
    exit;
}

/**
 * Gestiona el formulari de completar el registre de GitHub.
 */
function completarRegistreGithub(
    Usuari $modelUsuari,
    array $configJWT,
    string $baseUrl
): void {
    if (empty($_SESSION['github_pending'])) {
        header('Location: ' . $baseUrl . 'registre.php');
        exit;
    }

    $dni = strtoupper(trim($_POST['dni'] ?? ''));

    if (!validarDni($dni)) {
        $_SESSION['github_completion_error'] = 'El DNI no és vàlid.';

        header('Location: ' . $baseUrl . 'github-completar.php');
        exit;
    }

    $pendent = $_SESSION['github_pending'];

    try {
        // Comprovem si l'usuari ja existeix a través de GitHub.
        $usuari = $modelUsuari->consultarPerGithubId(
            $pendent['github_id']
        );

        if ($usuari) {
            // Si ja existeix, només completem el DNI.
            if ($modelUsuari->existeixDni($dni)) {
                $_SESSION['github_completion_error'] =
                    'Aquest DNI ja està registrat.';

                header('Location: ' . $baseUrl . 'github-completar.php');
                exit;
            }

            $completat = $modelUsuari->completarRegistreGithub(
                $pendent['github_id'],
                $dni
            );

            if (!$completat) {
                throw new RuntimeException(
                    'No s\'ha pogut completar el registre.'
                );
            }
        } else {
            // Si és un compte nou, comprovem que el correu no existeixi.
            if ($modelUsuari->existeixEmail($pendent['email'])) {
                throw new RuntimeException(
                    'Aquest correu ja està registrat.'
                );
            }

            if ($modelUsuari->existeixDni($dni)) {
                $_SESSION['github_completion_error'] =
                    'Aquest DNI ja està registrat.';

                header('Location: ' . $baseUrl . 'github-completar.php');
                exit;
            }

            // Creem el compte directament amb el DNI complet.
            $registrat = $modelUsuari->registrarAmbGithubComplet(
                $pendent['nombre'],
                $pendent['email'],
                $pendent['github_id'],
                $dni
            );

            if (!$registrat) {
                throw new RuntimeException(
                    'No s\'ha pogut completar el registre.'
                );
            }
        }

        // Recuperem l'usuari creat o actualitzat.
        $usuari = $modelUsuari->consultarPerGithubId(
            $pendent['github_id']
        );

        if (!$usuari || empty($usuari['dni'])) {
            throw new RuntimeException(
                'No s\'ha pogut verificar el registre.'
            );
        }

        unset(
            $_SESSION['github_pending'],
            $_SESSION['github_completion_error'],
            $_SESSION['github_completion_csrf']
        );

        crearSessioJWT($usuari, $configJWT);

        header('Location: ' . $baseUrl . 'viviendas.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $_SESSION['github_completion_error'] =
                'El DNI o el correu ja estan registrats.';

            header('Location: ' . $baseUrl . 'github-completar.php');
            exit;
        }

        throw $e;
    }
}

/**
 * Gestiona les peticions OAuth abans dels formularis tradicionals.
 */
if (($_GET['accion'] ?? '') === 'github') {
    iniciarOAuthGithub($configGithub);
}

if (isset($_GET['code']) || isset($_GET['state']) || isset($_GET['error'])) {
    try {
        gestionarCallbackGithub(
            $modelUsuari,
            $configGithub,
            $configJWT,
            $baseUrl
        );
    } catch (Throwable $e) {
        error_log('Error OAuth GitHub: ' . $e->getMessage());

        header('Location: ' . $baseUrl . 'login.php?github=error');
        exit;
    }
}

/**
 * Gestiona els formularis enviats per POST.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accio = $_POST['accion'] ?? '';

    if ($accio === 'registrar') {

        $nombre = trim($_POST['usuario'] ?? '');
        $dni = strtoupper(trim($_POST['dni'] ?? ''));
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmarPassword = $_POST['confirm_password'] ?? '';

        $datosFormulario = [
            'usuario' => $nombre,
            'dni' => $dni,
            'email' => $email
        ];


        // Verifiquem el CAPTCHA abans de permetre el registre.
        $captchaToken = trim($_POST['cf-turnstile-response'] ?? '');

        if (!verificarCaptcha($captchaToken, $configCaptcha)) {
            $errorsAuth[] = 'No se ha podido verificar el CAPTCHA. Inténtalo de nuevo.';
        } else {
            $errorsAuth = registrarUsuari(
                $modelUsuari,
                $nombre,
                $dni,
                $email,
                $password,
                $confirmarPassword
            );
        }


        if (empty($errorsAuth)) {
            header('Location: ' . $baseUrl . 'login.php?registre=correcte');
            exit;
        }
    } elseif ($accio === 'iniciar_sessio') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $datosFormulario = [
            'usuario' => '',
            'dni' => '',
            'email' => $email
        ];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorsAuth[] = 'El correu electrònic no és vàlid.';
        } elseif ($password === '') {
            $errorsAuth[] = 'La contrasenya és obligatòria.';
        } else {
            $rememberMe = isset($_POST['remember_me'])
                && $_POST['remember_me'] === '1';

            $loginCorrecte = iniciarSessio(
                $modelUsuari,
                $email,
                $password,
                $configJWT,
                $rememberMe
            );

            if ($loginCorrecte) {
                header('Location: ' . $baseUrl . 'viviendas.php');
                exit;
            }

            $errorsAuth[] =
                'El correu electrònic o la contrasenya són incorrectes.';
        }
    } elseif ($accio === 'completar_github') {

        $csrfToken = $_POST['csrf_token'] ?? '';
        $csrfSession = $_SESSION['github_completion_csrf'] ?? '';

        if (
            $csrfToken === '' ||
            $csrfSession === '' ||
            !hash_equals($csrfSession, $csrfToken)
        ) {
            http_response_code(403);
            exit('La sol·licitud no és vàlida. Torna a intentar-ho.');
        }

        unset($_SESSION['github_completion_csrf']);

        completarRegistreGithub(
            $modelUsuari,
            $configJWT,
            $baseUrl
        );
    } elseif ($accio === 'tancar_sessio') {

        tancarSessio();

        header('Location: ' . $baseUrl . 'viviendas.php');
        exit;
    }
}
