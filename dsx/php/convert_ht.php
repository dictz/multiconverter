<?php 
function txtaht($dafnam, $txa, $wcnt, $grn) {
  $txa = str_replace('\\', '\\\\', $txa);
  $txa = str_replace(["\r","\t"], ['',' '], $txa);

  $txar = preg_split('/\n[ ]+(?=[^ \r\n])/', $txa, 2, PREG_SPLIT_NO_EMPTY);
  if($dafnam == 'dabkrs' || $dafnam == 'dabkrss') {
    if(count($txar) == 2) {
      $txar2 = preg_split('/\n/', $txar[1], 2, PREG_SPLIT_NO_EMPTY);
      $txa = str_replace("\n", '\\n', $txar[0])."\n".str_replace("\n", '\\n', $txar2[0])."\n".str_replace("\n", '\\n', $txar2[1]);
    } else {
      $txa = '@err'.$wcnt."\n".'_'."\n".str_replace("\n", '\\n', $txa);
    }
  } else if($dafnam == 'dabruks' || $dafnam == 'examples' || $grn == 'dsldict' || $grn == 'cdict') {
    if(count($txar) == 2) {
      $txa = str_replace("\n", '\\n', $txar[0])."\n".str_replace("\n", '\\n', $txar[1]);
    } else {
      $txa = '@err'.$wcnt."\n".str_replace("\n", '\\n', $txa);
    }
  }

  if($dafnam == 'dabkrss') {
    if(preg_match("/\n[\s]*_[\s]*\n/", $txa) == 1) {
      return '';
    }
  }

  $txa = str_replace('\'', '\\\'', $txa);
  $txa = str_replace("\n", '\',\'', $txa);
  $txa = str_replace('<', '＜', $txa);
  $txa = str_replace('>', '＞', $txa);
  $txa = preg_replace('/(?<=\[\/ref\])([\s\p{P}]*)(?=\[ref\])/u', '\\n$1', $txa);
  $txa = preg_replace('/(\[m[0-9]+\]|\[[cipu\*]\]|\[\/[cipu\*]\]|\[c [^\[\]\\\\]*\]|\[ref\]|\[\/ref\]|\[ex\]|\[\/ex\]|\[sub\]|\[\/sub\]|\[sup\]|\[\/sup\])/', ' ', $txa);
  $txa = preg_replace('/\\\\\\\\([\[\]])/', '$1', $txa);
  $txa = str_replace('[/m]', ' \\n ', $txa);

  $txa = preg_replace('/\[b\]([ ]*[IV]+[ ,])/', '\\n●$1', $txa);
  $txa = preg_replace('/\[b\]([ ]*[IV]+[ ]*)\[\/b\]/', '\\n●$1\\n', $txa);
  $txa = preg_replace('/\[b\]([^\[\]\n\/]+)\[\/b\]/', '[$1]', $txa);
  $txa = str_replace('[/b]', ' \\n ', $txa);
  while(preg_match('/\\\\n[ ]*\\\\n/', $txa) == 1) {
    $txa = preg_replace('/\\\\n[ ]*\\\\n/', '\\n', $txa);
  }
  $txa = preg_replace('/[ ]{2,}/', ' ', $txa);
  $txa = preg_replace('/[ ]*\\\\n[ ]*/', '\\n', $txa);
  $txa = preg_replace('/(\\\\n| )*\',\'(\\\\n| )*/', '\',\'', $txa);
  $txa = preg_replace('/(\\\\n| )*$/', '', $txa);
  $txa = preg_replace('/^(\\\\n| )*/', '', $txa);
  $txa = preg_replace('/([\(\[])[ ]+/', '$1', $txa);
  $txa = preg_replace('/[ ]+([\)\]])/', '$1', $txa);

  if($dafnam == 'examples') {
    if(preg_match('/(\\\\n\\\\n.*)(\\\\n)+/', $txa) == 1) {
      $txa = str_replace('\\n\\n', '\\n', $txa);
    }
  }
  $txa = str_replace('[br]', '\\n', $txa);
  return '\''.$txa.'\''."\n";
}

function convert_ht($fnamerd, $dafnam, $fnamewrt, $testfl, $grn = '') {
@unlink($fnamewrt);

if($dafnam == 'dabkrss') $fnamerd = str_replace('dabkrss', 'dabkrs', $fnamerd);
$wordcount = 0;
$wordcountall = 0;
$fp = @fopen($fnamerd, 'r');
if($fp === false) return 'err:'.$fnamerd;
$hwrite = fopen($fnamewrt, 'a');
$lbuf = '';
fgsit($fp, $dafnam);
while (true) {
  $buffer = fgets($fp);
  if($buffer == "\r\n" || $buffer == "\n" || $buffer === false) {
    if($buffer === false && $lbuf == '') break;
    $lbuf = trim($lbuf);
    if($lbuf == '') continue;
    ++$wordcountall;
    $tbu = txtaht($dafnam, $lbuf, $wordcountall, $grn);
    if($tbu == '') {
      $lbuf = '';
      continue;
    }
    fwrite($hwrite, $tbu);
    ++$wordcount;
    $lbuf = '';
    if($testfl) {
      if($wordcount >= $GLOBALS['tstnums']) break;
    }
  } else $lbuf .= $buffer;
}
fclose($hwrite);
fclose($fp);
return restfunc($dafnam, $wordcount, $wordcountall);
}

//----------------------------------------------------------------------------------
function jscr($filename, $dsxsource, $profdicarr, $cur_profile_dict, $grn) {
  $handle = fopen($filename, 'a');

  $arst3 = preg_split('/<script src="([^"\'\n<>]*)" type="text\/javascript"[^\n<>]*>[^\n<>]*<\/script>/', $dsxsource, -1, PREG_SPLIT_DELIM_CAPTURE);//PREG_SPLIT_NO_EMPTY
  $count = 0;
  foreach ($arst3 as $value3) {
    $val3 = '';
    if(preg_match('/^dsx\/[^<>"\'\n]*\.js$/',$value3)) {
      $arst39 = preg_replace('/^[^<>"\'\n]+\/([^\/<>"\'\n]+)\.js$/', '$1', $value3);
      $val3 = '<script id="'.$arst39.'_idscript" type="text/javascript">'.@file_get_contents($value3).'</script>';
      
    } else if(preg_match('/^dsx\/[^<>"\'\n]*\.txt$/',$value3)) {
      $arst39 = preg_replace('/^[^<>"\'\n]+\/([^\/<>"\'\n]+)\.txt$/', '$1', $value3);
      if(!isset($profdicarr[$arst39])) {$val3 = ''; continue;}
      $val39 = $arst39.'_ids_';
      $stdname = $value3;
      if($arst39 == $grn) $stdname = str_replace($arst39, $cur_profile_dict, $value3);
      $hread = fopen($stdname, 'r');
      if($hread === false) {echo 'err:'.$stdname; return 0;}

      $brfl = false;
      for($ii = 0; ; $ii++) {
        $tsbu = '';
        for($zi = 0; $zi < 15000; $zi++) {
          $tsbu0 = fgets($hread);
          if($tsbu0 === false) {$brfl = true; break;}
          else $tsbu .= '['.str_replace("\n", '', $tsbu0).'],';
        }
        if($tsbu != '') {
          $val3 = '<script type="text/javascript" id="'.$val39.$ii.'">'."\n".'\'use strict\';'."\n";
          if($GLOBALS['ht_compress'] == 0) {
            $val3 .= $arst39.'.push('.$tsbu.');'."\n".'dbloadpf();'."\n";
          } else {
            $val3 .= 'eval(pako.inflate(b64_d(\''.base64_encode(gzdeflate($arst39.'.push('.$tsbu.');dbloadpf();',$GLOBALS['ht_compress'])).'\'),{raw:true,to:\'string\'}));'."\n";
          }
          $val3 .= $val39.$ii.'.remove();'."\n".'</script>'."\n";
          $count = $count + fwrite($handle, $val3);
        }
        if($brfl === true) break;
      }
      fclose($hread);
      $val3 = '';
      
    } else if(preg_match('/^dsx\/[^<>"\'\n]*\.jsn$/',$value3)) {
      $val3 = '';
    } else {
      $val3 = $value3;
    }
    $count = $count + fwrite($handle, $val3);
  }
  fclose($handle);
  return $count;
}

//----------------------------------------------------------------------------------

function compile_ht($cur_profile_dict, $profdicarr, $dictitle, $dicdescr, $dadate, $grn = '') {
  $imfoln = '';
  $dsxlangcode = $GLOBALS['ht_langcode'];
  if($grn == '') {
    $imfoln = 'images_bkrs';
    $dsxlangcode = 'russian-RF';
  } else if($grn == 'cdict') {
    $imfoln = 'images_mdbg';
    $dsxlangcode = 'english-USA';
  } else if($grn == 'dsldict') {
    $imfoln = 'images_dsl';
  }

  $search  = array('@@var_dicid@@', '@@var_dicver@@', '@@var_dictitle@@', '@@var_dicdescr@@', '@@var_dicprof@@', '@@var_langc@@', '@@var_dicicon@@');
  $replace = array($cur_profile_dict, $dadate, $dictitle, $dicdescr, base64_encode(json_encode($profdicarr)), $dsxlangcode, base64_encode(file_get_contents('dsx/'.$imfoln.'/favicon.ico')));
  $dsxsource = str_replace($search, $replace, file_get_contents('dsx/dsx.html_'));

  $dsxsource3 = '';
  $arst1 = preg_split('/<link href="([^">]*)"[^>]*\/>/', $dsxsource, -1, PREG_SPLIT_DELIM_CAPTURE);//PREG_SPLIT_NO_EMPTY
  foreach ($arst1 as $value) {
    $val4 = '';
    if(preg_match('/^[^<>"\'\n]*\.css$/', $value)) {
      $val4 = '<style>'.repl64(file_get_contents($value)).'</style>';
    } else {
      $val4 = $value;
    }
    $dsxsource3 .= $val4;
  }
  $dsxsource = '';
  
  $htmldir = 'HTML';
  if(!is_dir($htmldir)) mkdir($htmldir);
  $ddir = $htmldir.'/'.str_replace('@', $cur_profile_dict, $GLOBALS['ht_catname']);
  if(is_dir($ddir)) rrmdir($ddir);
  mkdir($ddir);
  
  $filename = $ddir.'/'.$cur_profile_dict.'.html';
  jscr($filename, $dsxsource3, $profdicarr, $cur_profile_dict, $grn);

  $swsource = file_get_contents('dsx/js/serviceworker.js_');
  $search  = array('@@var_dicver@@', '@@dsx_dict_id@@', '@@dsx_dir@@');
  $replace = array($dadate, $cur_profile_dict, '/'.$ddir);
  file_put_contents($ddir.'/serviceworker.js', str_replace($search, $replace, $swsource));

  $search  = array('@@dsx_dict_id@@');
  $replace = array($cur_profile_dict);
  file_put_contents($ddir.'/pwa.json', str_replace($search, $replace, manif_gen()));

  if($GLOBALS['ht_readme'] != '') file_put_contents($ddir.'/README.txt', "\xEF\xBB\xBF".$GLOBALS['ht_readme']);

  zipc($ddir);
}

?>