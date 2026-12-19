<?php 
function rrmdir($src) {
  $dir = opendir($src);
  if($dir === false) return false;
  while(false !== ( $file = readdir($dir)) ) {
    if(( $file != '.' ) && ( $file != '..' )) {
      $full = $src . '/' . $file;
      if( is_dir($full) ) {
        rrmdir($full);
      } else {
        @unlink($full);
      }
    }
  }
  closedir($dir);
  @rmdir($src);
}

//----------------------------------------------------------------------------------

function repl64($str) {
  $arst2 = preg_split('/url\(\'([^\'\(\)\n"]*)\'\)/', $str, -1, PREG_SPLIT_DELIM_CAPTURE);//PREG_SPLIT_NO_EMPTY
  $val2 = '';
  foreach ($arst2 as $value2) {
    if(preg_match('/^dsx\/fonts\/[^\{\}"\'\n]*\.ttf$/',$value2)) {
      $val2 = $val2.'url(data:font/truetype;charset=utf-8;base64,'.base64_encode(file_get_contents($value2)).')';
    } else if(preg_match('/^dsx\/fonts\/[^\{\}"\'\n]*\.otf$/',$value2)) {
      $val2 = $val2.'url(data:font/opentype;charset=utf-8;base64,'.base64_encode(file_get_contents($value2)).')';
    } else {
      $val2 = $val2.$value2;
    }
  }
  return $val2;
}

function jscr($filename, $dsxsource, $profdicarr, $cur_profile_dict, $grn) {
  $handle = fopen($filename, 'a');

  $arst3 = preg_split('/<script src="([^"\'\n<>]*)" type="text\/javascript"[^\n<>]*>[^\n<>]*<\/script>/', $dsxsource, -1, PREG_SPLIT_DELIM_CAPTURE);//PREG_SPLIT_NO_EMPTY
  $count = 0;
  foreach ($arst3 as $value3) {
    $val3 = '';
    if(preg_match('/^dsx\/[^<>"\'\n]*\.js$/',$value3)) {
      $arst39 = preg_replace('/^[^<>"\'\n]+\/([^\/<>"\'\n]+)\.js$/', '$1', $value3);
      $val3 = '<script id="'.$arst39.'_idscript" type="text/javascript">'.file_get_contents($value3).'</script>';
      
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
  $search  = array('@@var_dicid@@', '@@var_dicver@@', '@@var_dictitle@@', '@@var_dicdescr@@', '@@var_dicprof@@', '@@var_langc@@', '@@var_dicicon@@');
  $replace = array($cur_profile_dict, $dadate, $dictitle, $dicdescr, base64_encode(json_encode($profdicarr)), $GLOBALS['ht_langcode'], base64_encode(file_get_contents('dsx/images_mdbg/favicon.ico')));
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

  $filename = '.HTML/'.$cur_profile_dict.'.html';
  jscr($filename, $dsxsource3, $profdicarr, $cur_profile_dict, $grn);
}
?>