
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Vibe - Rede Social</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="marca">
            <img src="logo.png" alt="Logo Color Vibe">
            <h1>Color Vibe</h1>
        </div>

        <nav>
            <a href="#inicio">Início</a>
            <a href="#sobre">Sobre</a>
            <a href="#publicacoes">Publicações</a>
            <a href="#cadastro">Contato</a>
        </nav>
    </header>

    <section class="bemvindo" id="inicio">
        <h2>Sua vibe, suas cores, suas conexões.</h2>
        <p>Um espaço para compartilhar ideias, cores, momentos e conhecer pessoas.</p>
        <a href="#cadastro"><button type="button">Faça parte</button></a>
    </section>

    <main>
        <section id="sobre">
            <h2>Sobre a Color Vibe</h2>
            <div class="publicacao">
                <h3>Nossa história</h3>
                <p>A Color Vibe nasceu com a ideia de aproximar pessoas por meio da comunicação.
                Aqui, cada pessoa pode compartilhar pensamentos, novidades, fotos e experiências
                em um ambiente colorido, simples, leve e acolhedor.</p>
                <p>Nosso objetivo é espalhar criatividade, aproximar pessoas e dar espaço para que todos possam
                mostrar sua personalidade e interagir.</p>
            </div>
        </section>

        <section id="publicacoes">
            <h2>O que está acontecendo?</h2>

            <div class="publicacao">
                <h3>Bem-vindo à comunidade!</h3>
                <p>Este é um lugar para conhecer pessoas novas e trocar ideias. Que tal começar
                fazendo sua primeira publicação?</p>
                <span>#BoasVindas</span>
            </div>

            <div class="publicacao">
                <h3>Compartilhe seu momento</h3>
                <p>Uma conversa, uma ideia ou uma novidade: qualquer momento pode virar uma
                boa conexão.</p>
                <span>#Compartilhe</span>
            </div>
        </section>

        <section id="cadastro">
            <h2>Entre em contato</h2>
            <div class="publicacao">
                <p>Preencha os campos abaixo para enviar uma mensagem para a Color Vibe.</p>

                <?php if ($enviado) { ?>
                    <p class="mensagem-sucesso">Mensagem enviada com sucesso!</p>
                <?php } ?>

                <?php if ($erro) { ?>
                    <p class="mensagem-erro">Não foi possível enviar. Confira os campos e tente novamente.</p>
                <?php } ?>

                <form action="salvar.php" method="POST">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" rows="5" placeholder="Escreva sua mensagem" required></textarea>

                    <button type="submit">Enviar mensagem</button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <p>Color Vibe - Compartilhe cores, ideias e momentos.</p>
    </footer>

</body>
</html>
