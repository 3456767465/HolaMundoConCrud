<?php /** @var array $mensaje */ ?>
<?php $base = rtrim(BASE_URL ?? '', '/'); ?>

<article class="card wide">
  <?php if (!empty($mensaje['imagen'])): ?>
    <img src="<?= htmlspecialchars($mensaje['imagen']) ?>" alt="Imagen" class="banner"/>
  <?php endif; ?>

  <h2><?= htmlspecialchars($mensaje['titulo']) ?></h2>
  <p><?= nl2br(htmlspecialchars($mensaje['descripcion'])) ?></p>
  <p class="muted">
    Fecha: <?= htmlspecialchars($mensaje['fecha']) ?>
    <?php if (!empty($mensaje['created_at'])): ?> 
      • Creado: <?= htmlspecialchars($mensaje['created_at']) ?>
    <?php endif; ?>
  </p>

  <form method="post" action="<?= $base ?>/mensajes/delete" onsubmit="return confirm('¿Eliminar este mensaje?');">
    <input type="hidden" name="id" value="<?= (int)($mensaje['id'] ?? $mensaje['id_mensajes'] ?? 0) ?>"/>
    <a class="btn" href="<?= $base ?>/mensajes/edit?id=<?= (int)($mensaje['id'] ?? $mensaje['id_mensajes'] ?? 0) ?>">Editar</a>
    <button type="submit" class="btn danger">Eliminar</button>
    <a class="btn secondary" href="<?= $base ?>/mensajes">Volver</a>
  </form>
</article>