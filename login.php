session_start();

if(password_verify($input_password, $data['password'])) {
    $_SESSION['user'] = $data;
}