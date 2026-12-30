<?php
$c = json_decode(file_get_contents(__DIR__.'/content.json'), true);
$e = fn($v) => htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
function rows($text, $n) {
  $out = [];
  foreach (preg_split('/\R/', trim($text)) as $line)
    if (trim($line) !== '') $out[] = array_pad(explode('|', $line, $n), $n, '');
  return $out;
}
$v = [];
foreach ($c as $k => $val) $v['{{'.$k.'}}'] = $e($val);
$v['{{whatsapp}}'] = preg_replace('/\D/', '', $c['whatsapp']);
$v['{{services}}'] = $v['{{options}}'] = $v['{{plans}}'] = $v['{{faq}}'] = '';
foreach (rows($c['services'], 2) as [$a, $b]) {
  $v['{{services}}'] .= "<article><h3>{$e($a)}</h3><p>{$e($b)}</p></article>";
  $v['{{options}}'] .= "<option>{$e($a)}</option>";
}
foreach (rows($c['plans'], 3) as [$a, $b, $p])
  $v['{{plans}}'] .= "<article><div><h3>{$e($a)}</h3><p>{$e($b)}</p></div><span class=\"price\">{$e($p)}</span><a class=\"btn ghost\" href=\"#contact\">Ask about this</a></article>";
foreach (rows($c['faq'], 2) as [$q, $a])
  $v['{{faq}}'] .= "<details><summary>{$e($q)}</summary><p>{$e($a)}</p></details>";
foreach (['mikhmon', 'needs', 'support'] as $k) {
  $v['{{'.$k.'}}'] = '';
  foreach (rows($c[$k], 2) as [$a, $b])
    $v['{{'.$k.'}}'] .= "<div><h3>{$e($a)}</h3><p>{$e($b)}</p></div>";
}
echo strtr(file_get_contents(__DIR__.'/template.html'), $v);
