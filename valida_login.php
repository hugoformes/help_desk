<?php
 
 
    session_start();
    // echo $_GET['email'];
    // echo '<br>';
    // echo $_GET['password'];
 
 
    // echo $_POST['email'];
    // echo '<br>';
    // echo $_POST['password'];
 
    $usuario_autenticado = false;
 
 
    $usuarios_app = array(
        array('email' => 'admin@teste.com.br', 'password' => '123456 '),
        array('email' => 'user@teste.com.br', 'password' => 'abcd ')
    );
 
    foreach($usuarios_app as $user){
        if($user['email'] == $_POST['email'] && $user['password'] == $_POST['password']){
        $usuario_autenticado = true;
        }
    }
 
    if($usuario_autenticado){
        echo 'Usuário Autenticado';
        $_SESSION['autenticado'] = 'SIM';
        header('Location: home.php');
    } else {
        $_SESSION['autenticado'] = 'NÃO';
        // echo 'Erro de autenticação';
        header('Location: index.php?login=erro');
    }
?>
 