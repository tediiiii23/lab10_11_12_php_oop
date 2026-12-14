<?php
class Form {
 private array $fields=[];
 public function __construct(private string $action='',private string $submit='Simpan Data',private array $values=[]) {}
 public function addField(string $name,string $label,string $type='text',array $options=[],bool $required=false,mixed $default=null):void {
  if(!in_array($type,['text','date','password','textarea','select','radio','checkbox','number'],true))$type='text';
  $this->fields[]=compact('name','label','type','options','required','default');
 }
 private function e(mixed $v):string {return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
 public function displayForm():void {
  echo '<form method="post" action="'.$this->e($this->action).'" class="form">';
  foreach($this->fields as $f){$name=$f['name'];$val=$this->values[$name]??$f['default']??'';$r=$f['required']?' required':'';
   echo '<div class="field"><label>'.$this->e($f['label']).'</label>';
   if($f['type']==='textarea') echo '<textarea name="'.$this->e($name).'"'.$r.'>'.$this->e($val).'</textarea>';
   elseif($f['type']==='select'){
    echo '<select name="'.$this->e($name).'"'.$r.'><option value="">-- Pilih --</option>';
    foreach($f['options'] as $v=>$txt) echo '<option value="'.$this->e($v).'"'.((string)$val===(string)$v?' selected':'').'>'.$this->e($txt).'</option>';
    echo '</select>';
   } elseif($f['type']==='radio'||$f['type']==='checkbox'){
    foreach($f['options'] as $v=>$txt){$checked=$f['type']==='checkbox'?in_array((string)$v,array_map('strval',(array)$val),true):((string)$val===(string)$v);
     echo '<label class="choice"><input type="'.$f['type'].'" name="'.$this->e($name).($f['type']==='checkbox'?'[]':'').'" value="'.$this->e($v).'"'.($checked?' checked':'').'>'.$this->e($txt).'</label>';
    }
   } else echo '<input type="'.$f['type'].'" name="'.$this->e($name).'" value="'.($f['type']==='password'?'':$this->e($val)).'"'.$r.($f['type']==='number'?' min="0"':'').'>';
   echo '</div>';
  } echo '<button type="submit">'.$this->e($this->submit).'</button></form>';
 }
}
