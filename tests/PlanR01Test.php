<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/soporte.php';
final class PlanR01Test extends TestCase {
    private function plan(): array {
        $GLOBALS['filasPrueba']=[['evidencia'=>EVIDENCIA[0],'vigencia'=>VIGENCIA[0],'atributo'=>'canal','valor'=>'Portal DEMO','codigo'=>null,'simulada'=>1]];
        $pasos=[];
        foreach(HITOS as $i=>$hito) $pasos[]=['paso'=>$i+1,'accion'=>$hito.': verificar requisitos','cargo_o_canal'=>'Portal DEMO','pertinencia'=>'alta','confianza'=>EVIDENCIA[0],'afirmaciones_citadas'=>['AF-1'],'simulado'=>true,'es_verificacion'=>true];
        return ['plan_r01'=>$pasos,'vacios_que_limitan_el_plan'=>[],'advertencia'=>ADVERTENCIA_R01];
    }
    public function testAceptaPlanValido(): void {
        $p=$this->plan(); self::assertSame($p,validarPlan(json_encode($p)));
    }
    public function testRechazaPasoSinCita(): void {
        $p=$this->plan(); $p['plan_r01'][0]['afirmaciones_citadas']=[]; $this->expectException(InvalidArgumentException::class); validarPlan(json_encode($p));
    }
    public function testRechazaConfianzaComoPertinencia(): void {
        $p=$this->plan(); $p['plan_r01'][0]['pertinencia']=EVIDENCIA[0]; $this->expectException(InvalidArgumentException::class); validarPlan(json_encode($p));
    }
}
