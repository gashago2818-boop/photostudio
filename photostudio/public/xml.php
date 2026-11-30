<?php
require dirname(__DIR__).'/includes/init.php';
$title = 'Учебное XML-расписание клуба';
$root = dirname(__DIR__).'/resources/';
libxml_use_internal_errors(true);
$xml = new DOMDocument();
$xsl = new DOMDocument();
$table = false;
if (is_readable($root.'schedule.xml') && is_readable($root.'schedule.xsd') && is_readable($root.'schedule.xsl')
    && $xml->load($root.'schedule.xml',LIBXML_NONET) && !$xml->doctype && $xml->schemaValidate($root.'schedule.xsd')
    && $xsl->load($root.'schedule.xsl',LIBXML_NONET)) {
    $processor = new XSLTProcessor();
    if ($processor->importStylesheet($xsl)) $table = $processor->transformToXML($xml);
}
if ($table === false) http_response_code(503);
include dirname(__DIR__).'/includes/header.php';
?>
<section class="wrap block"><h1>Учебное XML-расписание</h1><p>Образец недельного расписания. Для записи откройте <a href="schedule.php">актуальные занятия</a>.</p>
<?php if ($table === false): ?><p role="alert">Не удалось загрузить или преобразовать расписание.</p>
<?php elseif (!$xml->getElementsByTagName('lesson')->length): ?><p>Расписание пусто.</p>
<?php else: ?><h2>Таблица XSLT</h2><div class="table-responsive"><?= $table ?></div><h2>Список PHP</h2><ul>
<?php foreach ($xml->getElementsByTagName('lesson') as $lesson): ?><li><?= h(implode(' · ',array_map(fn($field)=>$lesson->getElementsByTagName($field)->item(0)->textContent,['section','day','time','hall']))) ?></li><?php endforeach; ?></ul><?php endif; ?></section>
<?php include dirname(__DIR__).'/includes/footer.php'; ?>
