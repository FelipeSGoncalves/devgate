<main class="container-serverList">
    <div class="titulo">
        <h1> Configuração de E-mail </h1>
        <?php if ($this->data['smtpEnv']) : ?>
            <p>O servidor e o remetente vêm das linhas SMTP_ do arquivo .env. Aqui você edita só o título e o nome do remetente.</p>
        <?php else : ?>
            <p>Estes dados são usados para enviar os e-mails do site.</p>
        <?php endif; ?>
        <?php
        if (isset($_SESSION['msg'])) {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }
        ?>
    </div>

    <div class="list-email">
        <?php foreach ($this->data['listEmails'] as $server) :
            $id = (int) $server['idEmail'];

            // Depois de um erro, mostra de volta o que foi digitado
            $form = $this->data['form'] ?? [];
            $valores = (int) ($form['idEmail'] ?? 0) === $id ? array_merge($server, $form) : $server;

            // Registros antigos guardam o nome da constante do PHPMailer no lugar do valor dela
            $ssl = $valores['smtpsecure'] === 'ssl' || $valores['smtpsecure'] === 'PHPMailer::ENCRYPTION_SMTPS';
        ?>
            <form class="line-email form-email" method="POST" action="<?= URLADM ?>edit-email-info/index">
                <?= \Core\Csrf::field() ?>
                <input type="hidden" name="idEmail" value="<?= $id ?>">

                <h2 class="title"><?= e($server['title']) ?></h2>

                <label>Título
                    <input type="text" name="title" value="<?= e($valores['title']) ?>" maxlength="220" required>
                </label>
                <label>Nome do remetente
                    <input type="text" name="name" value="<?= e($valores['name']) ?>" maxlength="220" required>
                </label>

                <?php if (!$this->data['smtpEnv']) : ?>
                    <label>E-mail do remetente
                        <input type="email" name="email" value="<?= e($valores['email']) ?>" maxlength="220" required>
                    </label>
                    <label>Servidor (host)
                        <input type="text" name="host" value="<?= e($valores['host']) ?>" maxlength="220" required>
                    </label>
                    <label>Porta
                        <input type="number" name="port" value="<?= e($valores['port']) ?>" min="1" max="65535" required>
                    </label>
                    <label>Segurança
                        <select name="smtpsecure">
                            <option value="tls" <?= $ssl ? '' : 'selected' ?>>STARTTLS (porta 587)</option>
                            <option value="ssl" <?= $ssl ? 'selected' : '' ?>>SSL/TLS (porta 465)</option>
                        </select>
                    </label>
                    <label>Usuário
                        <input type="text" name="username" value="<?= e($valores['username']) ?>" maxlength="220" autocomplete="off" required>
                    </label>
                    <label>Senha
                        <input type="password" name="password" maxlength="45" autocomplete="new-password" placeholder="<?= $server['tem_senha'] ? 'Em branco, mantém a atual' : '' ?>" <?= $server['tem_senha'] ? '' : 'required' ?>>
                    </label>
                <?php endif; ?>

                <button type="submit" name="EditEmail" value="Salvar">Salvar</button>
            </form>
        <?php endforeach; ?>
    </div>
</main>
