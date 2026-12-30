<?php
date_default_timezone_set('Europe/Moscow'); // при необходимости замените на свой пояс

// --- Разбор параметров ---
$type = null;     // тип вёрстки: null, TABLE или DIV
if (isset($_GET['html_type']) && ($_GET['html_type'] === 'TABLE' || $_GET['html_type'] === 'DIV')) {
    $type = $_GET['html_type'];
}

$content = null;  // null - вся таблица, иначе число от 2 до 9
if (isset($_GET['content']) && in_array($_GET['content'], array('2','3','4','5','6','7','8','9'), true)) {
    $content = (int)$_GET['content'];
}

// Формирует адрес ссылки меню из двух параметров (null не добавляется)
function makeLink($type, $content)
{
    $params = array();
    if ($type !== null)    $params['html_type'] = $type;
    if ($content !== null) $params['content'] = $content;
    return $params ? '?' . htmlspecialchars(http_build_query($params)) : 'index.php';
}

// Выводит один пункт меню
function outMenuItem($href, $text, $selected)
{
    echo '<a href="' . $href . '"' . ($selected ? ' class="selected"' : '') . '>' . $text . '</a>';
}

// Возвращает число в виде ссылки, если это цифра
function outNumAsLink($x)
{
    if ($x <= 9) {
        return '<a href="?content=' . $x . '">' . $x . '</a>'; // тип вёрстки сбрасывается
    }
    return (string)$x;
}

// Возвращает один пример, например 2×3=6
function outExample($n, $i)
{
    return outNumAsLink($n) . '×' . outNumAsLink($i) . '=' . outNumAsLink($n * $i);
}

// Выводит столбец таблицы умножения на $n (для блочной вёрстки)
function outRow($n)
{
    for ($i = 2; $i <= 9; $i++) {
        echo outExample($n, $i) . '<br>';
    }
}

// Табличная вёрстка: каждый пример в своей ячейке
function outTableForm($content)
{
    $from = $content === null ? 2 : $content;
    $to   = $content === null ? 9 : $content;
    echo '<table class="tt">';
    for ($i = 2; $i <= 9; $i++) {          // строки
        echo '<tr>';
        for ($n = $from; $n <= $to; $n++) { // столбцы
            echo '<td>' . outExample($n, $i) . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}

// Блочная вёрстка
function outDivForm($content)
{
    $from = $content === null ? 2 : $content;
    $to   = $content === null ? 9 : $content;
    echo '<div class="tt">';
    for ($n = $from; $n <= $to; $n++) {
        echo '<div class="cell"><div class="col">';
        outRow($n);
        echo '</div></div>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        header, footer { background: #1e3a5f; color: #fff; padding: 12px 20px; }
        header a { display: inline-block; color: #fff; text-decoration: none; padding: 8px 16px; margin-right: 8px; border-radius: 4px; }
        .page { display: flex; flex: 1; }
        nav { width: 200px; flex-shrink: 0; background: #eef2f7; padding: 12px; }
        nav a { display: block; color: #1e3a5f; text-decoration: none; padding: 8px 12px; border-radius: 4px; }
        header a:hover { background: #35597f; }
        nav a:hover { background: #d5deea; }
        header a.selected { background: #ffd54f; color: #000; font-weight: bold; }
        nav a.selected { background: #1e3a5f; color: #fff; font-weight: bold; }
        main { flex: 1; min-width: 0; padding: 16px; overflow-x: auto; }

        /* табличная вёрстка: таблица с ячейками */
        table.tt { border-collapse: collapse; }
        table.tt td { border: 1px solid #000; padding: 8px 10px; text-align: center; white-space: nowrap; }

        /* блочная вёрстка: отдельные блоки */
        div.tt { display: flex; flex-wrap: wrap; gap: 16px; }
        .col { width: 100px; padding: 8px 6px; line-height: 1.7; white-space: nowrap; text-align: center;
               background: #fff3cd; border: 2px solid #e08e00; border-radius: 16px; }
        table.tt a { color: #0b57d0; }
        .col a { color: #0b57d0; }
        .single .col { width: 220px; font-size: 28px; }
        .single table.tt td { width: 220px; font-size: 28px; }
    </style>
</head>
<body>
<header>
<?php
outMenuItem(makeLink('TABLE', $content), 'Табличная верстка', $type === 'TABLE');
outMenuItem(makeLink('DIV', $content), 'Блочная верстка', $type === 'DIV');
?>
</header>

<div class="page">
    <nav>
    <?php
    outMenuItem(makeLink($type, null), 'Всё', $content === null);
    for ($i = 2; $i <= 9; $i++) {
        outMenuItem(makeLink($type, $i), $i, $content === $i);
    }
    ?>
    </nav>

    <main class="<?php echo $content === null ? 'full' : 'single'; ?>">
    <?php
    if ($type === 'DIV') {
        outDivForm($content);
    } else {
        outTableForm($content); // по умолчанию - табличная
    }
    ?>
    </main>
</div>

<footer>
<?php
$s = $type === 'DIV' ? 'Блочная верстка. ' : 'Табличная верстка. ';
$s .= $content === null ? 'Таблица умножения полностью. ' : 'Столбец таблицы умножения на ' . $content . '. ';
echo $s . date('d.m.Y H:i:s');
?>
</footer>
</body>
</html>