<?php
function adsl_awp($houtp, $rdata, $zeby, $ls = '') {
  return preg_replace_callback('/.+(?=\x0a'.$zeby.$ls.')/s', function($matches) use ($houtp, $zeby, $ls) {
    if($zeby != '') $txa = @iconv('UTF-16LE', 'UTF-8//IGNORE', $matches[0]);
    else $txa = $matches[0];
    $txa = str_replace(["\r","\t"], ['',' '], $txa);
    $txa = preg_replace_callback('/[\n]+[^ ].*?(?=\n[^ ]'.$ls.')/s', function($matches) use ($houtp) {
      $txa = preg_replace('/\[[\/]?(!trs|com|trn|\*|lang[^\[\]\\\\]*)\]/', ' ', $matches[0]);
      $txa = preg_replace('/\[url\]([^\[\]]*)\[\/url\]/', '$1', $txa);
      $txa = preg_replace('/\[s\][^\[\]]*\[\/s\]/', ' ', $txa);
      $txa = preg_replace('/\[\'\]([^\[\]]*)\[\/\'\]/', "$1\xcc\x81", $txa);
      $txa = preg_replace('/\[m[0-9]?\]\[\/m\]/', '', $txa);
      $txa = preg_replace('/\[\/m\][ ]*\n/', '[/m]', $txa);
      $txa = preg_replace('/\n[ ]+\n/', "\n\n", $txa);
      $txa = preg_replace('/[\n]{2,}/', "\n", $txa);
      $txa = preg_replace('/[ ]{2,}/', ' ', $txa);
      $txa = trim($txa);
      if($txa == '') return '';
      fwrite($houtp, "\n\n".$txa);
      return '';
    }, $txa);
    if($zeby != '') return @iconv('UTF-8', 'UTF-16LE//IGNORE', $txa);
    else return $txa;
  }, $rdata);
}

function adapter_dsl($fninpar, $fnoutp) {
  $flinp = true;
  foreach ($fninpar as $fninp) $flinp = $flinp && is_rf($fninp);
  if(!$flinp && !is_rf($fnoutp)) return false;
  if(is_rf($fnoutp)) return true;

  $GLOBALS['adapteraf'] = true;

  $houtp = fopen($fnoutp, 'a');
  fwrite($houtp, " ");
  foreach ($fninpar as $fninp) {
    $finpsz = filesize($fninp);
    $hinprd = fopen($fninp, 'r');

    $zeby = '';
    $xsg = fread($hinprd, 2);
    if($xsg == "\xFF\xFE") {
      $zeby = '\\x00';
      $finpsz = $finpsz - 2;
    } else {
      $zeby = '';
      rewind($hinprd);
      $xsg = fread($hinprd, 3);
      if($xsg != "\xEF\xBB\xBF") {
        rewind($hinprd);
      } else $finpsz = $finpsz - 3;
    }

    $frwlen = 102400;
    if($finpsz < $frwlen) $frwlen = $finpsz;

    $xpd = preg_replace('/^\x23'.$zeby.'.+?(?=\x0a'.$zeby.'[^\x23])/s', '', fread($hinprd, $frwlen));
    $finpsz -= $frwlen;

    for( ; ; ) {
      if($finpsz > $frwlen) {
        $xpd = adsl_awp($houtp, $xpd.fread($hinprd, $frwlen), $zeby);
        $finpsz -= $frwlen;
      } else if($finpsz == 0) {
        adsl_awp($houtp, $xpd, $zeby, '|$');
        break;
      } else {
        adsl_awp($houtp, $xpd.fread($hinprd, $finpsz), $zeby, '|$');
        break;
      }
    }
    fclose($hinprd);
  }
  fclose($houtp);
  return true;
}

?>