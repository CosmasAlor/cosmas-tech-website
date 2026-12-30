<?php
const PASSWORD = ''; // set a long password here; the editor stays locked while this is empty
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
$file = __DIR__.'/content.json';
$c = json_decode(file_get_contents($file), true);
$_SESSION['t'] ??= bin2hex(random_bytes(16));
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['t'], $_POST['t'] ?? '')) {
  if (isset($_POST['pw'])) {
    if (PASSWORD !== '' && hash_equals(PASSWORD, $_POST['pw'])) { session_regenerate_id(true); $_SESSION['in'] = true; }
    else { sleep(2); $msg = 'Wrong password'; }
  } elseif (!empty($_SESSION['in'])) {
    foreach ($c as $k => $old) if (is_string($_POST[$k] ?? null)) $c[$k] = $_POST[$k];
    $ok = file_put_contents($file, json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    $msg = $ok ? 'Saved' : 'Could not save. Make content.json writable.';
  }
}
$h = fn($v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?><!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit site</title>
<style>body{font:16px system-ui;max-width:700px;margin:auto;padding:20px}textarea,input,button{width:100%;box-sizing:border-box;padding:10px;margin:4px 0 16px;font:inherit}</style>
<h1>Edit your site</h1><p><?= $h($msg) ?></p>
<form method="post"><input type="hidden" name="t" value="<?= $h($_SESSION['t']) ?>">
<?php if (empty($_SESSION['in'])): ?>
<label>Password<input type="password" name="pw"></label><button>Log in</button>
<?php else: ?>
<p>Lists use one item per line, with parts separated by |</p>
<?php foreach ($c as $k => $val): ?>
<label><?= $h(ucfirst($k)) ?><textarea name="<?= $h($k) ?>" rows="<?= substr_count($val, "\n") + 2 ?>"><?= $h($val) ?></textarea></label>
<?php endforeach ?>
<button>Save changes</button><a href="index.php">View site</a>
<?php endif ?></form>
