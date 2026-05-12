<?php 
use Core\View;
use Core\Session
?>
<section>
    <div class="section-header">
        <h1>Usuarios</h1>
        <?php if(Session::get('id')==1):?>
        <a href="/user/create" class="btn btn-primary">+ Nuevo usuario</a
        <?php endif;?>>
    </div>
    <?php if (empty($users)): ?>
        <p class="empty">No hay usuarios registrados.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                        <tr>
                            <td><?=View::e($u['id']) ?></td>
                            <td><?=View::e($u['username']) ?></td>
                            <td><?=View::e($u['name']) ?></td>
                        </tr>
                        <?php endforeach;?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
</section>