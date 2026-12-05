<?php
namespace App\Services;
class Evidence {
 public const FIELDS=['name','city','address','phone','email','hours','service','price','about','social','website'];
 public const MULTI=['service','price','about','social'];
 public const SECTIONS=['hero','about','services','pricing','contact'];
 public static function normalize(string $s): string {return strtolower(trim(preg_replace('/\s+/u',' ',$s)??$s));}
 public static function supported(string $value,string $quote,string $content): bool {return trim($value)!==''&&trim($quote)!==''&&str_contains(self::normalize($content),self::normalize($quote))&&str_contains(self::normalize($quote),self::normalize($value));}
 public static function publicUrl(string $url): bool {
  if(!filter_var($url,FILTER_VALIDATE_URL))return false;$p=parse_url($url);$h=strtolower($p['host']??'');
  if(!in_array($p['scheme']??'',['http','https'],true)||isset($p['user'])||isset($p['pass'])||isset($p['port']))return false;
  return str_contains($h,'.')&&!filter_var(trim($h,'[]'),FILTER_VALIDATE_IP)&&!preg_match('/(^|\.)(localhost|local|internal|test|invalid|example|onion)$/i',$h)&&!preg_match('/^[0-9.]+$/',$h);
 }
 public static function key(string $field,string $value): string {return $field==='phone'?preg_replace('/\D/','',$value):self::normalize($value);}
 public static function sectionFields(string $section): array {return match($section){'hero'=>['name','city'],'about'=>['about','name','city'],'services'=>['service'],'pricing'=>['price'],'contact'=>['address','city','phone','email','hours','social','website'],default=>[]};}
 public static function conflicts(array $facts): array {$groups=[];foreach($facts as $f){if(in_array($f['field'],self::MULTI,true)||$f['status']==='rejected')continue;$groups[$f['field']][self::key($f['field'],$f['value'])]=true;}return array_keys(array_filter($groups,fn($g)=>count($g)>1));}
}
