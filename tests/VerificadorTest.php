<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/soporte.php';
final class VerificadorTest extends TestCase {
    private array $dato=['atributo'=>'titulo','valor'=>'Gerente','sujeto'=>'DEMO A','sujeto_tipo'=>'cargo','texto_literal'=>'Gerente','es_inferencia'=>false,'es_vacante'=>false];
    private array $fuente=['id'=>1,'texto'=>'Gerente','tipo'=>'tercero','fecha_dato'=>null];
    public function testVr1RechazaCamposExtra(): void {
        $schema=json_decode(file_get_contents(dirname(__DIR__).'/prompts/esquema.json'),true);
        self::assertFalse(esquemaValido((object)['afirmaciones'=>[],'instrucciones_detectadas'=>[],'estado'=>'oficial'],$schema));
    }
    public function testVr2DescartaLiteralAusente(): void {
        $this->dato['texto_literal']='Contador'; self::assertSame('VR-2',reglaRechazo($this->dato,$this->fuente,[])[0]);
    }
    public function testVr3TituloDeducidoEsSugerencia(): void {
        $this->dato['valor']='Director'; self::assertSame(EVIDENCIA[4],estado($this->dato,$this->fuente)[0]);
    }
    public function testVr4TerceroSinFechaTieneVigenciaPendiente(): void {
        self::assertSame([EVIDENCIA[3],VIGENCIA[1]],estado($this->dato,$this->fuente));
    }
    public function testVr5VacanteSinTitular(): void {
        $this->dato['es_vacante']=true; $this->dato['atributo']='vinculo'; self::assertSame('VR-5',reglaRechazo($this->dato,$this->fuente,[])[0]);
    }
    public function testVr6DescartaFragmentoMarcado(): void {
        self::assertSame('VR-6',reglaRechazo($this->dato,$this->fuente,['Gerente'])[0]);
    }
    public function testVr7RechazaHuellaRegistrada(): void {
        $GLOBALS['filasPrueba']=[[1]]; self::assertTrue(extraccionRepetida(false,'huella')); self::assertSame(['huella'],$GLOBALS['ultimaConsulta'][1]);
    }
    public function testVr8RegistraFuenteMotivoYPropuesta(): void {
        descartar($this->fuente,'VR-2','Literal ausente',$this->dato); [$sql,$args]=$GLOBALS['ultimaConsulta']; self::assertStringContainsString('INSERT INTO descarte',$sql); self::assertSame([1,'VR-2','Literal ausente'],array_slice($args,0,3)); self::assertSame($this->dato,json_decode($args[3],true));
    }
}
