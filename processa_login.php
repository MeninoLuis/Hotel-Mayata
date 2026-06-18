<?php
$conn = pg_connect(sprintf(
    "host=%s port=%s dbname=%s user=%s password=%s",
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_PORT') ?: '5432',
    getenv('DB_NAME') ?: 'hotel-mataya',
    getenv('DB_USER'),
    getenv('DB_PASS')
));

if (!$conn) {
    die("Erro ao conectar ao banco de dados: " . pg_last_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email']    ?? '';
    $password = $_POST['password'] ?? '';

    $result = pg_query_params($conn, "SELECT senha FROM usuarios WHERE email = $1", [$email]);

    if ($result && pg_num_rows($result) > 0) {
        $row = pg_fetch_assoc($result);
        if (password_verify($password, $row['senha'])) {
            echo "Login bem-sucedido! Bem-vindo.";
        } else {
            echo "Senha incorreta.";
        }
    } else {
        echo "Usuário não encontrado.";
    }

    pg_close($conn);
}
