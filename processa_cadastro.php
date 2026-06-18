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
    $name             = $_POST['name']             ?? '';
    $email            = $_POST['email']            ?? '';
    $password         = $_POST['password']         ?? '';
    $confirm_password = $_POST['confirm-password'] ?? '';

    if ($password !== $confirm_password) {
        die("As senhas não coincidem. Por favor, tente novamente.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $result = pg_query_params(
        $conn,
        "INSERT INTO usuarios (nome, email, senha) VALUES ($1, $2, $3)",
        [$name, $email, $hashed_password]
    );

    if ($result) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . pg_last_error($conn);
    }

    pg_close($conn);
}
