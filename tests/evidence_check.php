<?php
require __DIR__.'/../app/Services/Evidence.php';
use App\Services\Evidence as E;
$checks=[
 'literal evidence accepted'=>E::supported('123 Main Street','Visit us at 123 Main Street','Visit us at 123 Main Street today'),
 'fabricated evidence rejected'=>!E::supported('555123','Call 555123','Call 555999'),
 'invented value rejected'=>!E::supported('555123','Call 555999','Call 555999'),
 'empty rejected'=>!E::supported('','','source'),
 'public domain accepted'=>E::publicUrl('https://www.wikipedia.org/a'),
 'loopback rejected'=>!E::publicUrl('http://127.0.0.1/admin'),
 'private ip rejected'=>!E::publicUrl('http://192.168.1.1'),
 'internal domain rejected'=>!E::publicUrl('http://service.internal'),
 'unsafe protocol rejected'=>!E::publicUrl('ftp://www.wikipedia.org'),
 'credentials rejected'=>!E::publicUrl('https://user:pass@www.wikipedia.org'),
 'phone formats match'=>E::key('phone','+91 123-456')===E::key('phone','+91123456'),
 'conflict detected'=>E::conflicts([['field'=>'phone','value'=>'111','status'=>'approved'],['field'=>'phone','value'=>'222','status'=>'pending']])===['phone'],
 'rejected conflict ignored'=>E::conflicts([['field'=>'phone','value'=>'111','status'=>'approved'],['field'=>'phone','value'=>'222','status'=>'rejected']])===[],
 'multiple services allowed'=>E::conflicts([['field'=>'service','value'=>'A','status'=>'approved'],['field'=>'service','value'=>'B','status'=>'pending']])===[],
 'hero cannot contain prices'=>!in_array('price',E::sectionFields('hero'),true),
];$failed=0;foreach($checks as $label=>$ok){echo ($ok?'PASS':'FAIL').' '.$label.PHP_EOL;if(!$ok)$failed++;}echo (count($checks)-$failed).'/'.count($checks).' passed'.PHP_EOL;exit($failed?1:0);
