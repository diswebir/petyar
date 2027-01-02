<?php /** @var int $status */ /** @var string $message */ ?>
<div class="card error-card">
  <div class="error-code"><?= fa_digits($status) ?></div>
  <p><?= e($message) ?></p>
  <a class="btn btn-primary" href="/">بازگشت به سامانه</a>
</div>
