<div style="max-width:420px;margin:80px auto;">
    <div class="card">
        <h2 style="margin-top:0;">Entrar</h2>
        <p>Acesso inicial à agenda partilhada.</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/login">
            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
            <label>
                Email
                <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            </label>
            <label>
                Palavra-passe
                <input type="password" name="password" required>
            </label>
            <button class="btn" type="submit">Entrar</button>
        </form>
    </div>
</div>
