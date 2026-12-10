<?php
    var_dump($_POST["plateia_atualizada"]);
    file_put_contents('plateia.json', '[]');
    file_put_contents('plateia.json', $_POST["plateia_atualizada"]);
    echo
    "<script>
        alert('Cadeiras cadastradas com sucesso!');
        window.location.href = '../../cadastro.php';
    </script>";    


?>