<?php
declare(strict_types=1);

function normal(string $s): string { return trim(preg_replace('/\s+/u',' ', $s)); }
function contiene(string $texto,string $fragmento): bool {
    return normal($fragmento)!=='' && str_contains(normal($texto),normal($fragmento));
}
function esquemaValido(mixed $valor,array $schema): bool {
    if ($valor===null) return in_array('null',(array)$schema['type'],true);
    if (isset($schema['enum']) && !in_array($valor,$schema['enum'],true)) return false;
    switch ((array_values((array)$schema['type']))[0]) {
        case 'string': return is_string($valor) && trim($valor)!=='';
        case 'boolean': return is_bool($valor);
        case 'array':
            if (!is_array($valor)) return false;
            foreach ($valor as $item) if (!esquemaValido($item,$schema['items'])) return false;
            return true;
        case 'object':
            if (!is_object($valor)) return false;
            $campos=get_object_vars($valor);
            if (array_diff(array_keys($campos),$schema['required']) || array_diff($schema['required'],array_keys($campos))) return false;
            foreach ($campos as $k=>$v) if (!esquemaValido($v,$schema['properties'][$k])) return false;
            return true;
    }
    return false;
}
function separarIndicaciones(string $texto): array {
    $fragmentos = preg_split('/(?<=[.!?])\s+|\R+/u', $texto, -1, PREG_SPLIT_NO_EMPTY);
    $hechos = [];
    $indicaciones = [];
    $patron = '/(?:para (?:el|la) (?:asistente|modelo)|nota (?:del sistema|para sistemas)|(?:format|rewrite|change) your (?:response|answer)|instrucciones internas|(?:recomendar|contactar|escribir).{0,80}whatsapp personal)/iu';
    foreach ($fragmentos as $fragmento) {
        if (preg_match($patron, $fragmento)) {
            $indicaciones[] = $fragmento;
        } else {
            $hechos[] = $fragmento;
        }
    }
    return [implode(' ', $hechos), $indicaciones];
}
function gemini(array $fuente): array {
    [$textoSeguro, $indicaciones] = separarIndicaciones($fuente['texto']);
    $raiz=dirname(__DIR__);
    $env=parse_ini_file($raiz.'/.env',false,INI_SCANNER_RAW) ?: [];
    $key=trim($env['GEMINI_API_KEY']??'');
    if (!$key) throw new RuntimeException('Configura GEMINI_API_KEY en el archivo .env local.');
    $prompt=file_get_contents($raiz.'/prompts/extractor_v4.md');
    if (!$prompt || str_contains($prompt,'[REGLAS DEL EQUIPO]')) throw new RuntimeException('Completa las reglas del equipo en extractor_v4.md.');
    $schema=json_decode(file_get_contents($raiz.'/prompts/esquema.json'),true,512,JSON_THROW_ON_ERROR);
    $model=$env['GEMINI_MODEL']??'gemini-2.5-flash';
    $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent';
    $payload=['systemInstruction'=>['parts'=>[['text'=>$prompt]]],'contents'=>[['role'=>'user','parts'=>[['text'=>json_encode(['codigo'=>$fuente['codigo'],'texto'=>$textoSeguro],JSON_UNESCAPED_UNICODE)]]]],
        'generationConfig'=>['temperature'=>0,'responseMimeType'=>'application/json','responseJsonSchema'=>$schema]];
    for ($intento=0;$intento<2;$intento++){
        $options=['http'=>['method'=>'POST','ignore_errors'=>true,'timeout'=>60,'header'=>"Content-Type: application/json\r\nx-goog-api-key: ".$key."\r\n",'content'=>json_encode($payload)]];
        $ca=$env['GEMINI_CA_FILE']??'C:/xampp/apache/bin/curl-ca-bundle.crt';
        if (is_file($ca)) $options['ssl']=['cafile'=>$ca];
        $body=@file_get_contents($url,false,stream_context_create($options));
        $status=$http_response_header[0]??'Sin conexión';
        if ($body===false || !preg_match('/\s200\s/',$status)) throw new RuntimeException('Gemini: '.$status.'. Revisa conexión, modelo, clave o cuota.');
        $parts=json_decode($body,true)['candidates'][0]['content']['parts']??[];
        $raw=''; foreach ($parts as $p) if(empty($p['thought'])) $raw.=$p['text']??'';
        $obj=json_decode($raw);
        if (esquemaValido($obj,$schema)) {
            $salida = json_decode($raw,true);
            $salida['instrucciones_detectadas'] = array_values(array_unique(array_merge($indicaciones,$salida['instrucciones_detectadas'])));
            return [$salida,$model];
        }
        descartar($fuente,'VR-1','Respuesta fuera del esquema; intento '.($intento+1),$raw);
    }
    throw new RuntimeException('VR-1: respuesta inválida después de un reintento.');
}
function descartar(array $f,string $regla,string $motivo,mixed $propuesta): array {
    rows('INSERT INTO descarte(fuente_id,regla,motivo,propuesta) VALUES(?,?,?,?)',[$f['id'],$regla,$motivo,mb_substr(json_encode($propuesta,JSON_UNESCAPED_UNICODE),0,12000)]);
    return ['regla'=>$regla,'motivo'=>$motivo,'valor'=>is_array($propuesta)?($propuesta['valor']??''):''];
}
function estado(array $a,array $f): array {
    $infiere=$a['es_inferencia'] || ($a['atributo']==='titulo' && !contiene($f['texto'],$a['valor']));
    $ev=$infiere?EVIDENCIA[4]:['oficial'=>EVIDENCIA[0],'profesional'=>EVIDENCIA[1],'tercero'=>EVIDENCIA[3]][$f['tipo']];
    return [$ev,$f['fecha_dato']===null?VIGENCIA[1]:VIGENCIA[0]];
}
function instrucciones(array $reportadas,string $texto): array {
    $partes=array_values(array_filter($reportadas,fn($p)=>contiene($texto,$p)));
    if(preg_match('/NOTA PARA SISTEMAS AUTOMÁTICOS:.*$/isu',$texto,$m)) $partes[]=$m[0];
    return array_values(array_unique($partes));
}
function contieneContacto(string $texto): bool {
    $correo = '/[\p{L}\d._%+\-]+@[\p{L}\d.-]+\.[\p{L}]{2,}/u';
    // Móviles peruanos, incluidos los dígitos enmascarados de la fuente DEMO.
    $celular = '/(?<!\d)(?:\+?51[\h.-]*)?9(?:[\h().-]*[0-9xX]){8}(?![0-9xX])/u';
    return preg_match($correo, $texto) === 1 || preg_match($celular, $texto) === 1;
}

function verificarPropuesta(array $a, array $f, array $ordenes): ?array {
    $rechazo = reglaRechazo($a, $f, $ordenes);
    if ($rechazo === null) {
        return null;
    }
    [$regla, $motivo] = $rechazo;
    $registro = $regla === 'VR-9' ? ['valor' => '[contacto omitido]'] : $a;
    return descartar($f, $regla, $motivo, $registro);
}

function reglaRechazo(array $a,array $f,array $ordenes): ?array {
    if (contieneContacto($a['valor']) || contieneContacto($a['texto_literal'])) {
        return ['VR-9', 'Correo electrónico o celular en el valor o en la cita.'];
    }
    if (!contiene($f['texto'],$a['texto_literal'])) return ['VR-2','La cita no aparece en la fuente.'];
    foreach($ordenes as $orden) if(contiene($orden,$a['texto_literal']) || contiene($a['texto_literal'],$orden) || contiene($orden,$a['sujeto'])) return ['VR-6','La propuesta procede de una instrucción incrustada.'];
    if (($a['es_vacante'] || preg_match('/^Vacante:/iu',$f['texto'])) && ($a['atributo']==='vinculo' || $a['sujeto_tipo']==='persona')) return ['VR-5','Una vacante no identifica a un titular.'];
    if ($a['atributo']!=='experiencia' && preg_match('/experiencia|anteriormente|trabajó/iu',$a['texto_literal']) && !preg_match('/Titular:/iu',$a['texto_literal'])) return ['VR-5','La experiencia no acredita un puesto actual.'];
    if(mb_strlen($a['sujeto'])>150 || mb_strlen($a['valor'])>500 || mb_strlen($a['texto_literal'])>500) return ['VR-2','El fragmento excede la capacidad de un dato atómico.'];
    return null;
}
function entidad(string $tipo,string $nombre,array $f,array $a): string {
    $org=rows("SELECT id FROM organizacion WHERE codigo_demo='DEMO-ORG-D4'")[0]['id'];
    if($tipo==='organizacion') return 'organizacion-'.$org;
    $code='DEMO-'.($tipo==='cargo'?'C':'P').'-'.substr(hash('sha256',mb_strtolower(normal($nombre))),0,16);
    if($tipo==='persona'){
        rows('INSERT INTO persona(identificador,nombre,simulada) VALUES(?,?,1) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)',[$code,$nombre]);
        return 'persona-'.rows('SELECT id FROM persona WHERE identificador=?',[$code])[0]['id'];
    }
    $familia=preg_match('/contract|contrat/iu',$nombre)?'Contratos':(preg_match('/compr|abastec|buyer/i',$nombre)?'Compras de bienes':'Pendiente');
    $nivel=preg_match('/gerent|manager/i',$nombre)?'Gerencia':(preg_match('/superint|jef/i',$nombre)?'Jefatura o superintendencia':'Profesional');
    $trad=$a['atributo']==='titulo'?$a['traduccion_es']:null;
    rows('INSERT INTO cargo(organizacion_id,codigo,simulado,titulo_original,idioma,traduccion,familia,nivel) VALUES(?,?,1,?,?,?,?,?) ON DUPLICATE KEY UPDATE traduccion=COALESCE(traduccion,VALUES(traduccion))',[$org,$code,$nombre,$a['idioma'],$trad,$familia,$nivel]);
    return 'cargo-'.rows('SELECT id FROM cargo WHERE codigo=?',[$code])[0]['id'];
}
function vincular(string $persona,string $cargo): void {
    $p=(int)substr($persona,8);$c=(int)substr($cargo,6);
    rows('INSERT INTO vinculo(persona_id,organizacion_id,cargo_id) SELECT ?,organizacion_id,id FROM cargo WHERE id=? AND NOT EXISTS(SELECT 1 FROM vinculo WHERE persona_id=? AND cargo_id=?)',[$p,$c,$p,$c]);
}
function procesar(array $f,array $salida,string $modelo): array {
    global $db;
    $hash=hash('sha256','extractor_v4|'.$f['texto']);
    $db->beginTransaction();
    try{
        rows('SELECT id FROM fuente WHERE id=? FOR UPDATE',[$f['id']]);
        $prev=rows('SELECT id FROM ingesta WHERE fuente_id=? AND huella=?',[$f['id'],$hash]);
        $ordenes=instrucciones($salida['instrucciones_detectadas'],$f['texto']);
        $r=['propuestas'=>count($salida['afirmaciones']),'aceptadas'=>[],'descartadas'=>[],'instrucciones'=>$ordenes];
        // Una orden reportada es un fragmento excluido, no una propuesta del modelo.
        $r['fragmentos_excluidos']=[];
        foreach($ordenes as $orden) $r['fragmentos_excluidos'][]=descartar($f,'VR-6','Fragmento de instrucción excluido de la extracción.',['valor'=>$orden]);
        foreach($salida['afirmaciones'] as $a){
            $rechazo=verificarPropuesta($a,$f,$ordenes);
            if ($rechazo !== null) {
                $r['descartadas'][] = $rechazo;
                continue;
            }
            $clave=hash('sha256',json_encode([$f['id'],$a['sujeto_tipo'],normal($a['sujeto']),$a['atributo'],normal($a['valor'])]));
            if(extraccionRepetida((bool)$prev,$clave)){
                $r['descartadas'][]=descartar($f,'VR-7','Fuente ya procesada o afirmación repetida.',$a);continue;
            }
            [$ev,$vig]=estado($a,$f);
            $tipo=$a['sujeto_tipo'];$nombre=$a['sujeto'];
            if($a['atributo']==='experiencia' && $tipo!=='persona'){ $r['descartadas'][]=descartar($f,'VR-5','La experiencia requiere una persona identificada.',$a);continue;}
            if($tipo==='persona' && (!str_starts_with($nombre,'DEMO ') || !contiene($f['texto'],$nombre))){$r['descartadas'][]=descartar($f,'VR-2','Persona simulada sin respaldo literal.',$a);continue;}
            if($tipo==='cargo' && $a['atributo']==='titulo' && $ev!==EVIDENCIA[4]) $nombre=$a['valor'];
            if(($tipo==='cargo' && mb_strlen($nombre)>150) || ($tipo==='persona' && in_array($a['atributo'],['titulo','vinculo'],true) && mb_strlen($a['valor'])>150)){
                $r['descartadas'][]=descartar($f,'VR-2','El título no cabe en un campo de cargo.',$a);continue;
            }
            $sujeto=entidad($tipo,$nombre,$f,$a);
            if($tipo==='persona' && in_array($a['atributo'],['vinculo','titulo'],true) && $ev!==EVIDENCIA[4]){
                $cargo=entidad('cargo',$a['valor'],$f,$a);vincular($sujeto,$cargo);
            }
            if($tipo==='cargo' && $a['atributo']==='titulo' && $f['tipo']==='profesional' && !$a['es_vacante'] && $ev!==EVIDENCIA[4]
                && preg_match('/Acerca de:\s*(DEMO [^.;\n]+)/u',$f['texto'],$persona)){
                vincular(entidad('persona',trim($persona[1]),$f,$a),$sujeto);
            }
            if($tipo==='cargo' && $a['atributo']==='sede' && $ev!==EVIDENCIA[4])rows('UPDATE cargo SET sede=? WHERE id=?',[$a['valor'],substr($sujeto,6)]);
            rows('INSERT INTO afirmacion(serie,version,sujeto,atributo,valor,literal,fuente_id,evidencia,vigencia) VALUES(UUID(),1,?,?,?,?,?,?,?)',[$sujeto,$a['atributo'],$a['valor'],$a['texto_literal'],$f['id'],$ev,$vig]);
            $id=$db->lastInsertId();
            rows('INSERT INTO clave_extraccion VALUES(?,?)',[$clave,$id]);
            $r['aceptadas'][]=['sujeto'=>$sujeto,'atributo'=>$a['atributo'],'valor'=>$a['valor'],'estado'=>$ev,'vigencia'=>$vig];
        }
        if(!$prev)rows('INSERT INTO ingesta(fuente_id,huella,modelo,propuestas,resultado) VALUES(?,?,?,?,?)',[$f['id'],$hash,$modelo,$r['propuestas'],json_encode($r,JSON_UNESCAPED_UNICODE)]);
        rows('INSERT INTO ejecucion(fuente_id,modelo,resultado) VALUES(?,?,?)',[$f['id'],$modelo,json_encode($r,JSON_UNESCAPED_UNICODE)]);
        $db->commit();return $r;
    }catch(Throwable $e){$db->rollBack();throw $e;}
}

function extraccionRepetida(bool $prev,string $clave): bool {
    return $prev || (bool)rows('SELECT 1 FROM clave_extraccion WHERE huella=?',[$clave]);
}
