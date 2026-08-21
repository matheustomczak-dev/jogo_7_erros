O que tava dando errado
O projeto veio com vários erros e não rodava. Tinha variável com nome trocado, arquivo de conexão que não abria porque o caminho tava errado e a opção de editar nem aparecia na tela. Além disso, dava pra mandar código malicioso pelos campos do formulário.

Os 3 Erros de Código
Nome de variável trocado no index.php: O arquivo de conexão usava $conn, mas lá na tabela do HTML tava tentando puxar $conexao e $usuarios, aí o PHP travava e dava erro.

Caminho do arquivo errado (include): Os arquivos dentro da pasta public tentavam chamar o conexao.php direto. Teve que colocar ../infra/conexao.php pra ele conseguir achar a pasta.

Falta da tela de edição: Tinha um pedaço de código pra alterar o banco, mas não tinha a página com o formulário nem o botão na tabela pra clicar e editar.

A Falha de Segurança
Problema (XSS): O sistema pegava o nome do banco e jogava na tela sem limpar o texto.


Como foi resolvido
Mudei o nome das variáveis pra ficar tudo igual ($conn e $resultado).

Arrumei o caminho dos include usando ../infra/conexao.php.

Criei o arquivo public/editar.php com a tela pra mudar os dados do usuário.

Usei a função htmlspecialchars() pra mostrar o nome e e-mail sem rodar código malicioso.

Arrumei o excluir.php pra redirecionar de volta pro index.php e sumir com a tela branca.

Testes que eu fiz
Cadastrar: Coloquei nome e e-mail no formulário e salvou no banco.

Listar: Vi se os usuários tavam aparecendo certinho na tabela.

Editar: Cliquei em editar, mudei o nome e salvou a alteração.

Excluir: Cliquei em apagar, o usuário sumiu e voltou pra tela inicial.

Segurança: Tentei cadastrar um código de script no nome e ele apareceu como texto normal na tela, sem rodar nada.