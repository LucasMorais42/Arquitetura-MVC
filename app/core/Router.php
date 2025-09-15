<?php
// - Declara o início de uma classe chamada Router. Uma classe é um "molde" para criar objetos que agrupam dados e funcionalidades.
class Router {
    public function run() {
        $controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
/*
    Tenta pegar o valor do parâmetro controller da URL. Por exemplo, 
    na URL www.site.com/index.php?controller=produtos, o valor seria "produtos".
    isset(...) verifica se esse parâmetro existe na URL.
    ? ... : ... é um operador ternário, uma forma compacta de um if/else.

    Tradução: "Se o parâmetro controller existir na URL, a variável $controller recebe o valor dele. Caso contrário, a variável $controller recebe o valor padrão 'home'."
*/
        $controller = ucfirst(strtolower($controller)) . 'Controller';
/*
    Esta linha padroniza o nome do controlador para seguir uma convenção.
    strtolower($controller): Converte todo o nome para minúsculas. Ex: "PRODUTOS" se torna "produtos".
    ucfirst(...): Converte a primeira letra para maiúscula. Ex: "produtos" se torna "Produtos".
    . 'Controller': Concatena (junta) o sufixo "Controller" ao final do nome.

    Exemplo: Se a URL for ?controller=produtos, o valor de $controller ao final desta linha será "ProdutosController". Se a URL não tiver o parâmetro, o valor será "HomeController".
*/
        $controllerFile = "../app/controllers/$controller.php";
/*  
    Aqui, montamos o caminho completo para o arquivo do controlador.
    Ele assume que os arquivos de controlador estão na pasta ../app/controllers/.

    Exemplo: Se $controller for "ProdutosController", o valor de $controllerFile será "../app/controllers/ProdutosController.php".
*/    
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerInstance = new $controller();
            if (method_exists($controllerInstance, 'index')) {
                $controllerInstance->index();
                /*
                    if (file_exists($controllerFile)) - Verifica se o arquivo que montamos na linha anterior realmente existe no servidor. Esta é uma verificação de segurança e integridade essencial.

                    Depois, criamos um objeto (uma instância) da classe do controlador.
                    O new é o comando para criar um objeto.
                    $controller é usado como um nome de classe dinâmico. Se $controller contém a string "ProdutosController", esta linha é o mesmo que escrever new ProdutosController().

                    O novo objeto é armazenado na variável $controllerInstance.
                */
            } else {
                echo "Erro: Método 'index' não encontrado no controlador.";
            }
        } else {
            echo "Erro 404: Página não encontrada.";
            /*
                Se a classe do controlador existir, mas não tiver um método index, exibe uma mensagem de erro específica.
            */
        }
    }
}
?>
