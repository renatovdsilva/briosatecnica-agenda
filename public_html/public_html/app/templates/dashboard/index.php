<div class="topbar">
    <div>
        <h2 style="margin:0;">Dashboard</h2>
        <p style="margin:8px 0 0;">Bem-vindo, <?= e($user['name'] ?? '') ?>.</p>
    </div>
    <a class="btn" href="#">Nova marcação</a>
</div>

<div class="card">
    <h3 style="margin-top:0;">Projeto base criado</h3>
    <p>Esta é a fundação do sistema. No próximo passo podemos ligar a agenda visual, CRUD de compromissos e permissões por técnico.</p>
    <ul>
        <li>Autenticação básica</li>
        <li>Estrutura MVC simples</li>
        <li>Base de dados preparada</li>
        <li>Templates prontos para expandir</li>
    </ul>
</div>
