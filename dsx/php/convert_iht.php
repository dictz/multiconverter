<?php 
function txta5($dafnam, $txa, $wcnt, $grn) {
  $txa = str_replace(["\r","\t"], ['',' '], $txa);
  $txar = preg_split('/\n[ ]+(?=[^ \r\n])/', $txa, 2, PREG_SPLIT_NO_EMPTY);
  if($dafnam == 'dabkrs' || $dafnam == 'dabkrss') {
    if(count($txar) == 2) {
      $txar2 = preg_split('/\n/', $txar[1], 2, PREG_SPLIT_NO_EMPTY);
      $txa = str_replace("\n", '\\n', $txar[0])."\n".str_replace("\n", '\\n', $txar2[0])."\n".str_replace("\n", '\\n', $txar2[1]);
    } else {
      $txa = '@err'.$wcnt."\n".'_'."\n".str_replace("\n", '\\n', $txa);
    }
    if($dafnam == 'dabkrss') {
      if(preg_match("/\n[\s]*_[\s]*\n/", $txa) == 1) return '';
    }
  } else if($dafnam == 'dabruks' || $dafnam == 'examples' || $grn == 'dsldict' || $grn == 'cdict') {
    if(count($txar) == 2) {
      $txa = str_replace("\n", '\\n', $txar[0])."\n".str_replace("\n", '\\n', $txar[1]);
    } else {
      $txa = '@err'.$wcnt."\n".str_replace("\n", '\\n', $txa);
    }
  }
  return $txa;
}

function ihtrep($txa) {
  $txa = str_replace('\\', '\\\\', $txa);
  return str_replace('\'', '\\\'', $txa);
}

function keytrim5($key) {
  $key = str_replace('\\n', "\n", $key);
  $key = preg_replace('/(?<=^|[^\\\\])\[[^\[\]]*?[^\\\\]\]/u', ' ', $key);
  $key = preg_replace('/[\s]+/', ' ', $key);
  if(mb_strlen($key) > 50) return trim(mb_substr($key, 0, 50)).'…';
  return trim($key);
}

function convert_iht($dadir, $dafnam, $profdicarr, $dictitle, $dicdescr, $dadate, $testfl, $grn = '') {
$iht_dir = 'iHTML';
if(!is_dir($iht_dir)) mkdir($iht_dir);
$ddir = $iht_dir.'/'.str_replace('@', $dafnam, $GLOBALS['iht_catname']);
if(is_dir($ddir)) rrmdir($ddir);
mkdir($ddir);

$wordcountall = 0;
$wordcount = 0;
$curoffset = 0;
$iterbuff = '';
$tarr = array();

$szaf = 0;
foreach ($profdicarr as $dakey => $val) {
  $fnamerd = $dadir;
  if($grn == '') {
    if($dakey == 'dabkrss') $fnamerd .= 'dabkrs_'.$dadate;
    else $fnamerd .= $dakey.'_'.$dadate;
  } else {
    $fnamerd .= $dakey;
  }
  $szaf += filesize($fnamerd);
}

$brsz1 = 58900;
$brsz2 = 1024 * 256;
$dictzipv = 1;
$brsz = 0;

if($szaf > 0 && $szaf <= (0xfff4/2) * $brsz1) {
  $dictzipv = 1;
  $brsz = $brsz1;
} else if($szaf > (0xfff4/2) * $brsz1 && $szaf <= (0xfff4/4) * $brsz2) {
  $dictzipv = 2;
  $brsz = $brsz2;
} else {
  return 'err: invalid file size';
}

$fzhead = "\x1f\x8b\x08\x04".pack('V',time())."\x02\x03";
$defcontext = deflate_init(ZLIB_ENCODING_GZIP, ['level' => 6]); 
$dsxxx = deflate_add($defcontext, "\x64\x73\x78", ZLIB_FULL_FLUSH);
$gzextrar = array();
$fnwrite = $ddir.'/~dz.tmp';
$fhwrite = fopen($fnwrite, 'a');

foreach ($profdicarr as $dakey => $val) {
  $fnamerd = $dadir;
  if($grn == '') {
    if($dakey == 'dabkrss') $fnamerd .= 'dabkrs_'.$dadate;
    else $fnamerd .= $dakey.'_'.$dadate;
  } else {
    $fnamerd .= $dakey;
  }
  $fp = @fopen($fnamerd, 'r');
  if(!$fp) return 'err:'.$fnamerd;
  $lbuf = '';
  $wordc = 1;
  fgsit($fp, $dakey);
  while (true) {
    $buffer = fgets($fp);
    if($buffer == "\r\n" || $buffer == "\n" || $buffer === false) {
      if($buffer === false && $lbuf == '') break;
      $lbuf = trim($lbuf);
      if($lbuf == '') continue;
      ++$wordcountall;
      $xtx = txta5($dakey, $lbuf, $wordcountall, $grn);
      if($xtx == '') {
        $lbuf = '';
        continue;
      }

      $ard = explode("\n", $xtx);
      $xtx = keytrim5($ard[0]);
      if($xtx == '') {
        $lbuf = '';
        continue;
      }

      if($dakey == 'dabkrs' || $dakey == 'dabkrss') {
        $ard[1] .= "\n".$ard[2];
      }
      $lbuf = trim(str_replace('\\n',"\n",$ard[0])."\n".sbmr(str_replace('\\n',"\n",$ard[1])))."\n"; //sbmr:convert_dsl.php
      $artlen = strlen($lbuf);
      $tarr[] = array($xtx, $curoffset, $curoffset + $artlen);
      if($dakey == 'examples') {
        $xtx = keytrim5($ard[1]);
        if($xtx != '') $tarr[] = array($xtx, $curoffset, $curoffset + $artlen);
      }
      $curoffset += $artlen;

      $iterbuff .= $lbuf;
      if(strlen($iterbuff) > $brsz) $gzextrar[] = fwrite($fhwrite, deflate_add($defcontext, iht_splice($iterbuff, $brsz), ZLIB_FULL_FLUSH));

      ++$wordcount;
      $lbuf = '';
      if($testfl) {
        if($wordc >= $GLOBALS['tstnums']) break;
        else ++$wordc;
      }
    } else $lbuf .= $buffer;
  }
  fclose($fp);
}
if(strlen($iterbuff) != 0) $gzextrar[] = fwrite($fhwrite, deflate_add($defcontext, $iterbuff, ZLIB_FULL_FLUSH));
$dsxxx = deflate_add($defcontext, '', ZLIB_FINISH);
fwrite($fhwrite, "\x03\x00\x00\x00\x00\x00".pack('V',$szaf));
fclose($fhwrite);
$ftmpsz = filesize($fnwrite);
if($dictzipv == 1) {
  $dzxlen = count($gzextrar) * 2 + 10;
  $fzhead .= pack('v',$dzxlen)."\x52\x41".pack('v',$dzxlen-4)."\x01\x00".pack('v',$brsz).pack('v',count($gzextrar));
  foreach ($gzextrar as $key => $val) $fzhead .= pack('v',$val);
} else if($dictzipv == 2) {
  $dzxlen = count($gzextrar) * 4 + 14;
  $fzhead .= pack('v',$dzxlen)."\x52\x41".pack('v',$dzxlen-4)."\x02\x00".pack('V',$brsz).pack('V',count($gzextrar));
  foreach ($gzextrar as $key => $val) $fzhead .= pack('V',$val);
}
unset($gzextrar);
uasort($tarr, 'ucmp');

$imfoln = 'images_bkrs';
if($grn == 'cdict') $imfoln = 'images_mdbg';
else if($grn == 'dsldict') $imfoln = 'images_dsl';
$idsxsrc = explode('@@hl_mode@@', str_replace(['@@idsx_favicon@@','/*@@pako_inflate@@*/'], [base64_encode(file_get_contents('dsx/'.$imfoln.'/favicon.ico')),file_get_contents('dsx/js/pako_inflate.min.js')], file_get_contents('dsx/idsx.html_')));
$idsxsrc[0] .= '
<script type="text/javascript" id="hl_id">
  \'use strict\';
  dictitle = b64d_u(\''.base64_encode($dictitle).'\');
  dicdescr = b64d_u(\''.base64_encode($dicdescr).'\');
  kdl = '.strval(count($tarr)).';
  ssdz = '.strval(strlen($fzhead) + $ftmpsz).';
  filearr = new Uint8Array(ssdz);
  hl_id.remove();
</script>
';

$fnhtml = $ddir.'/'.$dafnam.'.html';
$hhtmlwrite = fopen($fnhtml, 'a');
fwrite($hhtmlwrite, $idsxsrc[0]);
$ii = 0;
$arcb = '';
$arcc = 0;
foreach ($tarr as $key => $val) {
  if($arcc > 15000) {
    ihtfgs($hhtmlwrite, $arcb, $ii);
    $arcb = '';
    $arcc = 0;
  }
  $arcb .= '[\''.ihtrep($val[0]).'\','.strval($val[1]).','.strval($val[2]).'],';
  ++$arcc;
}
if($arcc > 0) {
  ihtfgs($hhtmlwrite, $arcb, $ii);
  $arcb = '';
}
unset($tarr);

ihtfgs2($hhtmlwrite, $fzhead, $ii);
$fhread = fopen($fnwrite, 'r');
$brsz = 256 * 1024;
for( ; ; ) {
  if($ftmpsz > $brsz) {
    ihtfgs2($hhtmlwrite, fread($fhread, $brsz), $ii);
    $ftmpsz -= $brsz;
  } else if($ftmpsz == 0) {
    break;
  } else {
    ihtfgs2($hhtmlwrite, fread($fhread, $ftmpsz), $ii);
    break;
  }
}
fclose($fhread);
unlink($fnwrite);

fwrite($hhtmlwrite, $idsxsrc[1]);
fclose($hhtmlwrite);

$swsource = file_get_contents('dsx/js/serviceworker.js_');
$search  = array('@@var_dicver@@', '@@dsx_dict_id@@', '@@dsx_dir@@');
$replace = array($dadate, $dafnam, '/'.$ddir);
file_put_contents($ddir.'/serviceworker.js', str_replace($search, $replace, $swsource));
$search  = array('@@dsx_dict_id@@');
$replace = array($dafnam);
file_put_contents($ddir.'/pwa.json', str_replace($search, $replace, manif_gen()));
if($GLOBALS['iht_readme'] != '') file_put_contents($ddir.'/README.txt', "\xEF\xBB\xBF".$GLOBALS['iht_readme']);
zipc($ddir);
return restfunc($dafnam, $wordcount, $wordcountall);
}

function ihtfgs($hhtmlwrite, $txa, &$ii) {
fwrite($hhtmlwrite, '<script type="text/javascript" id="hl'.strval($ii).'_id">\'use strict\';
  eval(pako.inflate(b64d(\''.base64_encode(gzdeflate('keydict.push('.$txa.');outpcnt((keydict.length*40/kdl).toFixed(1),\'⏳\');',6)).'\'),{raw:true,to:\'string\'}));
  hl'.strval($ii).'_id.remove();
</script>'."\n");
++$ii;
}

function ihtfgs2($hhtmlwrite, $chunk, &$ii) {
fwrite($hhtmlwrite, '<script type="text/javascript" id="hl'.strval($ii).'_id">\'use strict\';
  itb=b64d(\''.base64_encode($chunk).'\');
  filearr.set(itb,dzof);dzof+=itb.length;
  outpcnt((40+dzof*40/ssdz).toFixed(1),\'⏳\');
  hl'.strval($ii).'_id.remove();
</script>'."\n");
++$ii;
}

function iht_splice(&$ssd, $xxd) {
  $as = substr($ssd, 0, $xxd);
  $ssd = substr($ssd, $xxd);
  return $as;
}
?>