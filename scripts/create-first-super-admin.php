<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Acesso não autorizado.\n");
}

require_once __DIR__ . '/../app/config/db.php';

function readInput(string $label): string
{
    echo $label;
    return trim((string) fgets(STDIN));
}

function readPassword(string $label): string
{
    echo $label;

    if (PHP_OS_FAMILY === 'Windows') {
        $command = 'powershell.exe -NoProfile -Command "$secure = Read-Host -AsSecureString; '
            . '$pointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure); '
            . 'try { [Runtime.InteropServices.Marshal]::PtrToStringBSTR($pointer) } '
            . 'finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($pointer) }"';

        $password = shell_exec($command);

        if (!is_string($password)) {
            throw new RuntimeException(
                'Não foi possível ler a palavra-passe.'
            );
        }

        return rtrim($password, "\r\n");
    }

    system('stty -echo');

    try {
        $password = trim((string) fgets(STDIN));
    } finally {
        system('stty echo');
        echo PHP_EOL;
    }

    return $password;
}

$pdo = getConnection();

$lockName = 'eventhub_initial_super_admin';
$lockAcquired = false;
$exitCode = 0;

try {
    $lock = $pdo->prepare('SELECT GET_LOCK(:lock_name, 10)');
    $lock->execute(['lock_name' => $lockName]);

    $lockAcquired = (int) $lock->fetchColumn() === 1;

    if (!$lockAcquired) {
        throw new RuntimeException(
            'Não foi possível obter o bloqueio da configuração inicial.'
        );
    }

    $stmt = $pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'super_admin'"
    );

    if ((int) $stmt->fetchColumn() > 0) {
        throw new RuntimeException(
            'Já existe um superadministrador. A configuração inicial não está disponível.'
        );
    }

    echo "\n=== Configuração inicial do EventHub ===\n\n";

    $name = readInput('Nome completo: ');
    $email = readInput('Email: ');

    if ($name === '' || strlen($name) > 120) {
        throw new RuntimeException(
            'O nome é obrigatório e deve ter até 120 caracteres.'
        );
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        throw new RuntimeException(
            'O endereço de email é inválido.'
        );
    }

    $password = readPassword(
        'Palavra-passe (mínimo 12 caracteres): '
    );

    $confirmation = readPassword(
        'Confirmar palavra-passe: '
    );

    if (strlen($password) < 12 || strlen($password) > 72) {
        throw new RuntimeException(
            'A palavra-passe deve ter entre 12 e 72 bytes.'
        );
    }

    if ($password !== $confirmation) {
        throw new RuntimeException(
            'As palavras-passe não coincidem.'
        );
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    if ($hash === false) {
        throw new RuntimeException(
            'Não foi possível proteger a palavra-passe.'
        );
    }

    $insert = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role, status)
         VALUES (:name, :email, :password_hash, "super_admin", "active")'
    );

    $insert->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => $hash,
    ]);

    echo "\nSuperadministrador criado com sucesso.\n";
    echo "Já pode iniciar sessão no EventHub.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "\nERRO: " . $e->getMessage() . "\n");
    $exitCode = 1;
} finally {
    if ($lockAcquired) {
        $release = $pdo->prepare(
            'SELECT RELEASE_LOCK(:lock_name)'
        );

        $release->execute(['lock_name' => $lockName]);
    }
}

exit($exitCode);
