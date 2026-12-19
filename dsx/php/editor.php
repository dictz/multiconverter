<?php
if($_SERVER["REQUEST_METHOD"] != 'POST') {

?><!DOCTYPE html>
<html dir="ltr">
<head>
  <title id="title_id">Editor</title>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0"/>
  <meta name="HandheldFriendly" content="True"/>
  <meta name="theme-color" content="#777"/>
<script type="text/javascript">
function b64encUTF8t(str){return btoa(encodeURIComponent(str).replace(/%([0-9A-F]{2})/g, function toSolidBytes(math, p1) {return String.fromCharCode('0x' + p1);}));} 
function b64decUTF8t(str){return decodeURIComponent(atob(str).split('').map(function(c) { return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);}).join(''));} 
function getrnd(min_rnd, max_rnd){return Math.floor(Math.random()*(max_rnd - min_rnd + 1)) + min_rnd;}
function fi(idelem){return document.getElementById(idelem);}
function toucode(par){par=par.replace(/./gus,function(match){return '\\u{'+(match.codePointAt(0)).toString(16)+'}';});return par;}
function a(txt){alert(txt);}
function blen(str){return +(new Blob([str]).size);}

var respObject = {};
function usstriev(codet) {
  'use strict';
  try{
    respObject = JSON.parse(codet);
    return true;
  }catch(er){
    return false;
  }
}
//http://localhost/ix.php' http://0.0.0.0:8080/ix.php'
function formUpload(myphpcode, formname, respfunc, urlik = new URL('editor.php', window.location)) {
  var formDat = new FormData(formname);
  formDat.append('myphpcode', document.getElementById(myphpcode).innerHTML);
  var xhr = new XMLHttpRequest();
  //xhr.withCredentials = true;
  xhr.open('POST', urlik);
  xhr.send(formDat);
  xhr.onload = function() {
    if (xhr.status != 200) {
      alert(xhr.status+'\n'+xhr.statusText);
    } else {
      if(usstriev(xhr.response)) {
        eval(document.getElementById(respfunc).innerHTML);
      } else {
        a(xhr.response);
      }
    }
  };
  xhr.onerror = function() {
    alert('Запрос не удался');
  };
  return 0;
}

function arrtester(arnam) {
 'use strict';
 let larnam;
 let larnam0;
 try{
  eval('larnam = ' + arnam + '.length; larnam0 = ' + arnam + '[0].length;');
  if(confirm('Массив "'+arnam+'" доступен.\n'+arnam+'([0]).length = '+larnam+'('+larnam0+')\nОсмотреть ?')) {
   function arview() {
     let dw = prompt('0 - '+(+larnam-1)+' (random)', getrnd(0,(+larnam-1)));
     if(dw === null) return true;
     dw = Number(dw);
     if(dw >= larnam) {
       a(dw + ' недопустимое значение !');
       arview();
       return true;
     }
       let ce = '(OK - продолжить осмотр) '+dw+':\n';
       for(let i=0; i<larnam0; i++) {
         ce += i + ') ' + eval(arnam+'[dw][i];') + '\n';
       }
       if(confirm(ce)) {
         arview();
         return true;
       }
   }
   arview();
  }
 }catch(er){
  a(er);
 }
 return true;
}
</script>

  <script src="translation_c.jsn" type="text/javascript"></script>
  <script src="word_c.jsn" type="text/javascript"></script>
  <script src="en_ru_c.jsn" type="text/javascript"></script>
  <script src="dictionary_definitions.jsn" type="text/javascript"></script>
  <script src="dictionary_words.jsn" type="text/javascript"></script>
  <script src="dsx/db/collection_c.jsn" type="text/javascript"></script>

  <script type="text/javascript">
function zz(d) {
 if(d.includes('`')) {a(d);}
 return d;
}

function zzdd(pp) {
  pp = String(pp);
  pp = pp.trim();
  pp = pp.replace(/\\/g, '\\\\');
  pp = pp.replace(/'/g, '\\\'');
  pp = pp.replace(/\t/g, '');
  pp = pp.replace(/\n/g, '\\n');
  pp = pp.replace(/\r/g, '');
  pp = pp.replace(/   /g, ' ');
  pp = pp.replace(/  /g, ' ');
  pp = pp.replace(/`/g, '\\`');
  return pp;
}



var oa = []; var oa2 = [];
var ob = {}; var ob2 = {};
var dw = 0; var dw2 = 0;
var ce = ''; var ce2 = '';

var ooo = false;
//========================================================
//setInterval(function(){navigator.vibrate(300);},300000);
//========================================================
function testconnect() {
  hpcolor(false);
  formUpload('test_connect_php',document.forms.formbox_test_connect,'test_connect_js');
}
function hpcolor(vtr) {
  if(vtr) {
    headpanel.classList.add('testhp');
    headpanel_div.classList.add('testhp1');
    fi('selbox_id')[0].innerHTML='.';
    formUpload('php1',document.forms.formbox,'cb1');
  } else {
    headpanel.classList.remove('testhp');
    headpanel_div.classList.remove('testhp1');
  }
}
//========================================================
function mfunc(t){
if(t=='b64enc'){
  fi('codebox').value=b64encUTF8t(fi('codebox').value);
}else if(t=='b64dec'){
  fi('codebox').value=b64decUTF8t(fi('codebox').value);
}else if(t=='zap'){
  formUpload('zap',document.forms.formbox,'zap_cb');
}else if(t=='COMPILE'){
  var prt = prompt('Enter name (example.html) :', 'bkrs_bruks.html');
  if(prt != null) {
    saveas.value = prt;
    formUpload(t, document.forms.formbox, 'wap_cb');
  }
}else if(t.includes('wap')){
  formUpload(t, document.forms.formbox, 'wap_cb');
}else if(t=='dat1'){
  'use strict';
  ce = 'var dat1 = {\n';
  respObject.selbox = respObject.selbox.replace(/\n([0-9a-f]{4,5})(;.+?)(?=\n[0-9a-f]{4,5};)/gis, function(match, p1, p2) {
    ++dw;
    p2 = p2.replace(/\\/g, '\\\\');
    p2 = p2.replace(/'/g, '\\\'');
    ce += '\'' + p1 + '\':\'' + p2 + '\',\n';
    return '';
  });
  a(dw);
  codebox.style.display = 'none';
  codebox.value = ce + '};\n';
}else if(t=='dat2'){
  'use strict';
  ce = 'var dat2 = {\n';
  respObject.selbox = respObject.selbox.replace(/\n([0-9a-f]{4,5})\t(.+?)(?=\n[0-9a-f]{4,5}\t)/guis, function(match, p1, p2) {
    ++dw;
    p2 = zzdd(p2);
    if(p1 in dat1) {
      ce += '\'' + p1 + '\':[\'' + dat1[p1] + '\',\'' + p2 + '\'],\n';
    } else {
      ce += '\'' + p1 + '\':[\'\',\'' + p2 + '\'],\n';
    }
    return '';
  });
  a(dw);
  codebox.style.display = 'none';
  codebox.value = ce + '};\n';
}else if(t=='dat3'){
  'use strict';
  for(let key in dat2) {
    dat2[key][0] = dat2[key][0].replace(/;([^;]+?);/, function(match, p1) {
      if(dat2[key][1].includes(p1)) {
        dat2[key][1] = dat2[key][1].replace(p1, '').trim();
      }
      dat2[key].push(p1);
      return ';';
    });
  }
  let fru;
  for(let i=0; i<dat3.length; i++) {
    fru = dat3[i][0].codePointAt(0).toString(16).toUpperCase();
    if(fru in dat2) {
    } else {
      dat2[fru] = ['','',dat3[i][1]];
    }
  }
  ce = 'const charinformation = {\n';
  for(let key in dat2) {
    ++dw;
    ce += '\'' + key + '\':[\'' + zzdd(dat2[key][2]) + '\',\'' + zzdd(dat2[key][0]) + '\',\'' + zzdd(dat2[key][1]) + '\'],\n';
  }
  a(dw);
  codebox.style.display = 'none';
  codebox.value = ce + '};\n';

}else if(t=='trans_js'){ //enruen_collection
  'use strict';
  for(let i=0; i<word_c.length; i++) {
    oa[word_c[i][0]] = word_c[i];
    oa[word_c[i][0]].push([]);
  }
  for(let i=0; i<translation_c.length; i++) {
    if(oa[translation_c[i][0]] === undefined) continue;
    oa[translation_c[i][0]][4].push(translation_c[i][1]);
  }
  ce = '\'use strict\';\nconst en_ru_c = [';
  for(let i=0; i<oa.length; i++) {
    if(oa[i] === undefined) continue;
    if(oa[i][2] != 0) continue;//0-en, 1-ru
    ++dw;
    ce2 = '[`'+zzdd(oa[i][1])+'`,`'+zzdd(oa[i][3])+'`,`'; //en
    //ce2 = '[`'+zzdd(oa[i][1])+'`,`'; //ru
    for(let ii=0; ii<oa[i][4].length; ii++) {
      if(oa[oa[i][4][ii]] === undefined) continue;
      if(oa[i][1] == oa[oa[i][4][ii]][1]) continue;
      ++dw2;
      //ce2 += zzdd(oa[oa[i][4][ii]][1]) + ' ' + zzdd(oa[oa[i][4][ii]][3]) + ';\n'; //ru
      ce2 += zzdd(oa[oa[i][4][ii]][1]) + ' ;\n'; //en
    }
    ce2 += '`],';
    if(dw2 != 0) {
      ce += ce2;
      dw2 = 0;
    }
  }
  ce += '];';
  a(dw);
  codebox.style.display = 'none';
  codebox.value = ce;

}else if(t=='trans_js2'){ //english_dictionary
  'use strict';
  for(let i=0; i<dictionary_words.length; i++) {
    oa[dictionary_words[i][0]] = dictionary_words[i][1];
  }
  for(let i=0; i<dictionary_definitions.length; i++) {
    dictionary_definitions[i][0] = oa[dictionary_definitions[i][0]];
  }
  oa.length = 0;
  for(let i=0; i<dictionary_definitions.length; i++) {
    if(dictionary_definitions[i] === undefined) continue;
    ++dw;
    for(let ii=0; ii<dictionary_definitions[i].length; ii++) {
      ce += '`' + zzdd(dictionary_definitions[i][ii]) + '`,';
    }
    ce += '\n';
  }
  a(dw);
  codebox.style.display = 'none';
  codebox.value = ce;

}else if(t=='TEST ARRAY'){
  arrtester('collection_c');
  //arrtester('en_ru_c');

}else if(t=='del@'){
  'use strict';
  respObject.selbox = respObject.selbox.replace(/\n@.+?(\n[0-9a-f]{4,5}\t)/guis, function(match, p1) {
    ++dw;
    return p1;
  });
  a(dw);
  codebox.style.display = 'none';
  codebox.value = respObject.selbox;
}else if(t=='rem2'){
  'use strict';
  let obz = {};
  respObject.selbox = respObject.selbox.replace(/\p{sc=Han}/gu, function(match) {
    if(!obz[match]) {
      obz[match] = 1;
    } else {
      ++obz[match];
    }
    return '';
  });
  let dez = [];
  for(let key in obz) {
    dez.push([+obz[key],key]);
  }
  dez.sort(function(g,k) {
    d=g[0]; b=k[0];
    if(d>b) {return -1;}
    if(d==b) {return 0;}
    if(d<b) {return 1;}
  });
  a(dez.length);
  //codebox.style.display = 'none';
  codebox.value = dez.toString();//respObject.selbox;
  a('ok');
}else if(t=='rem'){
  'use strict';
  a(dw);
  respObject.selbox = respObject.selbox.replace(/▶([^▶◀]{0,})◀/g, function(match, p1) {
    let cec = '';
    for(let char of p1) {
      cec += obs[char];
    }
    return '▶' + cec + '◀';
  });
  //codebox.style.display = 'none';
  codebox.value = respObject.selbox;
}else if(t=='convnew'){
    'use strict';
  for(let i=0; i<collection_c.length; i++){
    collection_c[i][0].replace(/ы/ui,(match)=>{
      oa.push(i);return match;
    });
  }
  codebox.value = oa.length+'\n'+JSON.stringify(oa);

}else if(t=='confusables'){
  'use strict';
  var ar = respObject.selbox.split(/\n#.+?(?=\n)/);
  a(ar.length);
  var arrjs = 'const confusables = [\n';
  for(var i = 0; i < ar.length; i++) {
    var der = '';
    ar[i] = ar[i].replace(/\([^\n]{2}(.{1,11})[^\n]{2}\)/gus, function(match, p1) {
      p1 = toucode(p1);
      der += '\'' + p1 + '\',';
      ++dw;
      return '';
    });
    if(der != '') {
      der = der.slice(0, der.length - 1);
      arrjs += '[' + der + '],\n';
    }
  }
  arrjs += '];';
  fi('codebox').value = arrjs;
  a(dw);
}else if(t=='test2'){
  /*for(let key in navigator.keyboard) {
   ce+=key + ': ' + eval('navigator.keyboard' + key) + '\n';
  }
  //ce = navigator.platform;
  codebox.value = ce; //navigator*/

}else if(t=='PHP INFO'){
  window.open('http://0.0.0.0:8080/info_.php');

}else if(t=='test'){
  /*'use strict';
  respObject.selbox = respObject.selbox.replace(/let dict = /g, function(match) {
    ++dw;
    return 'const dict = ';
  });
  a(dw);
  codebox.style.display = 'none';
  codebox.value = respObject.selbox;*/

/*dw = prompt('? (example: 005A)','');
a(dat1[dw]);*/

a(prompt('?','').codePointAt(0).toString(16).toUpperCase());

}else if(t=='666') {
 let du = 0;let tr = 0;
 let kr = 0;
 let tyu = '';
 function rek(g){return g.toString(10);}
 for(let i = 0; i < 1001; i++) {
  du = i + du;
  tr = du + tr;
  kr = (i*i) + kr;
  //if((`${du}-${tr}-${kr}`).includes('666')) {
    tyu += i + ': ' + rek(du) + ' : ' + rek(tr) + ' : ' + rek(kr) + '\n';
  //}
 }
 codebox.value = tyu;
}}
  </script>
<style>
  * {
    box-sizing: border-box;
    overscroll-behavior-y: contain;
  }
textarea,
input[type="text"] {
 overscroll-behavior-y: auto !important;
}
  textarea:focus, input:focus, select:focus, option:focus, button:focus {border:solid 1px #faa;}
  textarea, input, select, option, button {border:solid 1px #aaa;}
  body {width:5555px;}
  .codebox {
    font-size:1.25em;
    padding:12px 0 0 12px;
    width:100%;
  }
  input, select, option, button {
    font-size: 1.2em;
    padding: 4px;
  }
  body, div, textarea, input, select, option, button {color: #000;background: #eee;}
body, select, button, input {
 font-family: 'Courier new';
}
.headpanel {
 position: fixed;
 z-index: 90;
 top: 0;
 left: 0;
 width: 100%;
 max-height: 100%;
 overflow: auto;
 white-space: nowrap;
 user-select: none;
 padding: 8px;
 border-bottom: solid 1px #b33;
 /*background: #433;*/
}
.testhp_div {/*background: #433;*/}

.testhp {border-bottom: solid 1px #3b3;/*background: #343;*/}
.testhp1 {/*background: #343;*/}
</style>
</head>
<body id="body_id" onload="testconnect();" onorientationchange="" >
<form name="formbox_test_connect"></form>
<form name="formbox">

<div class="headpanel" id="headpanel"><div id="headpanel_div" class="testhp_div">
<select onchange="try{mfunc(this.value);}catch(er){a(er);}fi('selfun2')[0].selected='selected';" id="selfun2">
 <option selected disabled> -- FUNC -- </option>
 <option>rem</option>
 <option>rem2</option>
 <option>dat1</option>
 <option>dat2</option>
 <option>dat3</option>
 <option>del@</option>
 <option>convnew</option>
 <option>wap_READFILE</option>
 <option>wap_DSL2JS</option>
 <option>wap_UTF16to8</option>
 <option>666</option>
 <option>copt_eng</option>
 <option>confusables</option>
 <option>test</option>
 <option>test2</option>
 <option>trans_js</option>
 <option>trans_js2</option>
 <option disabled> ------------------------ </option>
 <option>b64enc</option>
 <option>b64dec</option>
 <option>zap</option>
 <option>TEST ARRAY</option>
 <option>PHP INFO</option>
 <option disabled> ------------------------ </option>
 <option>wap_vvs_eng_rus</option>
 <option>wap_enru_ruen</option>
 <option>wap_eng_dictionary</option>
 <option>wap_docDB</option>
 <option>wap_dictionary</option>
 <option>wap_unihan_raw</option>

 <option>wap_eedcor</option>
</select>

<!--input type="button" value="open" onclick="mfunc(this.value);" />
<input type="text" id="spancount" value="150" style="width:55px;" onclick="++this.value;"/>
<input type="button" value="--OK--" onclick="mfunc(this.value);" />
<input type="button" value="tosave" onclick="mfunc(this.value);" />
<span>&lt;</span-->

<select onchange="formUpload('php1',document.forms.formbox,'cb1');" name="selbox" id="selbox_id">
  <option>.</option>
</select>


<input type="button" value="‹Reset " onclick="testconnect();"/>
<input type="button" value=" SAVE AS " onclick="var prt=prompt('Enter name (example.txt) :');if(prt!=null){saveas.value=prt;formUpload('php3',document.forms.formbox,'cb2');}"/>
<input name="saveas" id="saveas" type="hidden" value="" />
<input type="button" value=" SAVE " onclick="if(confirm('?')){formUpload('php2',document.forms.formbox,'cb2');}"/>
<span>&lt;&lt;&lt;</span>
</div></div>

<div style="margin-top:65px;"><textarea name="codebox" class="codebox" id="codebox" style="" rows="99"></textarea></div>
</form>

<script id="COMPILE">
 include_once 'php_func.php';
 echo compile($_POST['saveas']);
</script>

<script id="php3">
$outarr = array();
$outarr['size'] = file_put_contents($_POST['saveas'],str_replace("\r","",$_POST['codebox']));
echo json_encode($outarr);
</script>

<script id="php2">
$outarr = array();
$outarr['size'] = file_put_contents($_POST['selbox'],str_replace("\r","",$_POST['codebox']));
echo json_encode($outarr);
</script>
<script id="cb2">
if(ooo) a(respObject.size);
</script>

<script id="php1">
$outarr = array();
if (is_file($_POST['selbox'])) {
  $outarr['selbox'] = file_get_contents($_POST['selbox']); // base64_encode(file_get_contents($_POST['selbox'])); // file_get_contents($_POST['selbox']);
} else {
  $outarr['selbox'] = scandir($_POST['selbox']);
  $outarr['curdirnam'] = $_POST['selbox'];
}
echo json_encode($outarr);
</script>
<script id="cb1">
if(ooo){
 if(typeof respObject.selbox == 'string') {
 if(respObject.selbox.length > 222222) {
  if(confirm('size > 222222, out ?')) {
   fi('codebox').value = respObject.selbox;
  }
 } else {
  fi('codebox').value = respObject.selbox;
 }
 } else if(typeof respObject.selbox == 'object') {
  var optist = '';
  for(var key in respObject.selbox) {
   if(respObject.selbox[key] == '..') continue;
   optist += '<option>'+respObject.curdirnam+'/'+respObject.selbox[key]+'</option>';
  }
  selbox_id.innerHTML = optist;
 }
}
</script>

<script id="wap_vvs_eng_rus">
 include_once 'php_func.php';
 echo sql2txt('vvs_eng_rus.db', 'vvs_eng_rus.txt', 'dic', array('fword','transc','translate'));
</script>

<script id="wap_enru_ruen">
 include_once 'php_func.php';
 echo sql2js('enru_collection.db', 'word_c.js', 'word_c', 'word', array('_id','name','langId','transcription')).' & '.sql2js('enru_collection.db', 'translation_c.js', 'translation_c', 'translation', array('idWord','idTranslation')).' & '.sql2js('enru_collection.db', 'collection_c.js', 'collection_c', 'collection', array('Sen0','Sen1'));
</script>

<script id="wap_eng_dictionary">
 include_once 'php_func.php';
 echo sql2txt('eng_dictionary.db', 'eng_dictionary.txt', 'words', array('en_word','en_definition','example','synonyms','antonyms'));
</script>

<script id="wap_docDB">
 include_once 'php_func.php';
 echo sql2txt('docDB.db', 'docDB_A.txt', 'A', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_B.txt', 'B', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_C.txt', 'C', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_D.txt', 'D', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_E.txt', 'E', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_F.txt', 'F', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_G.txt', 'G', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_H.txt', 'H', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_I.txt', 'I', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_J.txt', 'J', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_K.txt', 'K', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_L.txt', 'L', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_M.txt', 'M', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_N.txt', 'N', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_O.txt', 'O', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_P.txt', 'P', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_Q.txt', 'Q', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_R.txt', 'R', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_S.txt', 'S', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_T.txt', 'T', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_U.txt', 'U', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_V.txt', 'V', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_W.txt', 'W', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_X.txt', 'X', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_Y.txt', 'Y', array('Word','Definition')).' & '.sql2txt('docDB.db', 'docDB_Z.txt', 'Z', array('Word','Definition'));
</script>

<script id="wap_dictionary">
 include_once 'php_func.php';
 echo sql2js('dictionary.db', 'dictionary_words.js', 'dictionary_words', 'words', array('id','string')).' & '.sql2js('dictionary.db', 'dictionary_definitions.js', 'dictionary_definitions', 'definitions', array('wordid','definition','category','synonyms','hyponyms','instanceHyponyms','hypernyms','instanceHypernyms','partHolonyms','memberHolonyms','substanceHolonyms','partMeronyms','memberMeronyms','substanceMeronyms','examples','antonyms','similar','also','members','adjective','synonyms1','antonyms1','us','uk','hyphenation'));
</script>

<script id="wap_eedcor">
 include_once 'php_func.php';
 echo eedcor('engtolk1.txt', 'engtolk1l.txt');
</script>


<script id="wap_READFILE">
 include_once 'php_func.php';
 echo myreadfile('examples_230228'); // bruks_230228 bkrs_230228 examples_230228
</script>

<script id="wap_UTF16to8">
 include_once 'php_func.php';
 echo u16to8(''); //dabkrs_220419
</script>

<script id="wap_DSL2JS">
 include_once 'php_func.php';
 //echo dsl2js('bkrs_230228', 'bkrs_230228.js', 'bkrs');
 //echo dsl2js('examples_230228', 'examples_230228.js', 'examples');
 echo dsl2js('bruks_230228', 'bruks_230228.js', 'bruks');
</script>

<script id="wap_cb">
if(ooo) {
  a(respObject.size);
  if('content' in respObject) {
    a(blen(respObject.content));
    fi('codebox').value = respObject.content;
  }
}
</script>

<script id="zap">
  $outarr = array();
  $mytxtarr = '';
  $outarr['size'] = file_put_contents('.js', $mytxtarr);
  echo json_encode($outarr);
</script>
<script id="zap_cb">
if(ooo) a(respObject.size);
</script>

<script id="test_connect_php">
  usleep(100000);
  $outarr = array();
  $outarr['tes'] = 2+2;
  echo json_encode($outarr);
</script>
<script id="test_connect_js">
  if(ooo) {
   if(respObject.tes == 4) {
    hpcolor(true);
  }}
</script>

<script id="zzddd">
if(ooo){
}
</script>

<script>ooo = true;</script>
</body>
</html><?php } else { //_________________________________________________________________

header("Access-Control-Allow-Origin: *");
eval("$_POST[myphpcode]");

} ?>