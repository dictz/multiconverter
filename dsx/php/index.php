<?php 
set_time_limit(600);
ini_set('memory_limit', '2048M');
mb_internal_encoding('UTF-8');

//================================================
  $ht_compress = 6;
  $ht_langcode = 'russian-RF';
//================================================

include 'dsx/php/compile_ht.php';

$htmldir = '.HTML';
if(is_dir($htmldir)) rrmdir($htmldir);
mkdir($htmldir);
$htdate = '261212';

compile_ht('chineseidioms_daldic_bible', array('chineseidioms'=>'','daldic'=>'','bible'=>''), 'Китайские идиомы,<br>Словарь Даля, Библия', '<a target="_blank" href="https://max.ru/channel_dictz">FreeDict</a>', $htdate);
compile_ht('enruapresyan_ruensmirnitsky_enruc_ruenc_cdict_chineseidioms', array('enruapresyan'=>'','ruensmirnitsky'=>'','enruc'=>'','ruenc'=>'','cdict'=>'','chineseidioms'=>''), 'Рус•Анг словарь, CC-CEDICT, Китайские идиомы', '-', $htdate);
compile_ht('daldic_efremova_ushakov_bible', array('daldic'=>'','efremova'=>'','ushakov'=>'','bible'=>''), 'Русские толковые словари, Библия', '-', $htdate);

echo $htdate;
?>